<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            if (!Schema::hasColumn('comments', 'is_spam')) {
                $table->boolean('is_spam')->default(false)->after('user_id');
            }

            if (!Schema::hasColumn('comments', 'spam_type')) {
                $table->string('spam_type')->nullable()->after('is_spam');
            }

            if (!Schema::hasColumn('comments', 'spam_reason')) {
                $table->text('spam_reason')->nullable()->after('spam_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            if (Schema::hasColumn('comments', 'spam_reason')) {
                $table->dropColumn('spam_reason');
            }

            if (Schema::hasColumn('comments', 'spam_type')) {
                $table->dropColumn('spam_type');
            }

            if (Schema::hasColumn('comments', 'is_spam')) {
                $table->dropColumn('is_spam');
            }
        });
    }
};
