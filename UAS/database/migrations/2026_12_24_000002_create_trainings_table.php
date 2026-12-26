<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 50)->default('Pelatihan Klinis')->index();
            $table->text('description');
            $table->string('instructor', 150)->nullable();
            $table->date('start_date')->index();
            $table->date('end_date')->nullable();
            $table->string('location', 200);
            $table->unsignedInteger('quota')->nullable();
            $table->string('certification_name', 150)->nullable();
            $table->date('registration_deadline')->nullable();
            // Menggunakan string agar kompatibel dengan MySQL & PostgreSQL (tanpa ENUM ketat)
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('image', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
