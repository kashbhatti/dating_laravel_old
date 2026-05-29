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
        Schema::create('likes', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); //who created the like
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete(); //who was liked
            $table->primary(['user_id', 'member_id']); // Composite primary key
            $table->index(['user_id']); //these are "my likes".
            $table->timestamp('read_at')->nullable(); //when member_id reads the like
            $table->index(['member_id', 'read_at', 'created_at']); //to fetch likes that I haven't read yet, I'm the member_id
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
