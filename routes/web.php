<?php

use App\Http\Controllers\ClassroomPeopleController;
use App\Http\Controllers\ClassroomsController;
use App\Http\Controllers\ClassworkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\JoinClassroomController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\SubscriptionsController;
use App\Http\Controllers\TopicsController;
use App\Http\Middleware\language;
use App\Models\Submission;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('classrooms.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/plans', [PlansController::class, 'index'])
    ->name('plans.index');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::middleware(['auth', language::class])->group(function () {

    Route::post('subscription/{plan_id}', [SubscriptionsController::class, 'store'])
        ->name('subscriptions.store');


    Route::get('payments/success', [PaymentsController::class, 'success'])
        ->name('payments.success');
    Route::get('payments/cancel', [PaymentsController::class, 'cancel'])
        ->name('payments.cancel');

    Route::post('payments', [PaymentsController::class, 'store'])
        ->name('payments.store');

    Route::get('subscription/{subscription}/pay', [PaymentsController::class, 'create'])
        ->name('checkout');

    Route::prefix('classrooms/trashed')
        ->as('classrooms.')
        ->controller(ClassroomsController::class)
        ->group(function () {
            Route::get('/', 'trashed')->name('trashed');
            Route::put('/{classroom}', 'restore')->name('restore');
            Route::delete('/{classroom}', 'forceDelete')->name('force-delete');
        });

    Route::get('classrooms', [ClassroomsController::class, 'index'])
        ->name('classrooms.index');

    Route::get('classrooms/create', [ClassroomsController::class, 'create'])
        ->name('classrooms.create');

    Route::post('classrooms', [ClassroomsController::class, 'store'])
        ->name('classrooms.store');

    Route::get('classrooms/{classroom}', [ClassroomsController::class, 'show'])
        ->name('classrooms.show');

    Route::get('classrooms/{classroom}/edit', [ClassroomsController::class, 'edit'])
        ->name('classrooms.edit');

    Route::put('classrooms/{classroom}', [ClassroomsController::class, 'update'])
        ->name('classrooms.update');

    Route::delete('classrooms/{classroom}', [ClassroomsController::class, 'destroy'])
        ->name('classrooms.destroy');

    Route::get('classrooms/{classroom}/join', [JoinClassroomController::class, 'create'])
        ->middleware('signed')
        ->name('classrooms.join');

    Route::post('classrooms/{classroom}/join', [JoinClassroomController::class, 'store']);
    Route::get('classrooms/{classroom}/people', [ClassroomPeopleController::class, 'index'])
        ->name('classrooms.people');
    Route::delete('classrooms/{classroom}/people', [ClassroomPeopleController::class, 'destroy'])
        ->name('classrooms.people.destroy');

    //Route::resource('topics',TopicsController::class);
    Route::resources([
        'topics' => TopicsController::class,
        'classrooms.classworks' => ClassworkController::class,
    ]);
    Route::post('comments', [CommentController::class, 'store'])
        ->name('comments.store');
    Route::post('classworks/{classwork}/submissions', [SubmissionController::class, 'store'])
        ->name('submissions.store');
    Route::get('submissions/{submission}/file', [SubmissionController::class, 'file'])
        ->name('submissions.file');

    //Route::fallback([ClassroomsController::class, 'index']);
});
