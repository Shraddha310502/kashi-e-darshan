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
        Schema::create('priest_invites', function (Blueprint $table) {
            $table->id();
            $table->string('priest_name');
            $table->string('priest_email');
            $table->string('priest_phone');
            $table->string('puja_name');
            $table->date('puja_date');
            $table->time('puja_time');
            $table->string('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('priest_invites');
    }
};
