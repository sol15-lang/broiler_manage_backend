<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BroilerController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\EquipmentInventoryController;
use App\Http\Controllers\FeedInventoryController;
use App\Http\Controllers\MedicineInventoryController;
use App\Http\Controllers\EquipmentTypesController;
use App\Http\Controllers\FeedTypesController;
use App\Http\Controllers\MedicineTypesController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SalesReportController;
use Illuminate\Support\Facades\Route;
//Public Routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

//Protected Routes
Route::middleware("auth:sanctum")->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('getAllRoles', [RolesController::class, 'index']);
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

    Route::get('getAllReports', [DailyReportController::class, 'index']);
    Route::post('createReport', [DailyReportController::class, 'store']);
    Route::get('getReport/{id}', [DailyReportController::class, 'show']);
    Route::put('updateReport/{id}', [DailyReportController::class, 'update']);
    Route::delete('deleteReport/{id}', [DailyReportController::class, 'destroy']);

    Route::get('getAllEquipment', [EquipmentInventoryController::class, 'index']);
    Route::post('createEquipment', [EquipmentInventoryController::class, 'store']);
    Route::get('getEquipment/{id}', [EquipmentInventoryController::class, 'show']);
    Route::put('updateEquipment/{id}', [EquipmentInventoryController::class, 'update']);
    Route::delete('deleteEquipment/{id}', [EquipmentInventoryController::class, 'destroy']);

    Route::get('getAllFeeds', [FeedInventoryController::class, 'index']);
    Route::post('createFeed', [FeedInventoryController::class, 'store']);
    Route::get('getFeed/{id}', [FeedInventoryController::class, 'show']);
    Route::put('updateFeed/{id}', [FeedInventoryController::class, 'update']);
    Route::delete('deleteFeed/{id}', [FeedInventoryController::class, 'destroy']);

    Route::get('getAllEquipment', [MedicineInventoryController::class, 'index']);
    Route::post('createEquipment', [MedicineInventoryController::class, 'store']);
    Route::get('getEquipment/{id}', [MedicineInventoryController::class, 'show']);
    Route::put('updateEquipment/{id}', [MedicineInventoryController::class, 'update']);
    Route::delete('deleteEquipment/{id}', [MedicineInventoryController::class, 'destroy']);

    Route::get('getAllEquipmentTypes', [EquipmentTypesController::class, 'index']);
    Route::post('createEquipmentType', [EquipmentTypesController::class, 'store']);
    Route::get('getEquipmentType/{id}', [EquipmentTypesController::class, 'show']);
    Route::put('updateEquipmentType/{id}', [EquipmentTypesController::class, 'update']);
    Route::delete('deleteEquipmentType/{id}', [EquipmentTypesController::class, 'destroy']);

    Route::get('getAllFeedType', [FeedTypesController::class, 'index']);
    Route::post('createFeedType', [FeedTypesController::class, 'store']);
    Route::get('getFeedTypes/{id}', [FeedTypesController::class, 'show']);
    Route::put('updateFeedType/{id}', [FeedTypesController::class, 'update']);
    Route::delete('deleteFeedType/{id}', [FeedTypesController::class, 'destroy']);

    Route::get('getAllMedicineTypes', [MedicineTypesController::class, 'index']);
    Route::post('createMedicineType', [MedicineTypesController::class, 'store']);
    Route::get('getMedicineType/{id}', [MedicineTypesController::class, 'show']);
    Route::put('updateMedicineType/{id}', [MedicineTypesController::class, 'update']);
    Route::delete('deleteMedicineType/{id}', [MedicineTypesController::class, 'destroy']);

    Route::get('getAllSales', [SalesController::class, 'index']);
    Route::post('createSale', [SalesController::class, 'store']);
    Route::get('getSale/{id}', [SalesController::class, 'show']);
    Route::put('updateSale/{id}', [SalesController::class, 'update']);
    Route::delete('deleteSale/{id}', [SalesController::class, 'destroy']);

    //Get total sales
    Route::post('getTotalSales', [SalesReportController::class, 'calculateTotals']);
});
