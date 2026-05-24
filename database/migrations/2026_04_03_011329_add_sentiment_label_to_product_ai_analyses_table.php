<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_ai_analyses', function (Blueprint $table) {
            $table->string('sentiment_label')->nullable()->after('average_rating');
        });
    }

    public function down(): void
    {
        Schema::table('product_ai_analyses', function (Blueprint $table) {
            $table->dropColumn('sentiment_label');
        });
    }
};
