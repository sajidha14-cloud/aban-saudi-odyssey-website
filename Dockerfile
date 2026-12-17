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

# Enable Apache mod_rewrite (handy for PHP routing)
RUN a2enmod rewrite

# Copy all your website files into Apache's web folder
COPY . /var/www/html/

# Set proper permissions so Apache can read your files
RUN chown -R www-data:www-data /var/www/html/

# Expose port 80 (Render detects this automatically)
EXPOSE 80

RUN echo "DirectoryIndex home.php index.php index.html" > /etc/apache2/conf-enabled/directoryindex.conf
