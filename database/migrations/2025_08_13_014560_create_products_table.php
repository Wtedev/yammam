<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->enum('type', ['fixed', 'weekly'])->default('fixed');
            // في حالة weekly تُملأ الحقول التالية لظهور المنتج ضمن نطاق تاريخي
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->integer('preparation_time')->default(15); // بالدقائق
            $table->integer('calories')->nullable();
            $table->integer('walking_time')->nullable(); // بالدقائق
            $table->string('image')->nullable();

            $table->integer('order_count')->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->boolean('is_available')->default(true);

            $table->timestamps();

            // فهارس أداء
            $table->index('category_id');
            $table->index('type');
            $table->index('is_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
