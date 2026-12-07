<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::query()->count();
        $publishedProducts = Product::query()->where('status', 'published')->count();
        $draftProducts = Product::query()->where('status', 'draft')->count();
        $categoryTotal = Category::query()->count();
        $newEnquiries = Enquiry::query()->where('status', 'new')->count();
        $recentProducts = Product::query()->latest('updated_at')->take(5)->get([
            'id', 'name', 'category', 'status', 'image_path', 'created_at', 'updated_at',
        ]);
        $publishedShare = $totalProducts > 0 ? round(($publishedProducts / $totalProducts) * 100) : 0;
        $draftShare = $totalProducts > 0 ? 100 - $publishedShare : 0;
        $recentEnquiries = auth()->user()->can('manage inquiries')
            ? Enquiry::query()->latest('created_at')->take(5)->get(['id', 'inquiry_type', 'created_at'])
            : collect();
        $recentActivity = $this->recentActivity($recentProducts, $recentEnquiries);
        $publicDisk = config('filesystems.disks.public', []);
        $storageDriver = $publicDisk['driver'] ?? null;
        $storageReady = $storageDriver === 'local'
            ? is_dir($publicDisk['root'] ?? storage_path('app/public'))
                && is_writable($publicDisk['root'] ?? storage_path('app/public'))
            : filled($storageDriver);
        $systemOverview = [
            [
                'label' => 'Application',
                'status' => 'Operational',
                'detail' => ucfirst(app()->environment()).' environment',
                'tone' => 'healthy',
                'icon' => 'bi-cpu',
            ],
            [
                'label' => 'Database',
                'status' => 'Connected',
                'detail' => ucfirst((string) config('database.default')).' connection',
                'tone' => 'healthy',
                'icon' => 'bi-database-check',
            ],
            [
                'label' => 'File storage',
                'status' => $storageReady ? ($storageDriver === 'local' ? 'Writable' : 'Configured') : 'Needs attention',
                'detail' => $storageDriver ? ucfirst($storageDriver).' disk' : 'No public disk configured',
                'tone' => $storageReady ? 'healthy' : 'warning',
                'icon' => 'bi-hdd-stack',
            ],
        ];
        $allServicesReady = collect($systemOverview)
            ->every(fn (array $service): bool => $service['tone'] === 'healthy');

        return view('admin.dashboard', compact(
            'totalProducts', 'publishedProducts', 'draftProducts', 'categoryTotal',
            'newEnquiries', 'recentProducts', 'publishedShare', 'draftShare',
            'recentActivity', 'systemOverview', 'allServicesReady',
        ));
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, Enquiry>  $enquiries
     * @return Collection<int, array{label: string, subject: string, occurred_at: \Illuminate\Support\Carbon, icon: string, tone: string}>
     */
    private function recentActivity(Collection $products, Collection $enquiries): Collection
    {
        $productActivity = $products->map(function (Product $product): array {
            $wasCreated = $product->created_at?->equalTo($product->updated_at) ?? false;

            return [
                'label' => $wasCreated ? 'Product created' : 'Product updated',
                'subject' => $product->name,
                'occurred_at' => $wasCreated ? $product->created_at : $product->updated_at,
                'icon' => $wasCreated ? 'bi-plus-lg' : 'bi-pencil-square',
                'tone' => 'blue',
            ];
        });

        $enquiryActivity = $enquiries->map(fn (Enquiry $enquiry): array => [
            'label' => 'Enquiry received',
            'subject' => $enquiry->inquiry_type,
            'occurred_at' => $enquiry->created_at,
            'icon' => 'bi-inbox',
            'tone' => 'green',
        ]);

        return $productActivity
            ->concat($enquiryActivity)
            ->sortByDesc('occurred_at')
            ->take(6)
            ->values();
    }
}
