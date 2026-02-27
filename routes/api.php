<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingConversationController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\SubscriptionController;
use App\Notifications\WelcomeUserToDrNow;
use App\Http\Controllers\WhatsAppWebhookController;


Route::post('/telegram/webhook', [TelegramController::class, 'webhook']);
Route::any('/whatsapp/webhook', WhatsAppWebhookController::class);



// Route::any('/whatsapp/webhook', function (Request $request) {
//    if ($request->isMethod('get')) {
//         // Your GET method code here
//         // Add your specific GET logic
//         Log::info(json_encode($request->all()["hub_challenge"], JSON_PRETTY_PRINT));
//         return response($request->all()["hub_challenge"], 200);
//     } else {
//         $timestamp = now()->format('Y-m-d H:i:s');

//         Log::info("\n\nWebhook received {$timestamp}\n");
//         Log::info(json_encode($request->all(), JSON_PRETTY_PRINT));
//         Log::info(json_encode($request->all()["entry"][0]["changes"][0]["value"], JSON_PRETTY_PRINT));

//         return response('', 200);
//     }
// });

Route::get('verify/safe-haven/{referenceCode}', function() {
    // $member = auth("member")->user();
    // $member->notify(new SubscriptionActivated(
    //     "",
    //     \Carbon\Carbon::now(),
    //     "",
    //     ""
    //     )
    // );
})->middleware(['auth:member']);

use Illuminate\Support\Facades\Mail;

Route::get('/test-mail', function () {
    $user = \App\Models\Member::where("id", 12)->first(); // or a valid user with email
    $user->notify(new WelcomeUserToDrNow("Aaamba"));
    return $user;
});




Route::prefix('v1')->group(function () {
    Route::get('verify/safe-haven/{referenceCode}', [MemberController::class, 'verifyTransaction']);
    Route::prefix('member')->group(function () {
        Route::get('verify-token/{token}', [MemberController::class, 'verifyToken']);
        Route::post('create', [MemberController::class, 'store']);
        Route::post('login', [MemberController::class, 'login']);
        Route::post('forgot-password', [MemberController::class, 'forgotPassword']);
        Route::post('change-password', [MemberController::class, 'changePassword'])->middleware(['auth:member']);
        Route::post('/subscribe', action: [SubscriptionController::class, 'create']);
        Route::post('/waka', action: [SubscriptionController::class, 'createFromWaka'])->middleware(['auth:member']);
        Route::post('/waka-confirm', action: [SubscriptionController::class, 'createWakaOtp'])->middleware(['auth:member']);
        Route::post('/subscribe-coupon', action: [SubscriptionController::class, 'subscribeWithCoupon'])->middleware(['auth:member']);
        Route::get('/subscribe/{reference}', action: [SubscriptionController::class, 'verifyTransaction']);
        Route::prefix('booking')->group(function () {
            Route::post('create', [BookingController::class, 'store'])->middleware(['auth:member']);
            Route::get('list', [BookingController::class, 'index'])->middleware(['auth:member']);
            Route::post('chat', [BookingConversationController::class, 'store'])->middleware(['auth:member']);
            Route::get('generate-doctor-report', [BookingController::class, 'download']);
            Route::get('/{bookingid}', [BookingController::class, 'show'])->middleware(['auth:member']);
        });
    });



    Route::prefix('chat')->group(function () {
        Route::post('create', [ChatController::class, 'create'])->middleware(['auth:member']);
        Route::post('send', [ChatController::class, 'store'])->middleware(['auth:member']);
    });
});


