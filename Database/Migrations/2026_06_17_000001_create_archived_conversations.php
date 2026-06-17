<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivedConversations extends Migration
{
    public function up()
    {
        if (Schema::hasTable('archived_conversations')) {
            return;
        }
        Schema::create('archived_conversations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('conversation_id')->unique();
            $table->unsignedInteger('archived_by_user_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        // Non destructif : conserver les archivages à la désactivation du module.
    }
}
