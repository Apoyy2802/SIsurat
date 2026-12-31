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
        Schema::table('letters', function (Blueprint $table) {
            $table->enum('signature_type', ['qr_code', 'manual'])->default('qr_code')->after('notes');
            $table->string('signer_1_name')->nullable()->after('signature_type');
            $table->string('signer_1_position')->nullable()->after('signer_1_name');
            $table->string('signer_2_name')->nullable()->after('signer_1_position');
            $table->string('signer_2_position')->nullable()->after('signer_2_name');
            $table->string('signer_3_name')->nullable()->after('signer_2_position');
            $table->string('signer_3_position')->nullable()->after('signer_3_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropColumn([
                'signature_type',
                'signer_1_name',
                'signer_1_position',
                'signer_2_name',
                'signer_2_position',
                'signer_3_name',
                'signer_3_position',
            ]);
        });
    }
};
