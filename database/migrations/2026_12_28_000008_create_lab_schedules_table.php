<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laboratory_id')->constrained()->cascadeOnDelete();
            $table->string('activity', 150);
            $table->string('borrower', 150);
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status', 20)->default('terjadwal')->index();
            $table->timestamps();

            $table->index(['laboratory_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_schedules');
    }
};
