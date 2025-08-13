<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // قد يكون الضيف مجهول
            $table->string('name')->nullable();
            $table->text('suggestion');
            $table->enum('type', ['suggestion', 'complaint', 'compliment'])->default('suggestion');
            $table->enum('status', ['new', 'reviewing', 'approved', 'rejected', 'implemented'])->default('new');
            $table->boolean('anonymous')->default(false);

            $table->timestamp('first_viewed_at')->nullable();
            $table->foreignId('first_viewed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // فهارس أداء
            $table->index(['status', 'type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suggestions');
    }
};
