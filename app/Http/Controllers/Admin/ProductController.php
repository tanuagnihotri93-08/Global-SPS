<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:draft,published'],
            'category' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:name,category,status,updated_at'],
            'direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);

        $showTrash = $request->boolean('trash');
        $sort = $filters['sort'] ?? 'updated_at';
        $direction = $filters['direction'] ?? 'desc';
        $query = ($showTrash ? Product::onlyTrashed() : Product::query())
            ->when($filters['q'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, string $category) => $query->where('category', $category));

        $products = $query
            ->orderBy($sort, $direction)
            ->paginate((int) ($filters['per_page'] ?? 10))
            ->withQueryString();
        $categories = Category::query()->orderBy('name')->pluck('name');
        $categoryCount = $categories->count();
        $counts = [
            'all' => Product::query()->count(),
            'published' => Product::query()->where('status', 'published')->count(),
            'draft' => Product::query()->where('status', 'draft')->count(),
            'trash' => Product::onlyTrashed()->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'categoryCount', 'counts', 'filters', 'showTrash'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(),
            'categories' => Category::active()->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        $product = new Product($data);
        $product->slug = $this->uniqueSlug($data['name']);

        if ($image) {
            $product->image_path = $image->store('products', 'public');
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->where('is_active', true)->orWhere('name', $product->category)->orderBy('name')->pluck('name');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImagePath = $product->image_path;
        $newImagePath = null;

        $product->fill($data);
        $product->slug = $this->uniqueSlug($data['name'], $product);

        if ($image) {
            $newImagePath = $image->store('products', 'public');
            if (! $newImagePath) {
                return back()->withInput()->withErrors(['image' => 'The image could not be stored. Please try again.']);
            }
            $product->image_path = $newImagePath;
        }

        $product->save();

        if ($newImagePath && $oldImagePath && $oldImagePath !== $newImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin.products.index')->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product moved to deleted items.');
    }

    public function restore(int $product): RedirectResponse
    {
        $deletedProduct = Product::onlyTrashed()->findOrFail($product);
        $deletedProduct->restore();

        return redirect()->route('admin.products.index')->with('status', 'Product restored successfully.');
    }

    public function togglePublish(Product $product): RedirectResponse
    {
        $product->status = $product->status === 'published' ? 'draft' : 'published';
        $product->save();

        $message = $product->status === 'published'
            ? 'Product published successfully.'
            : 'Product moved to drafts.';

        return back()->with('status', $message);
    }

    private function uniqueSlug(string $name, ?Product $except = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::withTrashed()
            ->where('slug', $slug)
            ->when($except, fn ($query) => $query->where('id', '!=', $except->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
