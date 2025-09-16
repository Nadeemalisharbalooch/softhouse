<?php

use App\Http\Controllers\Admin\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;



route::get('projects',function () {
    return Inertia::render('admin/projects/index');
});

Route::resource('projects', ProjectController::class);
