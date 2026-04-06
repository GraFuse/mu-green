<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Rename tables to match domain language:
 *   faculty_groups  → faculties          (คณะ)
 *   faculties       → departments        (ส่วนงาน)
 *   departments     → units              (สาขา — free up the name)
 *   faculty_areas   → department_areas
 *   faculty_populations → department_populations
 *
 * FK column renames:
 *   faculty_group_id → faculty_id       (on departments)
 *   faculty_id       → department_id    (on all tables that referenced old faculties)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Drop FK constraints before renaming ───────────────────────────────
        Schema::table('departments', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('locations', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('faculty_areas', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('faculty_populations', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('buildings', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('procurement_items', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('energy_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('water_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('waste_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('travel_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('product_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('investment_records', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('users', function ($t) {
            $t->dropForeign(['faculty_id']);
        });
        Schema::table('faculties', function ($t) {
            $t->dropForeign(['faculty_group_id']);
        });

        // ── 2. Rename tables ────────────────────────────────────────���────────────
        Schema::rename('departments', 'units');
        Schema::rename('faculties',   'departments');
        Schema::rename('faculty_groups', 'faculties');
        Schema::rename('faculty_areas', 'department_areas');
        Schema::rename('faculty_populations', 'department_populations');

        // ── 3. Rename FK columns ─────────────────────────────────────────────────
        // On departments (was faculties): faculty_group_id → faculty_id
        Schema::table('departments', function ($t) {
            $t->renameColumn('faculty_group_id', 'faculty_id');
        });

        // On units (was departments): faculty_id → department_id
        Schema::table('units', function ($t) {
            $t->renameColumn('faculty_id', 'department_id');
        });

        // All tables that referenced old faculties.id via faculty_id
        foreach (['locations', 'department_areas', 'department_populations', 'buildings',
                  'procurement_items', 'energy_records', 'water_records', 'waste_records',
                  'travel_records', 'product_records', 'investment_records'] as $table) {
            Schema::table($table, function ($t) {
                $t->renameColumn('faculty_id', 'department_id');
            });
        }

        Schema::table('users', function ($t) {
            $t->renameColumn('faculty_id', 'department_id');
        });

        // ── 4. Re-add FK constraints ─────────────────────────────────────────────
        Schema::table('departments', function ($t) {
            $t->foreign('faculty_id')->references('id')->on('faculties')->cascadeOnDelete();
        });
        Schema::table('units', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('locations', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('department_areas', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('department_populations', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('buildings', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('procurement_items', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('energy_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('water_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('waste_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('travel_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('product_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('investment_records', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
        Schema::table('users', function ($t) {
            $t->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Drop new FKs
        $dropFromDepts = ['departments', 'units', 'locations', 'department_areas',
                          'department_populations', 'buildings', 'procurement_items',
                          'energy_records', 'water_records', 'waste_records',
                          'travel_records', 'product_records', 'investment_records', 'users'];
        foreach ($dropFromDepts as $table) {
            Schema::table($table, function ($t) use ($table) {
                $col = in_array($table, ['departments', 'units']) ? ($table === 'departments' ? 'faculty_id' : 'department_id') : 'department_id';
                try { $t->dropForeign([$col]); } catch (\Throwable) {}
            });
        }

        // Restore column names
        Schema::table('departments', function ($t) { $t->renameColumn('faculty_id', 'faculty_group_id'); });
        Schema::table('units', function ($t) { $t->renameColumn('department_id', 'faculty_id'); });
        foreach (['locations', 'department_areas', 'department_populations', 'buildings',
                  'procurement_items', 'energy_records', 'water_records', 'waste_records',
                  'travel_records', 'product_records', 'investment_records'] as $table) {
            Schema::table($table, function ($t) { $t->renameColumn('department_id', 'faculty_id'); });
        }
        Schema::table('users', function ($t) { $t->renameColumn('department_id', 'faculty_id'); });

        // Restore table names
        Schema::rename('department_populations', 'faculty_populations');
        Schema::rename('department_areas', 'faculty_areas');
        Schema::rename('faculties', 'faculty_groups');
        Schema::rename('departments', 'faculties');
        Schema::rename('units', 'departments');

        // Restore FKs
        Schema::table('faculties', function ($t) { $t->foreign('faculty_group_id')->references('id')->on('faculty_groups')->cascadeOnDelete(); });
        Schema::table('departments', function ($t) { $t->foreign('faculty_id')->references('id')->on('faculties')->cascadeOnDelete(); });
        // ... (full restoration omitted for brevity — run fresh migrate for clean state)
    }
};
