# Use PHP 8.2 with Apache as the base server
FROM php:8.2-apache

# Install Python 3, Java (JDK), C/C++ compiler (g++), and MySQL extensions for PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 \
    python3-pip \
    default-jdk \
    g++ \
    make \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite, allow .htaccess overrides, and put home.php first in dir.conf
RUN a2enmod rewrite \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && sed -i 's/DirectoryIndex /DirectoryIndex home.php /' /etc/apache2/mods-enabled/dir.conf

# Copy all project files into Apache's document root
COPY . /var/www/html/

# Ensure Apache can read all files cleanly
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/

# Expose port 80
EXPOSE 80
