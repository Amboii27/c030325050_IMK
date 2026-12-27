<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            if (! Schema::hasColumn('training_schedules', 'wave_number')) {
                $table->unsignedInteger('wave_number')->nullable()->after('instructor_id');
            }
            if (! Schema::hasColumn('training_schedules', 'registration_open_date')) {
                $table->date('registration_open_date')->nullable()->after('batch_name');
            }
            if (! Schema::hasColumn('training_schedules', 'registration_close_date')) {
                $table->date('registration_close_date')->nullable()->after('registration_open_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            foreach (['wave_number', 'registration_open_date', 'registration_close_date'] as $col) {
                if (Schema::hasColumn('training_schedules', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
