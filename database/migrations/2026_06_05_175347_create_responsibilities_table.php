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
        Schema::create('responsibilities', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->constrained()
        ->onDelete('cascade');

    $table->enum('type', [
        'BERGER',
        'PILOTE',
        'COPILOTE',
        'RESPONSABLE'
    ]);

    $table->enum('structure_type', [
        'FDD',
        'FI',
        'DEPARTMENT'
    ]);

    $table->unsignedBigInteger('structure_id');

    $table->foreignId('assigned_by')
        ->constrained('users')
        ->onDelete('cascade');

    $table->timestamps();

    // éviter double rôle identique sur même structure
    $table->unique(['user_id', 'type', 'structure_type', 'structure_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsibilities');
    }
};
