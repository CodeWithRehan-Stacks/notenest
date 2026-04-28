<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('note_views', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('note_id')->constrained()->nullOnDelete();
            $table->index(['note_id', 'ip_address', 'viewed_at']);
            $table->index(['note_id', 'user_id', 'viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::table('note_views', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropIndex(['note_id', 'ip_address', 'viewed_at']);
            $table->dropIndex(['note_id', 'user_id', 'viewed_at']);
        });
    }
};
