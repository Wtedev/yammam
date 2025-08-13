<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // مُقدّم الطلب
            $table->string('office_number')->nullable(); // يُسحب من المستخدم وقت الطلب (سجل تاريخي)
            $table->enum('status', ['pending', 'processed', 'delivered', 'cancelled'])->default('pending');

            // نترك تفاصيل العناصر لجدول order_product
            $table->decimal('total_price', 10, 2); // السعر الإجمالي
            $table->timestamp('order_time'); // وقت الطلب
            $table->timestamp('delivery_time')->nullable(); // وقت التوصيل

            $table->enum('payment_method', ['network', 'bank_transfer', 'cash']);
            $table->string('payment_image_url')->nullable(); // إيصال التحويل البنكي

            $table->timestamp('first_viewed_at')->nullable();
            $table->foreignId('first_viewed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // فهارس أداء
            $table->index(['status', 'order_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
