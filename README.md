# markdown-to-html

マークダウンをHTMLに変換するWebアプリケーションです。以下のURLからアクセス可能です。

https://mdtohtml.tkojima-labs.com

## 開発目的

[以前CLIアプリケーションとして実装したMarkdownからHTMLへの変換機能](https://github.com/tsuyoshikojima/markdown-to-html-converter)を、Webブラウザから利用できるアプリケーションとして再構築しました。

フロントエンドとバックエンド間のHTTP通信、外部ライブラリの活用、AWS EC2を利用した本番環境の構築・デプロイまで、Webアプリケーション開発の一連の流れを習得することを目的としています。

## デモ

### プレビュー機能

エディタにMarkdownを入力し、Previewボタンを押すと、変換されたHTMLが右側のプレビュー領域に表示されます。

<img width="1920" height="957" alt="スクリーンショット (70)" src="https://github.com/user-attachments/assets/03c5eac4-09cd-4307-96c0-26311f2349b0" />

### ダウンロード機能

Downloadボタンを押すと、変換結果をHTMLファイルとしてダウンロードできます。保存したファイルはブラウザで閲覧できます。

<img width="1903" height="943" alt="スクリーンショット (71)" src="https://github.com/user-attachments/assets/41759485-2021-45e7-9b0c-094b3b25628a" />

## 主な機能

- Monaco EditorによるMarkdownの入力・シンタックスハイライト
- ページの再読み込みを伴わないプレビュー表示
- MarkdownからHTMLへの変換
- 変換結果のHTMLファイルとしてのダウンロード

## 使用技術

| 分類 | 使用技術 |
|---|---|
| フロントエンド | HTML, CSS, JavaScript |
| バックエンド | PHP 8.3 |
| ライブラリ | [Monaco Editor](https://microsoft.github.io/monaco-editor/docs.html), [Parsedown](https://parsedown.org/) |
| パッケージ管理 | Composer |
| インフラ | AWS EC2, Ubuntu 24.04 LTS, NGINX, PHP-FPM |
| DNS・HTTPS | Cloudflare, Let's Encrypt, Certbot |
| バージョン管理 | Git, GitHub |

## インフラ構成

<img width="2400" height="1300" alt="infrastructure (1)" src="https://github.com/user-attachments/assets/aee11af1-331b-4abd-9c3a-7e7f1219f50e" />

## 工夫した点

### レスポンスの用途に応じた通信方法の使い分け

プレビュー機能ではFetch APIによる非同期通信を利用し、ページ全体を再読み込みすることなくプレビュー領域を更新しています。

ダウンロード機能ではHTMLフォームによるPOST送信とContent-Dispositionヘッダーを利用し、ブラウザ標準のダウンロード機能を活用しています。

### 入力検証とセキュリティ対策

- POST以外のメソッドを拒否
- 入力データの存在・型の検証
- [ParsedownのSafe Mode](https://github.com/erusev/parsedown#security)によるXSS対策

### 責務の分離

Markdownの変換処理を共通関数として独立させ、プレビュー機能とダウンロード機能の両方から利用しています。

## 実行方法

ローカル環境での利用は以下の手順で可能です。

### 実行環境

- PHP 8.3以上
- PHP mbstring拡張モジュール
- Composer
- Git

### 1. リポジトリをクローン

```bash
git clone https://github.com/tsuyoshikojima/markdown-to-html.git
```

### 2. プロジェクトディレクトリに移動

```bash
cd markdown-to-html
```

### 3. 依存ライブラリのインストール

```bash
composer install
```

### 4. PHPの組み込みWebサーバーを起動

```bash
php -S localhost:8000 -t public
```

### 5. ブラウザでアクセス

http://localhost:8000

※ Monaco EditorをCDNから読み込むため、インターネット接続が必要です。
