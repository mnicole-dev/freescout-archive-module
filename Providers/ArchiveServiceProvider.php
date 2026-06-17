<?php

namespace Modules\Archive\Providers;

use App\Conversation;
use App\Folder;
use Illuminate\Support\ServiceProvider;
use Modules\Archive\Entities\ArchivedConversation;

class ArchiveServiceProvider extends ServiceProvider
{
    const FOLDER_TYPE = 220;

    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'archive');
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'archive');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        if (!in_array(self::FOLDER_TYPE, Folder::$public_types)) {
            Folder::$public_types[] = self::FOLDER_TYPE;
        }
        Folder::$types[self::FOLDER_TYPE] = 'Archived';
        Folder::$type_icons[self::FOLDER_TYPE] = 'folder-close';

        $this->hooks();
    }

    public function register()
    {
    }

    public function hooks()
    {
        \Eventy::addFilter('stylesheets', function ($styles) {
            $styles[] = asset('modules/archive/css/archive.css');
            return $styles;
        });
        \Eventy::addFilter('javascripts', function ($scripts) {
            $scripts[] = asset('modules/archive/js/archive.js');
            return $scripts;
        });

        \Eventy::addFilter('folder.type_name', function ($name, $folder) {
            return $folder->type == self::FOLDER_TYPE ? __('Archived') : $name;
        }, 20, 2);

        \Eventy::addFilter('folder.type_icon', function ($icon, $folder) {
            return $folder->type == self::FOLDER_TYPE ? 'folder-close' : $icon;
        }, 20, 2);

        \Eventy::addFilter('folder.conversations_order_by', function ($order_by, $type) {
            return $type == self::FOLDER_TYPE ? [['last_reply_at' => 'desc']] : $order_by;
        }, 20, 2);

        // Cœur du comportement : définit la requête du dossier Archivées et exclut les archivées partout ailleurs.
        \Eventy::addFilter('folder.conversations_query', function ($query, $folder, $user_id) {
            if ($folder->type == self::FOLDER_TYPE) {
                $archived_query = Conversation::where('mailbox_id', $folder->mailbox_id)
                    ->where('state', Conversation::STATE_PUBLISHED)
                    ->where('status', '!=', Conversation::STATUS_SPAM)
                    ->whereIn('conversations.id', function ($q) {
                        $q->select('conversation_id')->from('archived_conversations');
                    });
                // Respecter la restriction « voir uniquement mes conversations assignées »
                // (le cœur l'applique sur les dossiers standard ; on la rejoue ici car on renvoie une requête neuve).
                $user = auth()->user();
                if ($user_id && $user && $user->id == $user_id && $user->canSeeOnlyAssignedConversations()) {
                    $archived_query->where('user_id', $user_id);
                }
                return $archived_query;
            }
            return $query->whereNotIn('conversations.id', function ($q) {
                $q->select('conversation_id')->from('archived_conversations');
            });
        }, 20, 3);

        \Eventy::addFilter('folder.update_counters', function ($updated, $folder) {
            if ($folder->type != self::FOLDER_TYPE) {
                return $updated;
            }
            $count = Conversation::where('mailbox_id', $folder->mailbox_id)
                ->where('state', Conversation::STATE_PUBLISHED)
                ->where('status', '!=', Conversation::STATUS_SPAM)
                ->whereIn('conversations.id', function ($q) {
                    $q->select('conversation_id')->from('archived_conversations');
                })->count();
            $folder->total_count = $count;
            $folder->active_count = $count;
            $folder->save();
            return true;
        }, 20, 2);

        // Bouton Archiver/Désarchiver sur la conversation.
        \Eventy::addAction('conversation.append_action_buttons', function ($conversation, $mailbox) {
            $archived = ArchivedConversation::where('conversation_id', $conversation->id)->exists();
            echo \View::make('archive::button', ['conversation' => $conversation, 'archived' => $archived])->render();
        }, 20, 2);

        // Action groupée dans la liste.
        \Eventy::addAction('bulk_actions.before_delete', function ($mailbox = null) {
            echo \View::make('archive::bulk_action', [])->render();
        }, 20, 1);
    }
}
