<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        DB::table('users')->where('role', 'officer')->update(['role' => 'staff']);

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('staff')->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        DB::table('users')->where('role', 'staff')->update(['role' => 'officer']);

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('officer')->change();
        });
    }
};
