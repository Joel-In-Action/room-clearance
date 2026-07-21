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
        // room_clearances - one record per departure cycle
        Schema::create('room_clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['confirmed', 'vacant', 'departure', 'inhouse', 'undermaintenance', 'arrival'])->default('vacant');
            
            $table->enum('housekeeping_status', ['pending','cleared'])->default('pending');
            $table->foreignId('housekeeping_by')->nullable()->constrained('users');
            $table->timestamp('housekeeping_at')->nullable();

            $table->enum('maintenance_status', ['pending','cleared'])->default('pending');
            $table->foreignId('maintenance_by')->nullable()->constrained('users');
            $table->timestamp('maintenance_at')->nullable();

            $table->enum('it_status', ['pending','cleared'])->default('pending');
            $table->foreignId('it_by')->nullable()->constrained('users');
            $table->timestamp('it_at')->nullable();

            $table->enum('supervisor_status', ['pending','confirmed'])->default('pending');
            $table->foreignId('supervisor_by')->nullable()->constrained('users');
            $table->timestamp('supervisor_at')->nullable();

            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roomsclearances');
    }
};
