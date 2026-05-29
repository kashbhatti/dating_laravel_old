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
        Schema::create('declines', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); //who created the decline
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete(); //who was declined
            $table->primary(['user_id', 'member_id']); // Composite primary key
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('declines');
    }
};
