<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSessionIdToPageTracksTable extends Migration
{
    public function up()
    {
        Schema::table('page_tracks', function (Blueprint $table) {
            $table->string('session_id')->after('user_id');

            // 🔒 Duplicate protection
            $table->unique([
                'user_id',
                'session_id',
                'page_url',
                'date'
            ], 'page_tracks_unique_session');
        });
    }

    public function down()
    {
        Schema::table('page_tracks', function (Blueprint $table) {
            $table->dropUnique('page_tracks_unique_session');
            $table->dropColumn('session_id');
        });
    }
}
