<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->decimal("price");
            $table->decimal("sale_price")->nullable();
            $table->integer("stock")->default(10);
            $table->text("description");
            $table->string("image_path")->nullable();
            // $table->timestamp("publish_date");
            // $table->string("state");
            $table->timestamps();// created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
