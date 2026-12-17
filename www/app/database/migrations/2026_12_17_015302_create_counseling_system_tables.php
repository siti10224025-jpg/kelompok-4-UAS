<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pasien', 'admin', 'psikolog'])->default('pasien')->after('email');
            $table->date('birth_date')->nullable()->after('role');
            $table->string('phone')->nullable()->after('birth_date');
        });

        Schema::create('psychologists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title_degree');
            $table->string('specialization');
            $table->text('bio')->nullable();
            $table->decimal('fee', 10, 2)->default(150000);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->integer('duration_minutes')->default(60);
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_code')->unique();
            $table->string('name');
            $table->enum('age_category', ['anak', 'remaja', 'dewasa']);
            $table->enum('status', ['tersedia', 'maintenance'])->default('tersedia');
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psychologist_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('psychologist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('patient_age');
            $table->enum('age_category', ['anak', 'remaja', 'dewasa']);
            $table->text('complaint');
            $table->string('payment_proof')->nullable();
            $table->enum('status', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'terkonfirmasi',
                'ditolak',
                'reschedule'
            ])->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('services');
        Schema::dropIfExists('psychologists');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'birth_date', 'phone']);
        });
    }
};