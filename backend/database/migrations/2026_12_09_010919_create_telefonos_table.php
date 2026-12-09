<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void
 {
 Schema::create('telefonos', function (Blueprint $table) {
 $table->id();
 $table->foreignId('persona_id')
 ->constrained('personas')->restrictOnDelete();
 $table->string('numero', 20);
 $table->string('tipo', 30);
 $table->integer('created_by');
 $table->integer('deleted_by')->nullable();
 $table->integer('updated_by')->nullable();
 $table->timestamps();
 $table->softDeletes();
 });
 }
 public function down(): void
 {
 Schema::dropIfExists('telefonos');
 }
};