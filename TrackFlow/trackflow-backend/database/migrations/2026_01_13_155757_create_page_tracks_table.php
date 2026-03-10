<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePageTracksTable extends Migration
{
    public function up()
    {
        Schema::create('page_tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('page_url');
            $table->string('page_title')->nullable();
            $table->integer('time_spent')->default(0); // in seconds
            $table->date('date');
            $table->timestamps();
            
            $table->index(['user_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('page_tracks');
    }
}