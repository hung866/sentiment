<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiki_comment_analyses', function (Blueprint $table) {
            if (!Schema::hasColumn('tiki_comment_analyses', 'product_id')) {
                $table->unsignedBigInteger('product_id')->after('id');
            }
            if (!Schema::hasColumn('tiki_comment_analyses', 'summary')) {
                $table->text('summary')->nullable()->after('sentiment');
            }
            if (!Schema::hasColumn('tiki_comment_analyses', 'spam_score')) {
                $table->integer('spam_score')->default(0)->after('summary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tiki_comment_analyses', function (Blueprint $table) {
            $table->dropColumn(['product_id', 'summary', 'spam_score']);
        });
    }
};
