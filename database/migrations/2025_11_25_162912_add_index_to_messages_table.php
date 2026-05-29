<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Speeds up join on user_id with filter on is_dummy
            $table->index(['user_id', 'is_dummy'], 'profiles_user_is_dummy_idx');
        });

        Schema::table('likes', function (Blueprint $table) {
            // For l1: WHERE user_id = ? AND member_id = users.id
            $table->index(['user_id', 'member_id'], 'likes_user_member_idx');

            // For l2: WHERE member_id = ? AND user_id = users.id
            $table->index(['member_id', 'user_id'], 'likes_member_user_idx');

            // Optional but recommended to prevent duplicates
            $table->unique(['user_id', 'member_id'], 'likes_user_member_uniq');
        });

        Schema::table('chats', function (Blueprint $table) {
            $table->index(['sender_user_id', 'recipient_user_id'], 'chats_sender_recipient_idx');
            $table->index(['recipient_user_id', 'sender_user_id'], 'chats_recipient_sender_idx');

            // If you frequently fetch the most recent chat, this can help sorts:
            $table->index(['created_at'], 'chats_created_at_idx');
        });

        Schema::table('messages', function (Blueprint $table) {
            // 1) Paging and sorting messages in a chat
            $table->index(['chat_id', 'created_at'], 'messages_chat_created_idx');

            // 2) Efficiently marking messages as read for a chat and user
            $table->index(['chat_id', 'recipient_user_id', 'is_read'], 'messages_chat_recipient_read_idx');

            // 3) Speed up unread counts per chat for current recipient
            $table->index(['recipient_user_id', 'is_read', 'chat_id'], 'messages_recipient_read_chat_idx');

            //    this composite supports that job well
            $table->index(['is_read', 'email_sent_at', 'created_at', 'recipient_user_id', 'sender_user_id'], 'messages_unread_email_created_recipient_sender_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropIndex('profiles_user_is_dummy_idx');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_chat_created_idx');
            $table->dropIndex('messages_chat_recipient_read_idx');
            $table->dropIndex('messages_recipient_read_chat_idx');
            $table->dropIndex('messages_unread_email_created_recipient_sender_idx');
            // leave email_sent_at column as-is if already used elsewhere
        });

        Schema::table('chats', function (Blueprint $table) {
            $table->dropIndex('chats_sender_recipient_idx');
            $table->dropIndex('chats_recipient_sender_idx');
            $table->dropIndex('chats_created_at_idx');
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->dropUnique('likes_user_member_uniq');
            $table->dropIndex('likes_user_member_idx');
            $table->dropIndex('likes_member_user_idx');
        });
    }
};
