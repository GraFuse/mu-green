<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create lookup tables
        Schema::create('faculty_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name_th')->unique();
            $table->string('name_en')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('operation_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_th')->unique();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Add nullable FK columns to faculties
        Schema::table('faculties', function (Blueprint $table) {
            $table->foreignId('faculty_group_id')
                ->nullable()
                ->after('name_en')
                ->constrained('faculty_groups')
                ->nullOnDelete();

            $table->foreignId('operation_type_id')
                ->nullable()
                ->after('faculty_group_id')
                ->constrained('operation_types')
                ->nullOnDelete();
        });

        // 3. Migrate existing string data → FK references
        $now = now();

        // กลุ่มคณะ
        $groups = DB::table('faculties')
            ->whereNotNull('group_name_th')
            ->where('group_name_th', '!=', '')
            ->distinct()
            ->pluck('group_name_th');

        foreach ($groups as $name) {
            $id = DB::table('faculty_groups')->insertGetId([
                'name_th'    => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('faculties')
                ->where('group_name_th', $name)
                ->update(['faculty_group_id' => $id]);
        }

        // ประเภทการดำเนินงาน
        $types = DB::table('faculties')
            ->whereNotNull('operation_type')
            ->where('operation_type', '!=', '')
            ->distinct()
            ->pluck('operation_type');

        foreach ($types as $name) {
            $id = DB::table('operation_types')->insertGetId([
                'name_th'    => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('faculties')
                ->where('operation_type', $name)
                ->update(['operation_type_id' => $id]);
        }

        // 4. Drop old string columns
        Schema::table('faculties', function (Blueprint $table) {
            $table->dropColumn(['group_name_th', 'operation_type']);
        });
    }

    public function down(): void
    {
        // Restore string columns
        Schema::table('faculties', function (Blueprint $table) {
            $table->string('group_name_th')->nullable()->after('name_en');
            $table->string('operation_type')->nullable()->after('group_name_th');
        });

        // Restore string data from FK joins
        DB::statement('
            UPDATE faculties
            SET group_name_th = faculty_groups.name_th
            FROM faculty_groups
            WHERE faculties.faculty_group_id = faculty_groups.id
        ');

        DB::statement('
            UPDATE faculties
            SET operation_type = operation_types.name_th
            FROM operation_types
            WHERE faculties.operation_type_id = operation_types.id
        ');

        // Drop FK columns
        Schema::table('faculties', function (Blueprint $table) {
            $table->dropForeign(['faculty_group_id']);
            $table->dropForeign(['operation_type_id']);
            $table->dropColumn(['faculty_group_id', 'operation_type_id']);
        });

        Schema::dropIfExists('operation_types');
        Schema::dropIfExists('faculty_groups');
    }
};
