<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('espace_promotion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('espace_pedagogique_id')->constrained()->onDelete('cascade');
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['espace_pedagogique_id', 'promotion_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('espace_promotion');
    }
};