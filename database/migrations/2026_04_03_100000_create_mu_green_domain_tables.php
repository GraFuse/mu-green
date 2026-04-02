<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained()->cascadeOnDelete();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->string('env_policy_url')->nullable();
            $table->string('env_award_text')->nullable();
            $table->string('env_award_url')->nullable();
            $table->string('env_project_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->text('address')->nullable();
            $table->decimal('gps_lat', 10, 7)->nullable();
            $table->decimal('gps_lng', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fiscal_years', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('faculty_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->decimal('total_area_sqm', 14, 2)->nullable();
            $table->decimal('green_horizontal_sqm', 14, 2)->nullable();
            $table->decimal('green_vertical_sqm', 14, 2)->nullable();
            $table->decimal('parking_sqm', 14, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['faculty_id', 'fiscal_year']);
        });

        Schema::create('faculty_populations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->unsignedInteger('students')->default(0);
            $table->unsignedInteger('staff')->default(0);
            $table->unsignedInteger('visitors')->default(0);
            $table->unsignedInteger('contractors')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['faculty_id', 'fiscal_year']);
        });

        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('name');
            $table->unsignedInteger('floors')->default(1);
            $table->decimal('ground_floor_area_sqm', 14, 2)->nullable();
            $table->decimal('total_usable_area_sqm', 14, 2)->nullable();
            $table->decimal('ac_area_sqm', 14, 2)->nullable();
            $table->text('usage_notes')->nullable();
            $table->boolean('is_smart_building')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('smart_building_options_master', function (Blueprint $table) {
            $table->id();
            $table->string('option_key');
            $table->string('label_th');
            $table->unsignedSmallInteger('fiscal_year');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('building_smart_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->string('option_key');
            $table->boolean('selected')->default(false);
            $table->timestamps();
        });

        Schema::create('procurement_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_th');
            $table->unsignedSmallInteger('fiscal_year');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('procurement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->foreignId('category_id')->constrained('procurement_categories')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('quantity', 14, 4)->nullable();
            $table->string('unit')->nullable();
            $table->decimal('price', 16, 2)->nullable();
            $table->string('purchased_by')->nullable();
            $table->string('transport_method')->nullable();
            $table->decimal('transport_distance_km', 10, 2)->nullable();
            $table->string('usage_type')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('energy_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->unsignedTinyInteger('month');
            $table->string('energy_type');
            $table->string('source')->nullable();
            $table->decimal('quantity_kwh', 16, 4)->nullable();
            $table->string('usage_type')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('building_energy_record', function (Blueprint $table) {
            $table->id();
            $table->foreignId('energy_record_id')->constrained('energy_records')->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('water_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->unsignedTinyInteger('month');
            $table->string('water_source');
            $table->decimal('quantity_m3', 16, 4)->nullable();
            $table->string('usage_type')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('building_water_record', function (Blueprint $table) {
            $table->id();
            $table->foreignId('water_record_id')->constrained('water_records')->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('waste_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_th');
            $table->unsignedSmallInteger('fiscal_year');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('waste_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('period_type');
            $table->string('period_value')->nullable();
            $table->foreignId('waste_category_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity_kg', 16, 4)->nullable();
            $table->string('management_method')->nullable();
            $table->foreignId('building_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('travel_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('travel_type');
            $table->string('origin')->nullable();
            $table->string('destination')->nullable();
            $table->decimal('distance_km', 12, 2)->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('fuel_type')->nullable();
            $table->unsignedInteger('traveler_count')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('name');
            $table->decimal('quantity', 14, 4)->nullable();
            $table->string('unit')->nullable();
            $table->decimal('price', 16, 2)->nullable();
            $table->string('transport_method')->nullable();
            $table->decimal('transport_distance_km', 10, 2)->nullable();
            $table->decimal('ghg_production', 16, 6)->nullable();
            $table->decimal('ghg_use', 16, 6)->nullable();
            $table->decimal('ghg_disposal', 16, 6)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('investment_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('name');
            $table->string('investment_unit')->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->decimal('ghg_per_unit', 16, 6)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->morphs('attachable');
            $table->string('filename');
            $table->string('original_name');
            $table->string('path');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('section');
            $table->string('filename');
            $table->string('path');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('faculty_id')->references('id')->on('faculties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
        });

        Schema::dropIfExists('import_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('investment_records');
        Schema::dropIfExists('product_records');
        Schema::dropIfExists('travel_records');
        Schema::dropIfExists('waste_records');
        Schema::dropIfExists('waste_categories');
        Schema::dropIfExists('building_water_record');
        Schema::dropIfExists('water_records');
        Schema::dropIfExists('building_energy_record');
        Schema::dropIfExists('energy_records');
        Schema::dropIfExists('procurement_items');
        Schema::dropIfExists('procurement_categories');
        Schema::dropIfExists('building_smart_options');
        Schema::dropIfExists('smart_building_options_master');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('faculty_populations');
        Schema::dropIfExists('faculty_areas');
        Schema::dropIfExists('fiscal_years');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
        Schema::dropIfExists('campuses');
        Schema::dropIfExists('universities');
    }
};
