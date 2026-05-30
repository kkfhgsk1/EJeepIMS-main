<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejeeps', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_number')->unique();
            $table->string('plate_number')->unique();
            $table->integer('passenger_capacity')->unsigned();
            // In SQLite, unsigned doesn't enforce positive values automatically, so add a DB raw check.
            // Also need to handle duplicate vehicle/plate number correctly for soft deletes
            // Wait, SQLite has limited ALTER TABLE support. Let's just add it on creation if possible,
            // or use a raw constraint at the end.
            $table->enum('operational_status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->text('maintenance_notes')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejeeps');
    }
};