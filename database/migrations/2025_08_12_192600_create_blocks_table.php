<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * won't show in searches and can't view their profile
     */
    public function up(): void
    {
        Schema::create('blocks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); //who created the block
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete(); //who was blocked
            $table->primary(['user_id', 'member_id']); // Composite primary key
            $table->index(['member_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blocks');
    }
};
