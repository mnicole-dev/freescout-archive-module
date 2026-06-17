<?php

namespace Modules\Archive\Http\Controllers;

use App\Conversation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Archive\Entities\ArchivedConversation;

class ArchiveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Request $request, $conversation)
    {
        $conversation = Conversation::findOrFail($conversation);
        $this->authorize('viewCached', $conversation);

        $row = ArchivedConversation::where('conversation_id', $conversation->id)->first();
        if ($row) {
            $row->delete();
            $archived = false;
        } else {
            ArchivedConversation::create([
                'conversation_id'     => $conversation->id,
                'archived_by_user_id' => auth()->id(),
            ]);
            $archived = true;
        }

        $conversation->mailbox->updateFoldersCounters();

        return response()->json([
            'status'   => 'success',
            'archived' => $archived,
            'msg'      => $archived ? __('Conversation archived.') : __('Conversation unarchived.'),
        ]);
    }

    public function bulk(Request $request)
    {
        $ids = (array) $request->input('conversation_ids', []);
        $mailboxes = [];
        $count = 0;
        foreach ($ids as $id) {
            $conversation = Conversation::find($id);
            if (!$conversation) {
                continue;
            }
            try {
                $this->authorize('viewCached', $conversation);
            } catch (\Throwable $e) {
                continue; // ignorer les conversations non autorisées
            }
            ArchivedConversation::firstOrCreate(
                ['conversation_id' => $conversation->id],
                ['archived_by_user_id' => auth()->id()]
            );
            if ($conversation->mailbox) {
                $mailboxes[$conversation->mailbox_id] = $conversation->mailbox;
            }
            $count++;
        }
        foreach ($mailboxes as $mailbox) {
            $mailbox->updateFoldersCounters();
        }

        return response()->json(['status' => 'success', 'count' => $count, 'msg' => __('Conversations archived.')]);
    }
}
