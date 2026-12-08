<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tbl_guru', 'foto_guru')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                $table->string('foto_guru')->nullable()->after('id_mapel');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tbl_guru', 'foto_guru')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                $table->dropColumn('foto_guru');
            });
        }
    }
};