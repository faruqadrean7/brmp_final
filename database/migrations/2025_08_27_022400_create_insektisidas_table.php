<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insektisida', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->string('bahan_aktif');
            $table->string('sasaran');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insektisida');
    }
};