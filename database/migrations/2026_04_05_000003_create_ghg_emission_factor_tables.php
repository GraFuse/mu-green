<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ghg_scopes', function (Blueprint $table) {
            $table->id();
            $table->string('scope');             // "Scope 1", "Scope 2", "Scope 3"
            $table->string('description_th');    // scope_description
            $table->timestamps();
        });

        Schema::create('ghg_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ghg_scope_id')->constrained()->cascadeOnDelete();
            $table->string('activity_no');       // "1.1", "1.2", "3.4", …
            $table->string('name_th');           // activity_name
            $table->timestamps();
        });

        Schema::create('ghg_emission_factors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ghg_activity_id')->constrained()->cascadeOnDelete();
            $table->string('item_name');
            $table->string('unit');
            $table->decimal('emission_factor', 12, 6)->nullable();  // null for unset values
            $table->string('ref_sheet')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ghg_emission_factors');
        Schema::dropIfExists('ghg_activities');
        Schema::dropIfExists('ghg_scopes');
    }
};
