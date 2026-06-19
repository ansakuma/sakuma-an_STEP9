

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


    // ⭕ 修正後：引数を productId から button に変更
window.toggleLike = function(button) {    // ボタンの data-id="○○" から商品IDを取得する。window.toggleLike にしてあげることで、HTML側からいつでも呼び出せるように
    const productId = button.dataset.id; 
    const likeIcon = document.getElementById('like-icon');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/products/${productId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        likeIcon.textContent = data.liked ? '♥' : '♡';
    })
    .catch(error => console.error('Error:', error));
}


// 💡 購入画面の確認用関数（app.js の一番下に追記）
window.confirmPurchase = function() {
    if (!confirm('本当に購入しますか？')) {
        return false; // キャンセルされたら処理を止める
    }
}


// 💡 削除時の確認用ポップアップ（app.jsの一番下に追記）
window.confirmDelete = function() {
    if (!confirm('本当に削除しますか？')) {
        return false; // キャンセルされたらフォーム送信を止める
    }
}


// 💡 非同期検索（Ajax）の処理
document.addEventListener('DOMContentLoaded', () => {
    const searchForm = document.getElementById('search-form');
    const productList = document.getElementById('product-list');

    // 検索フォームが存在する場合のみ実行
    if (searchForm && productList) {
        searchForm.addEventListener('submit', (e) => {
            // ❌ 通常のページリロード（GET送信）を絶対に止める！
            e.preventDefault();

            // フォームに入力された値（商品名、価格など）をまるごと取得
            const formData = new FormData(searchForm);
            // URLのパラメータ（?search=〇〇&min_price=...）の形に変換
            const params = new URLSearchParams(formData).toString();

            // 裏側で Controller の index メソッドに通信を送る
            // 💡 Headers に 'X-Requested-With': 'XMLHttpRequest' を入れることで、
            // Laravel 側に「これは Ajax 通信ですよ！」と教えてあげます。
            fetch(`/products?${params}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                // テーブルの中身（tbody）を一度きれいに空っぽにする
                productList.innerHTML = '';

                // 検索結果がゼロだった場合
                if (data.products.length === 0) {
                    productList.innerHTML = `
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                一致する商品が見つかりませんでした。
                            </td>
                        </tr>
                    `;
                    return;
                }

                // 💡 検索結果（配列）をループして、新しくHTMLの行を組み立てて差し込む！
                data.products.forEach(product => {
                    // 金額のカンマ区切りを JS で再現
                    const formattedPrice = Number(product.price).toLocaleString();
                    
                    // 画像の表示分岐を JS で再現
                    const imageHtml = product.img_path 
                        ? `<img src="/storage/${product.img_path}" alt="${product.product_name}" class="h-12 w-16 object-cover rounded shadow-sm">`
                        : `<span class="text-gray-400 text-sm">No Image</span>`;

                    const row = `
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-4">${product.id}</td>
                            <td class="py-4 font-semibold">${product.product_name}</td>
                            <td class="py-4 text-gray-600">${product.description || ''}</td>
                            <td class="py-4">${imageHtml}</td>
                            <td class="py-4 font-bold">${formattedPrice}</td>
                            <td class="py-4 text-right">
                                <a href="/products/${product.id}" class="bg-emerald-700 text-white px-4 py-1.5 rounded hover:bg-emerald-800 text-sm">
                                    詳細
                                </a>
                            </td>
                        </tr>
                    `;
                    // 組み立てた行を tbody に追加していく
                    productList.insertAdjacentHTML('beforeend', row);
                });
            })
            .catch(error => console.error('Error:', error));
        });
    }
});