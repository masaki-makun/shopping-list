# PHP Shopping List App 📝

シンプルなPHPで作られた、Webベースの買い物リストアプリケーションです。セッションを利用してリストの状態を管理し、モダンで直感的なUIを提供します。

---

## 主な機能 ✨

- **リスト表示**: 現在の買い物リストを一覧で表示します
- **項目追加**: フォームから新しい品物をリストに追加できます
- **チェック機能**: 購入済みの品物にチェックを入れ、取り消し線を引いて区別できます
- **項目削除**: 不要になった品物をリストから削除できます
- **動的な操作**: JavaScript (Fetch API) を使用しており、チェックや削除はページをリロードすることなく即座に反映されます

---

## ディレクトリ構造 📁

プロジェクトは、役割ごとにファイルが整理されており、保守しやすい構造になっています。

```plaintext
shopping-list/
├── app/                  # 機能ロジック (追加, 更新, 削除)
│   ├── add_item.php
│   ├── delete_item.php
│   └── update_item.php
├── data/                 # データ関連 (セッション初期化)
│   └── shopping_data.php
├── public/               # 公開アセット (CSS, JavaScript)
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── index.php             # メインの表示ファイル
└── README.md             # このファイル
```

---

## 必要なもの 🛠️

- PHP 7.4 以上
- Webサーバー (Apache, Nginx など)

Webサーバー環境を簡単に構築できる XAMPP または MAMP の利用を推奨します。

---

## 使用技術 💻

- **バックエンド**: PHP
- **フロントエンド**: HTML, CSS, JavaScript (ES6+)
- **データ管理**: PHP Sessions
- **非同期通信**: Fetch API

