
FROM php:8.2-apache

# MySQL bağlantıları için gerekli eklentileri kur
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Mod_rewrite'ı aktif et (Eğer .htaccess kullanıyorsan)
RUN a2enmod rewrite

# Kodları sunucuya kopyala
COPY . /var/www/html/

# Portu ayarla
EXPOSE 80
