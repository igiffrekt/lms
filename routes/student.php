<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\student\BlogCommentController;
use App\Http\Controllers\student\BlogController;
use App\Http\Controllers\student\CartController;
use App\Http\Controllers\student\InvoiceController;
use App\Http\Controllers\student\LiveClassController;
use App\Http\Controllers\student\MessageController;
use App\Http\Controllers\student\MyCoursesController;
use App\Http\Controllers\student\MyProfileController;
use App\Http\Controllers\student\OfflinePaymentController;
use App\Http\Controllers\student\PurchaseController;
use App\Http\Controllers\student\QuizController;
use App\Http\Controllers\student\ReviewController;
use App\Http\Controllers\student\WishListController;
use App\Http\Controllers\student\DashboardController;
use App\Http\Controllers\student\InPersonTrainingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // dashboard routes
    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('student.dashboard');
        Route::get('my-license/{id}', 'licenseDetail')->name('student.license.detail');
    });

    // my profile routes
    Route::controller(MyProfileController::class)->group(function () {
        Route::get('my-profile', 'index')->name('my.profile');
        Route::post('my-profile/update/{user_id}', 'update')->name('update.profile');
        Route::post('update-profile-picture', 'update_profile_picture')->name('update.profile.picture');
        Route::post('change-password', 'changePassword')->name('password.change');
    });

    // my wishlist routes
    Route::controller(WishListController::class)->group(function () {
        Route::get('wishlist', 'index')->name('wishlist');
        Route::get('toggleWishItem/{course_id?}', 'toggleWishItem')->name('toggleWishItem');
    });

    // my course routes
    Route::controller(MyCoursesController::class)->group(function () {
        Route::get('my-courses', 'index')->name('my.courses');
        Route::get('my-courses/mandatory', 'mandatory')->name('my.courses.mandatory');
    });

    // quiz routes
    Route::controller(QuizController::class)->group(function () {
        Route::post('quiz/submit/{id}', 'quiz_submit')->name('quiz.submit');
        Route::get('load/quiz/result/', 'load_result')->name('load.quiz.result');
        Route::get('load/quiz/questions/', 'load_questions')->name('load.quiz.questions');
    });

    // purchase routes
    Route::controller(PurchaseController::class)->group(function () {
        Route::get('purchase/course/{course_id}', 'purchase_course')->name('purchase.course');
        Route::post('payout', 'payout')->name('payout');
        Route::get('purchase-history', 'purchase_history')->name('purchase.history');
        Route::get('invoice/{id}', 'invoice')->name('invoice');
    });

    // cart routes
    Route::controller(CartController::class)->group(function () {
        Route::any('cart', 'index')->name('cart');
        Route::get('cart/store/{id}', 'store')->name('cart.store');
        Route::get('cart/delete/{id}', 'delete')->name('cart.delete');
    });

    // review routes
    Route::controller(ReviewController::class)->group(function () {
        Route::post('review/store', 'store')->name('review.store');
        Route::get('review/edit/', 'edit')->name('review.edit');
        Route::get('review/delete/{id}', 'delete')->name('review.delete');
        Route::post('review/update/{id}', 'update')->name('review.update');
        Route::get('review/like/{id}', 'like')->name('review.like');
        Route::get('review/dislike/{id}', 'dislike')->name('review.dislike');
    });

    // blog
    Route::controller(BlogController::class)->middleware('blog.visibility')->group(function () {
        Route::get('/blog-like', 'blog_like')->name('blog.like');
    });

    // blog comment
    Route::controller(BlogCommentController::class)->middleware('blog.visibility')->group(function () {
        Route::post('/blog/comment/store', 'store')->name('blog.comment.store');
        Route::get('/blog/comment/delete/{id}', 'delete')->name('blog.comment.delete');
        Route::post('/blog/comment/update/{id}', 'update')->name('blog.comment.update');
    });

    // message
    Route::controller(MessageController::class)->group(function () {
        Route::get('/message', 'index')->name('student.message');
        Route::post('/message/store', 'store')->name('message.store');
        Route::get('/message/fetch', 'fetch_message')->name('message.fetch');
        Route::post('/message/search/student', 'search_student')->name('search.student');
        Route::get('/message/inbox/{user_id}', 'inbox')->name('message.inbox');
    });

    // live class
    Route::controller(LiveClassController::class)->group(function () {
        Route::get('live-class/join/{id}', 'live_class_join')->name('live.class.join');
    });

    // in-person training
    Route::controller(InPersonTrainingController::class)->group(function () {
        Route::get('in-person-trainings', 'index')->name('in.person.trainings');
        Route::post('in-person-training/{id}/register', 'register')->name('in.person.training.register');
        Route::post('in-person-training/{id}/cancel', 'cancel')->name('in.person.training.cancel');
        Route::get('my-training-registrations', 'myRegistrations')->name('my.training.registrations');
    });

});

//Certificate download (PNG - existing)
Route::get('certificate/{identifier}', [HomeController::class, 'download_certificate'])->name('certificate');

// Certificate PDF download (requires authentication)
Route::get('certificate/download/{identifier}', [CertificateController::class, 'downloadPdf'])
    ->name('certificate.download.pdf')
    ->middleware('auth');

// offline payment
Route::post('payment/offline/store', [OfflinePaymentController::class, 'store'])->name('payment.offline.store');
