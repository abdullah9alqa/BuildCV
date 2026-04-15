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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_uuid')->unique(); // المعرف الفريد للجلسة
            $table->string('email');               // إيميل المستخدم للتواصل
            $table->string('stripe_id')->nullable(); // رقم العملية في سترايب
            $table->decimal('amount', 8, 2);       // المبلغ
            $table->string('status')->default('pending'); // (pending, paid, failed)
            $table->string('pdf_path')->nullable(); // مسار ملف الـ PDF بعد التوليد
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
