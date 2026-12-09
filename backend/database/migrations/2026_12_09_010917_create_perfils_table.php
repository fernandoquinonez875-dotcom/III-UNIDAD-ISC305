<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void
 {
 Schema::create('perfiles', function (Blueprint $table) {
 $table->id();
 $table->foreignId('persona_id')->unique()
 ->constrained('personas')->restrictOnDelete();
 $table->string('direccion', 150);
 $table->string('ocupacion', 80)->nullable();
 $table->integer('created_by');
 $table->integer('deleted_by')->nullable();
 $table->integer('updated_by')->nullable();
 $table->timestamps();
 $table->softDeletes();
 });
 }
 public function down(): void
 {
 Schema::dropIfExists('perfiles');
 }
};