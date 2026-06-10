<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function send(Request $request)
    {
        // 簡易的なバリデーション（入力チェック）
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // (将来的にここでメール送信などを実装)
        // 設計書の条件「商品一覧画面に遷移すること」を実装
        return redirect()->route('products.index')->with('success', 'お問い合わせを送信しました！');
    }
}