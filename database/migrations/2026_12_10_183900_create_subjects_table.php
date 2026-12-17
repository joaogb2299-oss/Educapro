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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();

            // Usuário responsável pela matéria
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Informações da matéria
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color')->default('#174D38');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};