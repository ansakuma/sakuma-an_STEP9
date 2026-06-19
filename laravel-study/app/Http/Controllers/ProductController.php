<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Sale; // もしSalesテーブルのモデルがあれば（なければ直接DB操作も可能）
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // 🔍 1. 商品一覧 ＆ トリプル検索
    public function index(Request $request)
    {
        $search = $request->input('search');
        $min_price = $request->input('min_price');
        $max_price = $request->input('max_price');

        // 💡 Modelの scopeSearchProducts を呼び出す！
        $products = Product::searchProducts($search, $min_price, $max_price)->get();

        // 💡 【追加】もしJavaScriptからの非同期（Ajax）通信だったら、データだけをJSONで返す！
        if ($request->ajax()) {
            return response()->json([
                'products' => $products
            ]);
        }

        return view('products.index', compact('products'));
    }
    

    // 📄 2. 商品詳細画面
    // 📄 2. 商品詳細画面
    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // 💡 すでにModelにある likedBy メソッドを呼び出すだけ！
        // ログイン中のユーザー情報をそのまま渡します（未ログインなら null）
        $is_liked = $product->likedBy(Auth::user());

        return view('products.show', compact('product', 'is_liked'));
    }

    public function purchase($id)
    {
        // 指定されたIDの商品を取得
        $product = Product::findOrFail($id);

        // 'products.purchase' という名前のBladeファイルにデータを渡して表示
        return view('products.purchase', compact('product'));
    }
    

    public function buy(Request $request, $id)
    {
        // 1. 入力された数量のバリデーション（チェック）
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // 2. 対象の商品のデータを取得
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity');

        // 在庫が足りているか最終チェック
        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', '在庫が足りません。');
        }

        // 💡 3. データベースの面倒な処理は、Modelの purchase メソッドに丸投げ！
        $product->purchase($quantity);

        // 4. 仕様書通り「商品一覧画面（index）」にリダイレクト（遷移）する
        return redirect()->route('products.index')->with('success', '購入が完了しました！');
    }

    public function toggleLike($id)
    {
        // 対象の商品を取得
        $product = Product::findOrFail($id);
        
        // 💡 Modelに作った toggleLikeBy メソッドにログインユーザーIDを渡して丸投げ！
        $liked = $product->toggleLikeBy(Auth::id());

        // 画面（JavaScript）へ結果を返す
        return response()->json([
            'liked' => $liked,
        ]);
    }


    // 📦 Postman確認用のAPIパターン購入処理
    public function apiBuy(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity');

        if ($product->stock < $quantity) {
            return response()->json(['error' => '在庫が足りません。'], 400);
        }

        $product->purchase($quantity);

        return response()->json([
            'success' => true,
            'message' => '購入が完了しました！',
            'product_name' => $product->product_name,
            'remaining_stock' => $product->stock
        ], 200);
    }
} // 💡クラスの閉じカッコ。