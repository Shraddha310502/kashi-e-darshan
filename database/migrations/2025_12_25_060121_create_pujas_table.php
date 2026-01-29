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
        Schema::create('pujas', function (Blueprint $table) {
            $table->id();
            
        $table->string('puja_file');
        $table->string('puja_name');
        $table->string('puja_title');
        $table->string('puja_subtitle');
        $table->text('puja_description');
        $table->text('about_puja');

        $table->string('temple_icon');
        $table->string('temple_title');
        $table->text('temple_description');

        $table->string('benefit_title_1');
        $table->string('benefit_title_2');
        $table->string('benefit_title_3');
        $table->text('benefit_description_1');
        $table->text('benefit_description_2');
        $table->text('benefit_description_3');

        $table->date('date');
        $table->time('time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pujas');
    }
};
