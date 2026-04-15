<?php

use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\FacultyAjaxController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Faculty\BuildingController;
use App\Http\Controllers\Faculty\EnergyRecordController;
use App\Http\Controllers\Faculty\FacultyUserController;
use App\Http\Controllers\Faculty\GeneralInfoController;
use App\Http\Controllers\Faculty\InvestmentRecordController;
use App\Http\Controllers\Faculty\ProcurementItemController;
use App\Http\Controllers\Faculty\ProductRecordController;
use App\Http\Controllers\Faculty\TravelRecordController;
use App\Http\Controllers\Faculty\WasteRecordController;
use App\Http\Controllers\Faculty\WaterRecordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('departments/{department}/locations', [FacultyAjaxController::class, 'locations'])->name('departments.locations');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('api')->name('api.ctx.')->group(function () {
        Route::get('buildings', [FacultyAjaxController::class, 'buildings'])->name('buildings');
    });

    Route::get('/faculty/general-info', [GeneralInfoController::class, 'edit'])->name('faculty.general-info.edit');
    Route::put('/faculty/general-info', [GeneralInfoController::class, 'update'])->name('faculty.general-info.update');

    Route::resource('faculty/buildings', BuildingController::class)
        ->names('faculty.buildings')
        ->except(['show']);

    Route::get('faculty/procurement', [ProcurementItemController::class, 'index'])->name('faculty.procurement.index');
    Route::get('faculty/procurement/create', [ProcurementItemController::class, 'create'])->name('faculty.procurement.create');
    Route::post('faculty/procurement', [ProcurementItemController::class, 'store'])->name('faculty.procurement.store');
    Route::post('faculty/procurement/import', [ProcurementItemController::class, 'import'])->name('faculty.procurement.import');
    Route::get('faculty/procurement/{procurementItem}/edit', [ProcurementItemController::class, 'edit'])->name('faculty.procurement.edit');
    Route::put('faculty/procurement/{procurementItem}', [ProcurementItemController::class, 'update'])->name('faculty.procurement.update');
    Route::delete('faculty/procurement/{procurementItem}', [ProcurementItemController::class, 'destroy'])->name('faculty.procurement.destroy');

    Route::get('faculty/energy', [EnergyRecordController::class, 'index'])->name('faculty.energy.index');
    Route::get('faculty/energy/create', [EnergyRecordController::class, 'create'])->name('faculty.energy.create');
    Route::post('faculty/energy', [EnergyRecordController::class, 'store'])->name('faculty.energy.store');
    Route::get('faculty/energy/{energyRecord}/edit', [EnergyRecordController::class, 'edit'])->name('faculty.energy.edit');
    Route::put('faculty/energy/{energyRecord}', [EnergyRecordController::class, 'update'])->name('faculty.energy.update');
    Route::delete('faculty/energy/{energyRecord}', [EnergyRecordController::class, 'destroy'])->name('faculty.energy.destroy');

    Route::get('faculty/water', [WaterRecordController::class, 'index'])->name('faculty.water.index');
    Route::get('faculty/water/create', [WaterRecordController::class, 'create'])->name('faculty.water.create');
    Route::post('faculty/water', [WaterRecordController::class, 'store'])->name('faculty.water.store');
    Route::get('faculty/water/{waterRecord}/edit', [WaterRecordController::class, 'edit'])->name('faculty.water.edit');
    Route::put('faculty/water/{waterRecord}', [WaterRecordController::class, 'update'])->name('faculty.water.update');
    Route::delete('faculty/water/{waterRecord}', [WaterRecordController::class, 'destroy'])->name('faculty.water.destroy');

    Route::get('faculty/waste', [WasteRecordController::class, 'index'])->name('faculty.waste.index');
    Route::get('faculty/waste/create', [WasteRecordController::class, 'create'])->name('faculty.waste.create');
    Route::post('faculty/waste', [WasteRecordController::class, 'store'])->name('faculty.waste.store');
    Route::get('faculty/waste/{wasteRecord}/edit', [WasteRecordController::class, 'edit'])->name('faculty.waste.edit');
    Route::put('faculty/waste/{wasteRecord}', [WasteRecordController::class, 'update'])->name('faculty.waste.update');
    Route::delete('faculty/waste/{wasteRecord}', [WasteRecordController::class, 'destroy'])->name('faculty.waste.destroy');

    Route::get('faculty/travel', [TravelRecordController::class, 'index'])->name('faculty.travel.index');
    Route::get('faculty/travel/create', [TravelRecordController::class, 'create'])->name('faculty.travel.create');
    Route::post('faculty/travel', [TravelRecordController::class, 'store'])->name('faculty.travel.store');
    Route::get('faculty/travel/{travelRecord}/edit', [TravelRecordController::class, 'edit'])->name('faculty.travel.edit');
    Route::put('faculty/travel/{travelRecord}', [TravelRecordController::class, 'update'])->name('faculty.travel.update');
    Route::delete('faculty/travel/{travelRecord}', [TravelRecordController::class, 'destroy'])->name('faculty.travel.destroy');

    Route::get('faculty/products', [ProductRecordController::class, 'index'])->name('faculty.products.index');
    Route::get('faculty/products/create', [ProductRecordController::class, 'create'])->name('faculty.products.create');
    Route::post('faculty/products', [ProductRecordController::class, 'store'])->name('faculty.products.store');
    Route::get('faculty/products/{productRecord}/edit', [ProductRecordController::class, 'edit'])->name('faculty.products.edit');
    Route::put('faculty/products/{productRecord}', [ProductRecordController::class, 'update'])->name('faculty.products.update');
    Route::delete('faculty/products/{productRecord}', [ProductRecordController::class, 'destroy'])->name('faculty.products.destroy');

    Route::get('faculty/investments', [InvestmentRecordController::class, 'index'])->name('faculty.investments.index');
    Route::get('faculty/investments/create', [InvestmentRecordController::class, 'create'])->name('faculty.investments.create');
    Route::post('faculty/investments', [InvestmentRecordController::class, 'store'])->name('faculty.investments.store');
    Route::get('faculty/investments/{investmentRecord}/edit', [InvestmentRecordController::class, 'edit'])->name('faculty.investments.edit');
    Route::put('faculty/investments/{investmentRecord}', [InvestmentRecordController::class, 'update'])->name('faculty.investments.update');
    Route::delete('faculty/investments/{investmentRecord}', [InvestmentRecordController::class, 'destroy'])->name('faculty.investments.destroy');
});

Route::middleware(['auth', 'role:mu_super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->except(['show', 'destroy']);
    Route::resource('departments', AdminFacultyController::class)->except(['create', 'edit', 'show']);

    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings/smart-options', [SettingsController::class, 'storeSmartOption'])->name('settings.smart-options.store');
    Route::put('settings/smart-options/{smartOption}', [SettingsController::class, 'updateSmartOption'])->name('settings.smart-options.update');
    Route::delete('settings/smart-options/{smartOption}', [SettingsController::class, 'destroySmartOption'])->name('settings.smart-options.destroy');
    Route::post('settings/waste-categories', [SettingsController::class, 'storeWasteCategory'])->name('settings.waste.store');
    Route::put('settings/waste-categories/{wasteCategory}', [SettingsController::class, 'updateWasteCategory'])->name('settings.waste.update');
    Route::delete('settings/waste-categories/{wasteCategory}', [SettingsController::class, 'destroyWasteCategory'])->name('settings.waste.destroy');
    Route::post('settings/procurement-categories', [SettingsController::class, 'storeProcurementCategory'])->name('settings.procurement.store');
    Route::put('settings/procurement-categories/{procurementCategory}', [SettingsController::class, 'updateProcurementCategory'])->name('settings.procurement.update');
    Route::delete('settings/procurement-categories/{procurementCategory}', [SettingsController::class, 'destroyProcurementCategory'])->name('settings.procurement.destroy');
    Route::post('settings/fiscal-years/{fiscalYear}/toggle', [SettingsController::class, 'toggleFiscalYear'])->name('settings.fiscal.toggle');
    Route::post('settings/ghg-factors', [SettingsController::class, 'storeGhgFactor'])->name('settings.ghg.store');
    Route::put('settings/ghg-factors/{ghgFactor}', [SettingsController::class, 'updateGhgFactor'])->name('settings.ghg.update');
    Route::delete('settings/ghg-factors/{ghgFactor}', [SettingsController::class, 'destroyGhgFactor'])->name('settings.ghg.destroy');
});

Route::middleware(['auth', 'role:faculty_staff'])->group(function () {
    Route::get('faculty/users', [FacultyUserController::class, 'index'])->name('faculty.team.users.index');
    Route::get('faculty/users/create', [FacultyUserController::class, 'create'])->name('faculty.team.users.create');
    Route::post('faculty/users', [FacultyUserController::class, 'store'])->name('faculty.team.users.store');
    Route::get('faculty/users/{user}/edit', [FacultyUserController::class, 'edit'])->name('faculty.team.users.edit');
    Route::put('faculty/users/{user}', [FacultyUserController::class, 'update'])->name('faculty.team.users.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
