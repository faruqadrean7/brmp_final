<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengendalian_insektisida_pivot', function (Blueprint $table) {
            $table->uuid('pengendalian_id');
            $table->uuid('insektisida_id');

            $table->foreign('pengendalian_id')
                ->references('id')->on('pengendalian')
                ->cascadeOnDelete();

            $table->foreign('insektisida_id')
                ->references('id')->on('insektisida')
                ->cascadeOnDelete();

            $table->primary(['pengendalian_id', 'insektisida_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengendalian_insektisida_pivot');
    }
};
