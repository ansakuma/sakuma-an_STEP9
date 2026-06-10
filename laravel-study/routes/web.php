<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\UserProductController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ContactController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 商品登録画面を表示するルート
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// 商品を実際にデータベースに保存するルート
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// 商品詳細画面
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// 📝 商品編集画面を表示するルート
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

// 💾 商品の変更をデータベースに保存（更新）するルート
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// 🏠 マイページを表示するルート
Route::get('/mypage/{user_id}', [MypageController::class, 'index'])->name('mypage.index');

// アカウント編集画面
Route::get('/mypage/{user_id}/edit', [MypageController::class, 'edit'])->name('mypage.edit');

//　アカウント情報更新（PUTはボタンを押すことでもともとあるデータを更新したいとき）
Route::put('/mypage/{user_id}/update', [MypageController::class, 'update'])->name('mypage.update');




// 💡 商品の新規登録画面を表示するルート（GET）
Route::get('/mypage/{user_id}/products/create', [UserProductController::class, 'create'])->name('mypage.products.create');
// 商品新規登録（postはそのボタンを押すことでデータベースに新規登録されるとき）
Route::post('/mypage/{user_id}/products/store', [UserProductController::class, 'store'])->name('mypage.products.store');




//商品詳細画面を表示
Route::get('/mypage/{user_id}/products/{product_id}', [UserProductController::class, 'detail'])->name('mypage.products.detail');
//出品商品の編集画面
Route::get('/mypage/{user_id}/products/{product_id}/edit', [UserProductController::class, 'edit'])->name('mypage.products.edit');

Route::put('/mypage/{user_id}/products/{product_id}/update', [UserProductController::class, 'update'])->name('mypage.products.update');

//出品商品の削除機能
Route::delete('/mypage/{user_id}/products/{product_id}/destroy', [UserProductController::class, 'destroy'])->name('mypage.products.destroy');




Route::get('/index', [ProductController::class, 'index'])->name('products.index');
// 商品ごとの購入画面を表示するルート
Route::get('/products/{id}/purchase', [ProductController::class, 'purchase'])->name('products.purchase');
// 購入処理を実行するルート
Route::post('/products/{id}/buy', [ProductController::class, 'buy'])->name('products.buy');

Route::post('/products/{id}/like', [productController::class, 'toggleLike'])->name('products.like');

//Auth::routes();

// ファイルの一番下などに追加します
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
// 💡 この行を追加！
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

require __DIR__.'/auth.php';//Laravel Breezeが自動生成してくれた routes/auth.php（ログイン、新規登録、ログアウトなどの処理が全部詰まったファイル）がドッキングされます。