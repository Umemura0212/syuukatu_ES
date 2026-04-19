<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InterviewQuestionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/companies');

Route::post('/companies/ai-draft', [CompanyController::class, 'aiDraft'])->name('companies.ai-draft');
Route::resource('companies', CompanyController::class);
Route::resource('questions', InterviewQuestionController::class)->only(['index', 'store', 'update', 'destroy']);
