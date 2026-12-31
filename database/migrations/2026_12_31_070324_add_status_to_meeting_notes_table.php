<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meeting_notes', function (Blueprint $table) {
            // Status notulensi: pending (menunggu), approved (disetujui), rejected (ditolak)
            $table->string('status')->default('pending')->after('attachment');
            $table->text('rejection_notes')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('meeting_notes', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_notes']);
        });
    }
};
