<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('espaces_pedagogiques', function (Blueprint $table) {
            $table->id();
            $table->string('nom_matiere');
            $table->text('description')->nullable();
            $table->foreignId('formateur_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('espaces_pedagogiques');
    }
};