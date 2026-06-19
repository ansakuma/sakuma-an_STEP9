<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


// 🔑 認証用ルート（Authフォルダ内のコントローラーの store メソッドなどを指定）
Route::post('/login', function(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password'=>'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if(! $user || ! Hash::check($request->password, $user->password)){
        return response()->json(['massage'=>'ログイン情報が正しくありません'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token'=> $token,
        'user' => $user

    ]);
});



// 🔒 認証が必要なルート（auth:sanctumミドルウェアで保護）
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products/{id}/buy', [ProductController::class, 'apiBuy']);
});