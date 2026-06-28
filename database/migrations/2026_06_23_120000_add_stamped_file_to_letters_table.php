<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->string('stamped_file_path')->nullable()->after('rejection_note');
            $table->timestamp('stamped_at')->nullable()->after('stamped_file_path');
        });
    }

    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropColumn(['stamped_file_path', 'stamped_at']);
        });
    }
};
