<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('proname');

            $table->unsignedInteger('cateid');
            $table->foreignId('brandid')->nullable()->constrained('brands');

            $table->string('slug')->unique();
            $table->integer('price');
            $table->string('image')->nullable()->default('default.png');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('cateid')
                ->references('cateid')
                ->on('categories');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};