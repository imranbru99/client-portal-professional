<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0612_record', function (Blueprint $table) {
            $table->id();
            $table->string('matter_code');
            $table->string('client_name');
            $table->string('handler_name');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->string('external_ref');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0612_record');
    }
};
