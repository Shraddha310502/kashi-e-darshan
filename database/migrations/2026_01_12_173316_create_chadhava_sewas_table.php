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
    Schema::create('chadhava_sewas', function (Blueprint $table) {
        $table->id();

        // Puja
        $table->string('puja_image')->nullable();
        $table->string('puja_name');
        $table->string('puja_title')->nullable();
        $table->string('puja_subtitle')->nullable();

        // Temple
        $table->string('temple_icon')->nullable();
        $table->string('temple_title')->nullable();
        $table->string('temple_description')->nullable();

        // Calendar / Schedule
        $table->string('calendar_icon')->nullable();
        $table->date('date')->nullable();
        $table->time('time')->nullable();

        // Description
        $table->text('puja_chadhava_description')->nullable();

        

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chadhava_sewas');
    }
};
