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
        // 画面の入力欄から「商品名」「最低価格」「最高価格」をそれぞれ受け取る
        $search = $request->input('search');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        // データベースへの注文書（クエリ）を準備
        $query = Product::query();

        // 💡 【追加ルール】ログイン中なら、自分以外の出品商品に絞り込む（ゲストなら全表示）
        if (Auth::check()) {
            $query->where('user_id', '!=', Auth::id());
        }

        // 【条件①】もし商品名が入力されていたら（部分一致検索）
        if (!empty($search)) {
            $query->where('product_name', 'LIKE', '%' . $search . '%');
        }

        // 【条件②】もし最低価格が入力されていたら（それ以上の価格）
        if (!empty($minPrice)) {
            $query->where('price', '>=', $minPrice);
        }

        // 【条件③】もし最高価格が入力されていたら（それ以下の価格）
        if (!empty($maxPrice)) {
            $query->where('price', '<=', $maxPrice);
        }

        // 確定した条件でデータを取得
        $products = $query->get();

        // 画面にデータを渡す
        return view('products.index', compact('products'));
    }

    // 📄 2. 商品詳細画面
    public function show($id)
    {
        $product = Product::findOrFail($id);
        // ログイン中のユーザーがこの商品をいいねしているかチェック
        
        $isLiked = DB::table('likes')
            ->where('product_id', $id)
            ->where('user_id', Auth::id())
            ->exists(); // 存在すれば true、なければ false
        

        // 💡 compactに 'isLiked' を追加して画面に渡す
        return view('products.show', compact('product', 'isLiked'));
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
        //dd(Auth::id());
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

        // 3. データベースの処理（トランザクション開始）2つで1つの処理
        DB::transaction(function () use ($product, $quantity) {
            
            // ① sales テーブルにデータを登録する（sales.quantityに登録）
            // ※モデルがない場合は DB::table('sales')->insert(...) でもOKです
            DB::table('sales')->insert([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'user_id'    =>Auth::id(),  //ログイン中のユーザーIDを入れます
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ② 入力された数量分、products.stock を減らすdecrementは引き算
            $product->decrement('stock', $quantity);
        });

        // 4. 仕様書通り「商品一覧画面（index）」にリダイレクト（遷移）する
        return redirect()->route('products.index')->with('success', '購入が完了しました！');
    }


        public function toggleLike($id)
    {
        $userId = Auth::id();// ログイン中、またはテスト用ダミーID(1)

        // likes テーブルの「product_id」を探す
        $alreadyLiked = DB::table('likes')
            ->where('product_id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$alreadyLiked) {
            // まだいいねしてなければ登録（product_id を保存）
            DB::table('likes')->insert([
                'product_id' => $id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $liked = true;
        } else {
            // すでにいいねしてれば削除
            DB::table('likes')
                ->where('product_id', $id)
                ->where('user_id', $userId)
                ->delete();
            $liked = false;
        }

        return response()->json([
            'liked' => $liked,
        ]);
    }

} // 💡クラスの閉じカッコ。すべてのメソッドはこの内側に収める必要があります！