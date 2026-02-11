<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('shopify_id')->unique();
            $table->string('title');
            $table->string('handle');
            $table->text('body_html')->nullable();
            $table->string('vendor');
            $table->string('product_type');
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->index('handle');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
