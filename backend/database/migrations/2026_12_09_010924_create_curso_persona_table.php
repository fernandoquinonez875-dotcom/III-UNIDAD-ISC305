<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void
 {
 Schema::create('curso_persona', function (Blueprint $table) {
 $table->id();
 $table->foreignId('persona_id')
 ->constrained('personas')->restrictOnDelete();
 $table->foreignId('curso_id')
 ->constrained('cursos')->restrictOnDelete();
 $table->unique(['persona_id', 'curso_id']);
 $table->timestamps();
 });
 }
 public function down(): void
 {
 Schema::dropIfExists('curso_persona');
 }
};