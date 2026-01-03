<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\RoleController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Current user
    Route::get('/me', fn () => auth()->user());

    /*
    |--------------------------------------------------------------------------
    | Employee (permission-based)
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:employee.view')
        ->get('/employees', [EmployeeController::class, 'index']);

    Route::middleware('permission:employee.create')
        ->post('/employees', [EmployeeController::class, 'store']);

    Route::middleware('permission:employee.update')
        ->put('/employees/{id}', [EmployeeController::class, 'update']);

    Route::middleware('permission:employee.delete')
        ->delete('/employees/{id}', [EmployeeController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    */
    Route::apiResource('departments', DepartmentController::class);

    Route::get('/departments-tree', [DepartmentController::class, 'tree']);

    /*
    |--------------------------------------------------------------------------
    | Positions
    |--------------------------------------------------------------------------
    */
    Route::apiResource('positions', PositionController::class);

    /*
    |--------------------------------------------------------------------------
    | Role Management (ADMIN ONLY)
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:role.manage')->group(function () {
        Route::apiResource('roles', RoleController::class);
    });
});
