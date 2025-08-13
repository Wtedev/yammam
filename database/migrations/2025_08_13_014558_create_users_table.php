<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المستخدم
            $table->string('mobile')->unique(); // رقم الجوال (فريد)
            $table->string('office_number')->nullable(); // رقم المكتب
            $table->string('password'); // كلمة المرور (مشفرة)
            $table->enum('role', ['admin', 'user', 'guest'])->default('user'); // الصلاحيات
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
