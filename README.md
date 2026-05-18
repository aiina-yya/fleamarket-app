# アプリケーション名

フリーマーケットアプリ

# Dockerビルド

1.git clone git@github.com:aiina-yya/fleamarket_app.git  
2.DockerDesktopアプリを立ち上げる  
3.docker-compose up -d --build

# Laravel環境構築

1.docker-compose exec php bash  
2.composer install  
3..env.exampleを.envに変更。または.envファイルを新しく作成。  
4..envに以下の環境変数を追加

DB_CONNECTION=mysql  
DB_HOST=mysql  
DB_PORT=3306  
DB_DATABASE=laravel_db  
DB_USERNAME=laravel_user  
DB_PASSWORD=laravel_pass

Stripeを実行するため、以下の環境変数を追加

STRIPE_KEY=pk_test_51TS8wlGw48gEtuDRYZhEHiBa5xBWnx8vZv464eQc8US8PaN0eFgvKlSZxi6yklFUgOLzcQ2Rs6Yt1xzxYi71410d00Cl3ruQv0
STRIPE_SECRET=sk_test_51TS8wlGw48gEtuDRVcaVKalM543Of4jYBTEYHRVEY1be5hRHtOemkXPsJIbgxEPfvw8p3Gppmq34gXqhqOBWv1T800JVmNlRm9

5.アプリケーションキーの作成  
php artisan key:generate

6.マイグレーションの実行  
php artisan migrate

7.シーディングの実行  
php artisan db:seed

# 使用技術

- laravel8.83.27  
- PHP8.3.0  
- MySQL8.0.26  
- Laravel Fortify  
- Stripe API  
- MailHog  
- PHPUnit

# 機能一覧

- ユーザー登録  
- ログイン機能  
- メール認証機能  
- 商品出品機能  
- 商品購入機能  
- Stripe決済機能  
- いいね機能  
- コメント機能  
- プロフィール編集機能

# テスト

PHPUnitを用いて以下のテストを実施

- ログイン認証テスト  
- バリデーションテスト  
- 商品購入テスト  
- その他機能テスト  

実行コマンド

php artisan test

# ER図

![alt text](index.drawio-1.png)

# URL

・開発環境: http://localhost/  
・MailHog: http://localhost:8025  
・phpMyAdmin: http://localhost:8080/

# テスト用アカウント

Seederにより２件のユーザーを作成したが、  
本アプリの動作確認は会員登録ユーザーで行っています。

## Seeder作成ユーザー①  
メールアドレス：aaaa@aaa.com  
パスワード：password

## Seeder作成ユーザー②  
メールアドレス：bbbb@bbb.com  
パスワード：password
