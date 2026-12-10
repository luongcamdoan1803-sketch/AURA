<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Xóa bảng banner bản cũ (1 dòng) nếu đã lỡ tạo, rồi tạo lại dạng nhiều banner
        Schema::dropIfExists('site_banners');

        Schema::create('site_banners', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('small_text')->nullable();
            $table->string('title');
            $table->string('message')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text')->default('KHÁM PHÁ BỘ SƯU TẬP');
            $table->string('button_link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_banners');
    }
};