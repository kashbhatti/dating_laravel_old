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
        Schema::table('profile_questions', function (Blueprint $table) {
            $table->boolean('is_filter_question')->after('is_required')->default(false);
            $table->unsignedTinyInteger('filter_sort_order')->after('is_filter_question')->default(0);
            $table->index('is_filter_question');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_questions', function (Blueprint $table) {
            $table->dropIndex(['is_filter_question']);
            $table->dropColumn('is_filter_question');
            $table->dropColumn('filter_sort_order');
        });
    }
};
