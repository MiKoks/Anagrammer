<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();

            //original
            $table->string('word');

            //normalized form
            $table->string('normalized')->unique();

            //anagram signature
            $table->string('signature');

            $table->unsignedSmallInteger('length');
            $table->timestamps();

            //performance indexes
            $table->index(['length', 'signature']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};

