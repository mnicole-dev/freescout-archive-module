<?php

namespace Modules\Archive\Entities;

use Illuminate\Database\Eloquent\Model;

class ArchivedConversation extends Model
{
    protected $table = 'archived_conversations';
    protected $fillable = ['conversation_id', 'archived_by_user_id'];
}
