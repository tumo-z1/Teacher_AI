<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/test-gemini', function () {
    $apiKey = env('GEMINI_API_KEY');

    // Đã thêm "-latest" vào sau tên mô hình ở đoạn URL dưới đây
    $response = Http::withHeaders([
        'Content-Type' => 'application/json'
    ])->post("https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash-latest:generateContent?key={$apiKey}", [
        'contents' => [
            [
                'parts' => [
                    ['text' => 'Xin chào! Bạn có hoạt động tốt không?']
                ]
            ]
        ]
    ]);

    // Trả về kết quả dạng chữ bình thường để xem câu trả lời
    $result = $response->json();
    return $result['candidates'][0]['content']['parts'][0]['text'] ?? response()->json($result);
});

Route::controller(ClientController::class)->group(function () {
    Route::get('/Client_tearch', 'Client')->name('Client_teacher');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/Login', 'Login')->name('Login');
});
