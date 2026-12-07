<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (Schema::hasTable('products')) {
            foreach (DB::table('products')->select('category')->distinct()->whereNotNull('category')->pluck('category') as $name) {
                $base = Str::slug($name) ?: 'category';
                $slug = $base;
                $suffix = 2;

                while (DB::table('categories')->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$suffix++;
                }

                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
