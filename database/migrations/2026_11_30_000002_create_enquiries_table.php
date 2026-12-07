<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->string('company')->nullable();
            $table->string('inquiry_type', 100);
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new');
            $table->json('details')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['inquiry_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
