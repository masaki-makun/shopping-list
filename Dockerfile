# PHPの公式イメージをベースにする
FROM php:8.2-apache

# アプリケーションのコードをApacheの公開ディレクトリにコピー
COPY . /var/www/html/

# .htaccessによる書き換えを有効にする
RUN a2enmod rewrite
