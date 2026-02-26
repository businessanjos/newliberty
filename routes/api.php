<?php

use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\PipedriveController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/integration/move-kanban', [IntegrationController::class, 'moveKanbanIntegration'])
    ->middleware('verify.header.integration.jwt')
    ->name('integration.moveKanbanSaleIntegration');

Route::get('/pipedrive/deals', [PipedriveController::class, 'index']);
Route::post('/pipedrive/deals', [PipedriveController::class, 'store']);

Route::get('/pipedrive/get-persons', [PipedriveController::class, 'getPersons']);
Route::post('/pipedrive/leads', [PipedriveController::class, 'createLead']);

Route::post('/pipedrive/webhooks/create', [PipedriveController::class, 'createWebhook']);
Route::post('/pipedrive/webhook', [PipedriveController::class, 'webhook'])->name('pipedrive.webhook');


