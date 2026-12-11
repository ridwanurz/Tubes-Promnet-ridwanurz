<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->year('graduation_year');
            $table->enum('status', ['Bekerja', 'Wirausaha', 'Studi Lanjut', 'Mencari Kerja']);
            $table->string('company_name')->nullable();
            $table->string('position')->nullable();
            $table->enum('relevance', ['Sangat Sesuai', 'Sesuai', 'Kurang Sesuai', 'Tidak Sesuai'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_studies');
    }
};