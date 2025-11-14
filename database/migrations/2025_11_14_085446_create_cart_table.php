<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->integer('quantity')->check('quantity > 0');
            $table->decimal('price', 10, 2); // Giá tại thời điểm thêm
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['user_id', 'book_id']); // 1 user chỉ 1 sách trong giỏ
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
