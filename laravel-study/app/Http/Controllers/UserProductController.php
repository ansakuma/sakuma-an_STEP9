<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest; // 💡 追加：新規登録用バリデーション
use App\Http\Requests\UpdateProductRequest; // 💡 追加：編集用バリデーション
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // 💡 追加：画像削除用

class UserProductController extends Controller
{
    // 商品新規登録画面を表示する
    public function create($user_id)
    {
        $user = User::findOrFail($user_id);
        return view('mypage.products.create', compact('user'));
    }
    // 💾 商品を新規登録する
    public function store(StoreProductRequest $request, $user_id)
    {

        //$validatedData = $request->validate([
            //'product' => 'required|max:255',
            //'content' => 'required',
            //'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        //]);
        // ユーザー情報を取得する
        $user = User::findOrFail($user_id);

        // 💡【ここを書き換え！】あなたの書いた TODO の部分に処理を入れました

        // バリデーション済みのデータを取得
        $validated = $request->validated();

        $image_path = null;
        if ($request->hasFile('img_path')) {
            // 送られてきた画像を保存し、その住所（パス）を $image_path に上書きします
            $image_path = $request->file('img_path')->store('products', 'public');
        }

        // フォームの情報をもとに、データベースへ商品を追加する
        Product::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'product_name' => $validated['product_name'], // 💡 安全なバリデーション済みの値を使用
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
            'img_path' => $image_path,
        ]);

        return redirect()->route('mypage.index', ['user_id' => $user_id])->with('success', '商品を登録しました！');
    }
 //ルーティングで与えたパラメーター{}でかこんだやつ、を関数で使用する
 //ルーター（web.php）のURLから引き継がれた、「誰のページか（$user_id）」と「どの商品か（$product_id）」という2つの数字を、変数として受け取っています。
//URLが /mypage/1/products/3 であれば、$user_id = 1、$product_id = 3 になります。
    public function detail($user_id, $product_id) 
    {
        //productsテーブル（Modelsのproduct）の中から、「出品者のID（user_id）が、URLで指定された $user_id と一致するもの」という条件でまず絞り込んでいます。
        $product = Product::where('user_id', $user_id)
            ->where('id', $product_id)//さらに矢印（->）でつなげて、「商品のID（id）が、URLで指定された $product_id と一致するもの」という条件を掛け算（AND条件）で追加しています。つまりこの時点で、「指定されたユーザーが持っている、指定された商品」という超ピンポイントな絞り込みになります。
            ->firstOrFail();

        return view('mypage.products.detail', compact('product'));//compact('product') を使うことで、データベースから取得した1件の商品データ（$product）を、ビュー側でも $product という同じ名前の変数として使えるように荷物持ちとして渡しています。
    }

    // 📝 5. 編集画面を表示する
    public function edit($user_id, $product_id)
    {
        // 編集したい商品をデータベースから1件取得
        $product = Product::findOrFail($product_id);
        
        // `products/edit.blade.php` という画面にデータを渡して開く。compactのあとの変数名は、上の＄変数名とイコール。
        return view('mypage.products.edit', compact('product'));
    }

    // 💾 6. 出品商品の変更をデータベースに保存（更新）する
    public function update(UpdateProductRequest $request, $user_id, $product_id)
    {
        // まず、編集したい商品をデータベースから1件探す
        $product = Product::findOrFail($product_id);

        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // もともと入っていた画像パスを初期値にしておく（画像が変更されない場合はこれを維持）
        $image_path = $product->img_path;

        // もし新しい画像ファイルが送られてきたら
        if ($request->hasFile('img_path')) {
            // 古い画像ファイルがあればサーバーから削除する処理（有効化しました）
            if ($product->img_path) {
                Storage::disk('public')->delete($product->img_path);
            }
            // 新しい画像を保存して、パスを上書きする
            $image_path = $request->file('img_path')->store('products', 'public');
        }

        // データベースの情報を新しい入力内容で上書き更新する
        $product->update([
            'product_name' => $validated['product_name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
            'img_path' => $image_path, // 💡 バグ修正箇所
        ]);

        // 更新が終わったら、詳細画面にリダイレクト
        return redirect()->route('mypage.products.detail', ['user_id' => $user_id, 'product_id' => $product_id])
            ->with('success', '出品商品詳細が更新されました！');
    }
    

    public function destroy($user_id, $product_id)
    {
        // 編集したい商品をデータベースから1件取得
        $product = Product::findOrFail($product_id);
        // 💡【ここを追加】削除する前に、商品の名前を別の変数に保存しておく
        $product_name = $product->product_name;
        // 取得した商品を削除
        $product->delete();
                                                                                    // ダブルクォーテーション (") で囲むことで、変数の中身が展開されます
        return redirect()->route('mypage.index',['user_id'=>$user_id])->with('success',"{$product_name}が削除されました");
    }

    
    
}
