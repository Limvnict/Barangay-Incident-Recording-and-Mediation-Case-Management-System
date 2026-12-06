<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->string('complainant_signature_path')->nullable()->after('narrative');
            $table->timestamp('signature_verified_at')->nullable()->after('complainant_signature_path');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn(['complainant_signature_path', 'signature_verified_at']);
        });
    }
};