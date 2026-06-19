<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountRequest; 
use App\Models\Product;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Http\Request; 

class MypageController extends Controller
{
    // マイページを表示する
    public function index($user_id)
    {
        // ユーザーデータをとってくる
        $user = User::findOrFail($user_id);

        // 出品した商品を取得する
        $my_products = Product::where('user_id', '=', $user_id)
            ->orderBy('id', 'asc')//追加
            ->get();

        //　購入した商品を取得する
        $sales = Sale::with('product')
            ->where('user_id', $user_id)
            ->orderBy('id', 'asc')//追加
            ->get();
        
        // `products/mypage.blade.php` を表示する
        return view('mypage.index', compact('my_products', 'user', 'sales'));
    }
    
    public function edit($user_id)
    {
        $user = User::findOrFail($user_id);

        return view('mypage.edit', compact('user'));
    }

    public function update(UpdateAccountRequest $request, $user_id)
    {
        $user = User::findOrFail($user_id);
        // バリデーション済みの安全なデータを取得
        $validated = $request->validated();
    
        // データベースを更新
        $user->update([
            'name'       => $validated['name'],
            'name_kanji' => $validated['name_kanji'],
            'name_kana'  => $validated['name_kana'],
            'email'      => $validated['email'],
        ]);


        return redirect()->route('mypage.index', ['user_id' => $user->id])->with('success','アカウント情報が更新されました！');
    }
}
