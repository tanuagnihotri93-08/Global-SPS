<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\LegacyProductCatalogSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\AbstractPaginator;
use Tests\TestCase;

class ProductCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->seed(RolePermissionSeeder::class);
        Category::create(['name' => 'Core Cutting Machines', 'slug' => 'core-cutting-machines', 'is_active' => true]);
    }

    public function test_product_cms_is_protected_from_guests_and_normal_users(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $user->assignRole('user');

        $this->actingAs($user)->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_editor_can_create_update_and_soft_delete_products_with_image_upload(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        $this->actingAs($editor)->post(route('admin.products.store'), [
            'category' => 'Core Cutting Machines',
            'name' => 'ULTRA200 Machine',
            'short_description' => 'Automatic transformer core cutting machine.',
            'description' => 'Full product details.',
            'image' => UploadedFile::fake()->image('ultra200.png'),
            'status' => 'published',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->firstOrFail();
        $this->assertSame('ultra200-machine', $product->slug);
        $this->assertSame('published', $product->status);
        Storage::disk('public')->assertExists($product->image_path);

        $this->actingAs($editor)->put(route('admin.products.update', $product), [
            'category' => 'Core Cutting Machines',
            'name' => 'ULTRA200-S Machine',
            'short_description' => 'Updated automatic core cutting machine summary.',
            'description' => 'Updated full product details.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('ultra200-s-machine', $product->slug);
        $this->assertSame('draft', $product->status);

        $this->actingAs($editor)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_admin_has_product_access_and_public_product_page_stays_available(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Actions');
        $this->get(route('products'))->assertOk()->assertSee('Product Gallery');
    }

    public function test_public_product_page_displays_only_published_cms_products(): void
    {
        Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Published CMS Machine',
            'slug' => 'published-cms-machine',
            'short_description' => 'Visible on public gallery.',
            'status' => 'published',
        ]);

        Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Draft CMS Machine',
            'slug' => 'draft-cms-machine',
            'short_description' => 'Hidden from public gallery.',
            'status' => 'draft',
        ]);

        $this->get(route('products'))
            ->assertOk()
            ->assertSee('Published CMS Machine')
            ->assertDontSee('Draft CMS Machine');
    }

    public function test_legacy_catalog_import_is_ordered_and_idempotent(): void
    {
        Storage::fake('public');
        $this->seed(LegacyProductCatalogSeeder::class);

        $products = Product::query()->orderByDesc('created_at')->get();
        $this->assertSame([
            'GLOBAL-STRAIGHT CUT',
            'GLOBAL-SWING SHEAR',
            'GLOBAL-ULTRA SERIES',
            'GLOBAL-PRO SERIES',
            'GLOBAL-ECO SERIES',
            'GLOBAL-STD SERIES',
        ], $products->pluck('name')->all());

        foreach ($products->where('status', 'published') as $product) {
            Storage::disk('public')->assertExists($product->image_path);
        }

        $this->seed(LegacyProductCatalogSeeder::class);
        $this->assertSame(6, Product::withTrashed()->count());

        $managedProduct = Product::query()->where('slug', 'global-ultra-series')->firstOrFail();
        $managedProduct->update([
            'short_description' => 'CMS-owned description.',
            'status' => 'draft',
        ]);
        $this->seed(LegacyProductCatalogSeeder::class);
        $this->assertSame('CMS-owned description.', $managedProduct->refresh()->short_description);
        $this->assertSame('draft', $managedProduct->status);
    }

    public function test_legacy_catalog_import_skips_existing_products_without_overwriting_them(): void
    {
        Storage::fake('public');
        $existing = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'GLOBAL-ULTRA SERIES',
            'slug' => 'global-ultra-series',
            'short_description' => 'Existing CMS description.',
            'status' => 'draft',
        ]);

        $this->seed(LegacyProductCatalogSeeder::class);

        $this->assertSame(6, Product::withTrashed()->count());
        $this->assertSame(1, Product::withTrashed()->where('slug', 'global-ultra-series')->count());
        $this->assertSame('Existing CMS description.', $existing->refresh()->short_description);
        $this->assertSame('draft', $existing->status);
    }

    public function test_admin_can_edit_and_publish_legacy_products_through_the_existing_cms(): void
    {
        Storage::fake('public');
        $this->seed(LegacyProductCatalogSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $product = Product::query()->where('slug', 'global-straight-cut')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('GLOBAL-STRAIGHT CUT')
            ->assertSee('aria-label="Edit GLOBAL-STRAIGHT CUT"', false);
        $this->actingAs($admin)->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Core Cutting Machines')
            ->assertSee('Current product image');

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category' => 'Core Cutting Machines',
            'name' => 'GLOBAL-STRAIGHT CUT',
            'short_description' => 'CMS-updated legacy description.',
            'description' => '',
            'status' => 'draft',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'short_description' => 'CMS-updated legacy description.',
            'status' => 'draft',
        ]);
        $this->get(route('products'))->assertDontSee('GLOBAL-STRAIGHT CUT');

        $this->actingAs($admin)->patch(route('admin.products.publish', $product))
            ->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'published']);
    }

    public function test_public_catalog_includes_legacy_and_published_cms_products_but_not_drafts_or_deleted_products(): void
    {
        Storage::fake('public');
        $this->seed(LegacyProductCatalogSeeder::class);

        Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'New CMS Machine',
            'slug' => 'new-cms-machine',
            'short_description' => 'A newly published product.',
            'status' => 'published',
        ]);
        Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Hidden Draft Machine',
            'slug' => 'hidden-draft-machine',
            'short_description' => 'This draft stays private.',
            'status' => 'draft',
        ]);
        $deleted = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Deleted Machine',
            'slug' => 'deleted-machine',
            'short_description' => 'This deleted product stays private.',
            'status' => 'published',
        ]);
        $deleted->delete();

        $response = $this->get(route('products'))->assertOk()
            ->assertSee('New CMS Machine')
            ->assertSee('GLOBAL-STRAIGHT CUT')
            ->assertSee('GLOBAL-SWING SHEAR')
            ->assertSee('GLOBAL-ULTRA SERIES')
            ->assertSee('GLOBAL-PRO SERIES')
            ->assertSee('GLOBAL-ECO SERIES')
            ->assertSee('GLOBAL-STD SERIES')
            ->assertDontSee('Hidden Draft Machine')
            ->assertDontSee('Deleted Machine')
            ->assertSee('storage/products/legacy-global-straight-cut.png');

        $products = $response->viewData('products');
        $this->assertSame(7, $products->total());

        $content = $response->getContent();
        $lastPosition = -1;
        foreach ([
            'GLOBAL-STRAIGHT CUT',
            'GLOBAL-SWING SHEAR',
            'GLOBAL-ULTRA SERIES',
            'GLOBAL-PRO SERIES',
            'GLOBAL-ECO SERIES',
            'GLOBAL-STD SERIES',
        ] as $name) {
            $position = strpos($content, $name);
            $this->assertNotFalse($position);
            $this->assertGreaterThan($lastPosition, $position);
            $lastPosition = $position;
        }
    }

    public function test_product_validation_rejects_missing_required_fields(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        $this->actingAs($editor)->post(route('admin.products.store'), [])->assertSessionHasErrors([
            'category', 'name', 'short_description', 'status',
        ]);
    }

    public function test_product_can_be_restored_from_trash(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');
        $product = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Restorable Machine',
            'slug' => 'restorable-machine',
            'short_description' => 'Restore test.',
            'status' => 'draft',
        ]);

        $this->actingAs($editor)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        $this->actingAs($editor)->get(route('admin.products.index', ['trash' => '1']))
            ->assertOk()
            ->assertSee('Restorable Machine');

        $this->actingAs($editor)->patch(route('admin.products.restore', $product->id))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null]);
    }

    public function test_replacing_product_image_deletes_only_the_previous_stored_image_after_update(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();
        $editor->assignRole('editor');
        $oldImage = UploadedFile::fake()->image('old.png')->store('products', 'public');
        $product = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Image Update Machine',
            'slug' => 'image-update-machine',
            'short_description' => 'Image replacement test.',
            'image_path' => $oldImage,
            'status' => 'draft',
        ]);

        $this->actingAs($editor)->put(route('admin.products.update', $product), [
            'category' => 'Core Cutting Machines',
            'name' => 'Image Update Machine',
            'short_description' => 'Image replacement test.',
            'image' => UploadedFile::fake()->image('new.png'),
            'status' => 'published',
        ]);

        $product->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_public_catalog_is_paginated(): void
    {
        foreach (range(1, 15) as $index) {
            Product::create([
                'category' => 'Core Cutting Machines',
                'name' => 'Catalog '.$index,
                'slug' => 'catalog-'.$index,
                'short_description' => 'Catalog pagination test.',
                'status' => 'published',
            ]);
        }

        $response = $this->get(route('products', ['page' => 2]));
        $response->assertOk()->assertSee('Catalog 15');
        $this->assertInstanceOf(AbstractPaginator::class, $response->viewData('products'));
    }

    public function test_product_datatable_search_sort_and_page_size_cover_the_full_server_query(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        foreach (range(1, 13) as $index) {
            Product::create([
                'category' => 'Core Cutting Machines',
                'name' => sprintf('Table Product %02d', $index),
                'slug' => 'table-product-'.$index,
                'short_description' => 'Server-side product table test.',
                'status' => 'draft',
            ]);
        }

        $response = $this->actingAs($editor)->get(route('admin.products.index', [
            'q' => 'Table Product',
            'sort' => 'name',
            'direction' => 'asc',
            'per_page' => 10,
        ]))->assertOk()->assertSee('Rows per page')->assertSee('Showing 1–10 of 13 records');

        $products = $response->viewData('products');
        $this->assertSame(10, $products->perPage());
        $this->assertSame('Table Product 01', $products->first()->name);
        $this->assertSame(13, $products->total());
    }
}
