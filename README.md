Contact Form

環境構築
　Dockerビルド
 　git clone git@github.com:yumimochi22/contact-form-test.git
   docker compose up -d --build

 laravel環境構築
  docker compose exec php bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate

  開発環境
    お問い合わせ画面 : http://localhost/
    phpMyAdmin : http://localhost:8080/

  使用技術
    php 8.1.34
    Laravel 8.83.29
    MySQL 8.0.26
    nginx 1.21.1
    
