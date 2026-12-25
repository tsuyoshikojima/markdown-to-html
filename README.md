# markdown-to-html

マークダウンをHTMLに変換するWebアプリケーションです。以下のURLからアクセス可能です。

https://mdtohtml.tkojima-labs.com

## 開発目的

今まで個人開発でCLIで動くプログラムしか書いておらず、Webブラウザから利用できるアプリケーションをデプロイした事がありませんでした。
そこで、フロントからバックエンドまでを実装し、本番環境にデプロイをすることを目標として本プロジェクトに取り組みました。

## デモ

## 主な機能

- エディタにマークダウン形式の文書を入力
- マークダウンをHTMLに変換し右の画面に描出
- HTMLファイルをダウンロードし、他のブラウザ画面から閲覧可能

## 使用技術

| 分類 | 使用技術 |
|---|---|
| フロントエンド | HTML, CSS, JavaScript, Monaco Editor |
| バックエンド | PHP 8.3, Parsedown |
| パッケージ管理 | Composer |
| インフラ | AWS EC2, Ubuntu 24.04 LTS, NGINX, PHP-FPM |
| DNS・HTTPS | Cloudflare, Let's Encrypt, Certbot |
| バージョン管理 | Git, GitHub |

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
