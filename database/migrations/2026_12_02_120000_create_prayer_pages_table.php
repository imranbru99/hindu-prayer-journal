<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_title');
            $table->date('prayed_on')->nullable();
            $table->string('held_name');
            $table->boolean('private')->default(false);
            $table->unsignedInteger('minutes')->default(0);
            $table->string('watch');
            $table->text('words')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_pages');
    }
};
