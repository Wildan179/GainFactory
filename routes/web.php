<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SetController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutExerciseController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\BodyMetricController;
use App\Http\Controllers\ProgressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoachController;


Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/progress', ProgressController::class)->name('progress');
    Route::post('/body-metrics', [BodyMetricController::class, 'store'])->name('body-metrics.store');
    Route::delete('/body-metrics/{bodyMetric}', [BodyMetricController::class, 'destroy'])->name('body-metrics.destroy');
    Route::view('/coach', 'placeholder', ['title' => 'AI Coach'])->name('coach');
    Route::view('/_components', 'components-demo')->name('components.demo');
    Route::post('/workouts/{workout}/template', [TemplateController::class, 'store'])->name('templates.store');
    Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');

    Route::get('/schedule', [WorkoutController::class, 'index'])->name('schedule');
    Route::get('/log', [WorkoutController::class, 'current'])->name('log');
    Route::post('/workouts', [WorkoutController::class, 'store'])->name('workouts.store');
    Route::get('/workouts/{workout}', [WorkoutController::class, 'show'])->name('workouts.show');
    Route::put('/workouts/{workout}', [WorkoutController::class, 'update'])->name('workouts.update');
    Route::post('/workouts/{workout}/finish', [WorkoutController::class, 'finish'])->name('workouts.finish');
    Route::delete('/workouts/{workout}', [WorkoutController::class, 'destroy'])->name('workouts.destroy');

    Route::post('/workouts/{workout}/exercises', [WorkoutExerciseController::class, 'store'])->name('workouts.exercises.store');
    Route::delete('/workout-exercises/{workoutExercise}', [WorkoutExerciseController::class, 'destroy'])->name('workout-exercises.destroy');

    Route::post('/sets', [SetController::class, 'store'])->name('sets.store');
    Route::put('/sets/{set}', [SetController::class, 'update'])->name('sets.update');
    Route::delete('/sets/{set}', [SetController::class, 'destroy'])->name('sets.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/theme', ThemeController::class)->name('profile.theme');

    Route::get('/coach', [CoachController::class, 'index'])->name('coach');
    Route::post('/coach/message', [CoachController::class, 'message'])->middleware('throttle:coach')->name('coach.message');

});

require __DIR__.'/auth.php';