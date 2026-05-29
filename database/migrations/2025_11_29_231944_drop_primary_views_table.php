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
        Schema::table('views', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['member_id']);
            $table->dropPrimary(['user_id', 'member_id']);
        });

        Schema::dropIfExists('views');

        Schema::create('views', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); //who created the view
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete(); //who was viewed
            $table->timestamp('read_at')->nullable(); //when member_id reads the view
            $table->index(['member_id', 'read_at', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
