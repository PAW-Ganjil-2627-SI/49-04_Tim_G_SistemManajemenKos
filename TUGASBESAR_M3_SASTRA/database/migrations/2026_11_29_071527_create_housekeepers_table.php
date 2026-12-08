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
        Schema::create('housekeepers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('task', 60)->index();
            $table->string('assigned_area', 120);
            $table->string('shift', 40)->index();
            $table->string('phone', 25);
            $table->string('status', 40)->index();
            $table->date('joined_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housekeepers');
    }
};
