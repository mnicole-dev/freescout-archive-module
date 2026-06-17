# FreeScout Archive Module

Archive conversations to set them aside. An archived conversation **leaves all active folders** and
appears in a dedicated per-mailbox **Archived** folder — without changing its status. Unarchiving puts
it back exactly where it was.

## Features
- Archive / Unarchive button on the conversation.
- Bulk "Archive" action from the conversation list (select several → archive).
- Per-mailbox **Archived** folder (auto-created; new mailboxes get it automatically).
- Archived conversations are hidden from Inbox / Mine / Assigned / etc.
- Status is preserved (orthogonal to active/pending/closed).

## How it works
Pure Eventy hooks + a small `archived_conversations` table. The `folder.conversations_query` hook
defines the Archived folder and excludes archived conversations from every other folder. No core changes.

## Requirements
FreeScout ≥ 1.8.0. No composer dependencies.

## Installation
```bash
cd Modules
git clone https://github.com/mnicole-dev/freescout-archive-module Archive
```
Activate **Archive** in **Manage → Modules**.

> If installing via CLI in a container, run `artisan` as the web user, not root.

## License
AGPL-3.0 — see [LICENSE](LICENSE).
