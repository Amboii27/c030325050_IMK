<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')
                ->constrained('trainings')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained('instructors')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('batch_name', 100);
            $table->date('start_date')->index();
            $table->date('end_date')->nullable();
            $table->string('schedule_time', 80)->nullable();
            $table->string('location', 200);
            $table->unsignedInteger('quota')->default(30);
            // string (bukan ENUM DB) agar kompatibel MySQL & PostgreSQL
            $table->string('status', 20)->default('buka')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
    }
};
