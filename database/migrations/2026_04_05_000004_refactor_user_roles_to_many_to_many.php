<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create user_roles pivot table
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->timestamps();

            $table->unique(['user_id', 'role']);
        });

        // 2. Migrate existing single-role data → user_roles
        $now = now();
        $rows = DB::table('users')
            ->whereNotNull('role')
            ->where('role', '!=', '')
            ->select('id', 'role')
            ->get();

        foreach ($rows as $user) {
            DB::table('user_roles')->insert([
                'user_id'    => $user->id,
                'role'       => $user->role,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Drop old single-role column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        // Restore single role column (first role per user)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable()->after('password');
        });

        $rows = DB::table('user_roles')
            ->select('user_id', DB::raw('MIN(role) as role'))
            ->groupBy('user_id')
            ->get();

        foreach ($rows as $row) {
            DB::table('users')
                ->where('id', $row->user_id)
                ->update(['role' => $row->role]);
        }

        Schema::dropIfExists('user_roles');
    }
};
