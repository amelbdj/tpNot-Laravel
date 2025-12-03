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
    Schema::create('projects', function (Blueprint $table) {
        $table->id(); 
        $table->string('description')->nullable();   // ← parenthèses obligatoires
        $table->string('title');
        $table->json('technologie')->nullable();     // ← parenthèses obligatoires
        $table->enum('status', ['draft', 'in_progress', 'completed'])->default('draft');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
