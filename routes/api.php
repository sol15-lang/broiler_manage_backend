<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BroilerController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\InventoriesController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\FarmsController;
use App\Http\Controllers\FarmUsersController;
use App\Http\Controllers\LocalsaleController;


use Illuminate\Support\Facades\Route;
//Public Routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('getAllRoles', [RolesController::class, 'index']);
//Protected Routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::post('createRole', [RolesController::class, 'store']);
    Route::get('getRole/{id}', [RolesController::class, 'show']);
    Route::put('updateRole/{id}', [RolesController::class, 'update']);
    Route::delete('deleteRole/{id}', [RolesController::class, 'destroy']);

    Route::get('getAllUsers', [UserController::class, 'index']);
    Route::post('createUser', [UserController::class, 'store']);
    Route::get('getUser/{id}', [UserController::class, 'show']);
    Route::put('updateUser/{id}', [UserController::class, 'update']);
    Route::delete('deleteUser/{id}', [UserController::class, 'destroy']);

    Route::get('getAllBroilers', [BroilerController::class, 'index']);
    Route::post('createBroiler', [BroilerController::class, 'store']);
    Route::get('getBroiler/{id}', [BroilerController::class, 'show']);
    Route::put('updateBroiler/{id}', [BroilerController::class, 'update']);
    Route::delete('deleteBroiler/{id}', [BroilerController::class, 'destroy']);

    Route::get('getAllSales', [SalesController::class, 'index']);
    Route::post('createSale', [SalesController::class, 'store']);
    Route::get('getSale/{id}', [SalesController::class, 'show']);
    Route::put('updateSale/{id}', [SalesController::class, 'update']);
    Route::delete('deleteSale/{id}', [SalesController::class, 'destroy']);

    Route::get('getAllLocations', [LocationController::class, 'index']);
    Route::post('createLcation', [LocationController::class, 'store']);
    Route::get('getLocation/{id}', [LocationController::class, 'show']);
    Route::put('updateLocation/{id}', [LocationController::class, 'update']);
    Route::delete('deleteLocation/{id}', [LocationController::class, 'destroy']);

    Route::get('getAllCategories', [CategoriesController::class, 'index']);
    Route::post('createCategory', [CategoriesController::class, 'store']);
    Route::get('getCategory/{id}', [CategoriesController::class, 'show']);
    Route::put('updateCateory/{id}', [CategoriesController::class, 'update']);
    Route::delete('deleteCategory/{id}', [CategoriesController::class, 'destroy']);

    Route::get('getAllExpenses', [ExpensesController::class, 'index']);
    Route::post('createExpense', [ExpensesController::class, 'store']);
    Route::get('getExpense/{id}', [ExpensesController::class, 'show']);
    Route::put('updateExpense/{id}', [ExpensesController::class, 'update']);
    Route::delete('deleteExpense/{id}', [ExpensesController::class, 'destroy']);

    Route::get('getAllItems', [InventoriesController::class, 'index']);
    Route::post('createItem', [InventoriesController::class, 'store']);
    Route::get('getItem/{id}', [InventoriesController::class, 'show']);
    Route::put('updateItem/{id}', [InventoriesController::class, 'update']);
    Route::delete('deleteItem/{id}', [InventoriesController::class, 'destroy']);

    Route::get('getAllReports', [DailyReportController::class, 'index']);
    Route::post('createReport', [DailyReportController::class, 'store']);
    Route::get('getReport/{id}', [DailyReportController::class, 'show']);
    Route::put('updateReport/{id}', [DailyReportController::class, 'update']);
    Route::delete('deleteReport/{id}', [DailyReportController::class, 'destroy']);

    Route::get('getAllFarms', [FarmsController::class, 'index']);
    Route::post('createFarm', [FarmsController::class, 'store']);
    Route::get('getFarm/{id}', [FarmsController::class, 'show']);
    Route::put('updateFarm/{id}', [FarmsController::class, 'update']);
    Route::delete('deleteFarm/{id}', [FarmsController::class, 'destroy']);

    Route::get('getAllFarmUsers', [FarmUsersController::class, 'index']);
    Route::post('assignUserToFarm', [FarmUsersController::class, 'store']);
    Route::get('getFarmUser/{id}', [FarmUsersController::class, 'show']);
    Route::put('updateFarmUser/{id}', [FarmUsersController::class, 'update']);
    Route::delete('deleteUserFromFarm/{id}', [FarmUsersController::class, 'destroy']);

    Route::get('getAllLocalsales', [LocalsaleController::class, 'index']);
    Route::get('getLocalsale/{id}', [LocalsaleController::class, 'show']);
    Route::post('createLocalsale', [LocalsaleController::class, 'store']);
    Route::put('updateLocalsale/{id}', [LocalsaleController::class, 'update']);
    Route::delete('deleteLocalsale/{id}', [LocalsaleController::class, 'destroy']);

    //Get total sales
    Route::post('getTotalSales', [SalesReportController::class, 'calculateTotals']);
    //Expenses Summary
    Route::post('expensesSummary', [ExpensesController::class, 'summaryPerBatch']);
    //Subtraction Calculations
    Route::post('subtractInventory', [DailyReportController::class, 'subtractInventory']);
});
