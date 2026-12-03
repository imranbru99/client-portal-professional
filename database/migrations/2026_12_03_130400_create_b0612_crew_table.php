<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0612_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('active_crew')->default(false);
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->boolean('overtime_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0612_crew');
    }
};
