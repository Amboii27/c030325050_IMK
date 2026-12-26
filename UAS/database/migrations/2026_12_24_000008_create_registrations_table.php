<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_schedule_id')
                ->constrained('training_schedules')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('participant_id')
                ->constrained('participants')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('registration_code', 40)->unique();
            $table->timestamp('registered_at')->useCurrent();
            // status pendaftaran: terdaftar, diterima, selesai, batal
            $table->string('status', 20)->default('terdaftar')->index();
            // status sertifikasi: belum, proses, lulus, tidak_lulus
            $table->string('certification_status', 20)->default('belum')->index();
            $table->string('certificate_number', 100)->nullable()->unique();
            $table->timestamps();

            // Mencegah duplikasi pendaftaran peserta yang sama di jadwal yang sama
            $table->unique(['training_schedule_id', 'participant_id'], 'registrations_schedule_participant_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
