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
        Schema::create('gas_readings', function (Blueprint $table) {
            $table->id();
            $table->string('device_id'); // foreign key secara manual (bukan relationship bawaan)
            $table->integer('value'); // nilai analog dari sensor
            $table->enum('status', ['low', 'medium', 'high']);
            $table->timestamps();

            // Optional: Jika ingin relasi FK resmi ke tabel devices
            // $table->foreign('device_id')->references('device_id')->on('devices');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gas_readings');
    }
};
