<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class LegacyProductCatalogSeeder extends Seeder
{
    private const CATEGORY_NAME = 'Core Cutting Machines';

    private const PRODUCTS = [
        [
            'name' => 'GLOBAL-STRAIGHT CUT',
            'slug' => 'global-straight-cut',
            'short_description' => 'High-speed straight-cut machines for precise transformer core laminations, including the STC300 installation.',
            'image' => 'image16.png',
        ],
        [
            'name' => 'GLOBAL-SWING SHEAR',
            'slug' => 'global-swing-shear',
            'short_description' => 'A transformer core cutting machine series for accurate CRGO material processing. Contact Global SPS for model details.',
            'image' => 'image33.png',
        ],
        [
            'name' => 'GLOBAL-ULTRA SERIES',
            'slug' => 'global-ultra-series',
            'short_description' => 'Cut-to-length machines designed for efficient processing, high precision and accurate CRGO core cutting.',
            'image' => 'image25.png',
        ],
        [
            'name' => 'GLOBAL-PRO SERIES',
            'slug' => 'global-pro-series',
            'short_description' => 'Transformer core processing equipment in the PRO range, configured to meet production requirements.',
            'image' => 'image26.png',
        ],
        [
            'name' => 'GLOBAL-ECO SERIES',
            'slug' => 'global-eco-series',
            'short_description' => 'Global SPS core cutting equipment for transformer lamination production. Contact us for model specifications.',
            'image' => 'image29.png',
        ],
        [
            'name' => 'GLOBAL-STD SERIES',
            'slug' => 'global-std-series',
            'short_description' => 'Transformer core cutting machines for CRGO processing. Contact Global SPS for available configurations.',
            'image' => 'image19.png',
        ],
    ];

    public function run(): void
    {
        $categorySlug = Str::slug(self::CATEGORY_NAME);
        $category = Category::query()
            ->where('name', self::CATEGORY_NAME)
            ->orWhere('slug', $categorySlug)
            ->first();

        if (! $category) {
            $category = Category::create([
                'name' => self::CATEGORY_NAME,
                'slug' => $categorySlug,
                'is_active' => true,
            ]);
        }

        $disk = Storage::disk('public');
        $imported = 0;
        $skipped = 0;

        foreach (self::PRODUCTS as $position => $legacyProduct) {
            $duplicateExists = Product::withTrashed()
                ->where(function ($query) use ($legacyProduct): void {
                    $query->where('slug', $legacyProduct['slug'])
                        ->orWhereRaw('LOWER(name) = ?', [Str::lower($legacyProduct['name'])]);
                })
                ->exists();

            if ($duplicateExists) {
                $skipped++;

                continue;
            }

            $sourcePath = public_path('assets/'.$legacyProduct['image']);
            if (! is_file($sourcePath)) {
                throw new RuntimeException("Legacy product image is missing: {$sourcePath}");
            }

            $imageContents = file_get_contents($sourcePath);
            if ($imageContents === false) {
                throw new RuntimeException("Legacy product image could not be read: {$sourcePath}");
            }

            $imagePath = 'products/legacy-'.$legacyProduct['slug'].'.'.pathinfo($sourcePath, PATHINFO_EXTENSION);
            $storedImage = false;

            if ($disk->exists($imagePath)) {
                if (hash('sha256', $disk->get($imagePath)) !== hash('sha256', $imageContents)) {
                    throw new RuntimeException("Legacy product image already exists with different contents: {$imagePath}");
                }
            } else {
                if (! $disk->put($imagePath, $imageContents)) {
                    throw new RuntimeException("Legacy product image could not be stored: {$imagePath}");
                }

                $storedImage = true;
            }

            try {
                DB::transaction(function () use ($category, $imagePath, $legacyProduct, $position): void {
                    $product = new Product([
                        'category' => $category->name,
                        'name' => $legacyProduct['name'],
                        'slug' => $legacyProduct['slug'],
                        'short_description' => $legacyProduct['short_description'],
                        'image_path' => $imagePath,
                        'status' => 'published',
                    ]);
                    $product->created_at = now()->subSeconds($position);
                    $product->save();
                });
            } catch (Throwable $exception) {
                if ($storedImage) {
                    $disk->delete($imagePath);
                }

                throw $exception;
            }

            $imported++;
        }

        $this->command?->info("Legacy catalog import complete: {$imported} imported, {$skipped} existing products preserved.");
    }
}
