<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('meeting_notes', function (Blueprint $table) {
            $table->time('start_time')->nullable()->change();
            $table->string('location')->nullable()->change();
            $table->text('discussion')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meeting_notes', function (Blueprint $table) {
            $table->time('start_time')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
            $table->text('discussion')->nullable(false)->change();
        });
    }
};
