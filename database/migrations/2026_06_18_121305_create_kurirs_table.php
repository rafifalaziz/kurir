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
        Schema::create('kurirs', function (Blueprint $table) {
            $table->id();

            $table->string('nama');
            $table->string('telepon')->unique();
            $table->string('email')->nullable()->unique();
            $table->text('alamat')->nullable();

            // Level kurir 1 - 5
            $table->unsignedTinyInteger('level')->default(1);

            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->string('jenis_kendaraan')->nullable(); // Motor, Mobil, dll
            $table->string('plat_kendaraan')->nullable();

            $table->string('foto')->nullable();

            $table->decimal('last_location_lat', 10, 7)->nullable();
            $table->decimal('last_location_lng', 10, 7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kurirs');
    }
};
