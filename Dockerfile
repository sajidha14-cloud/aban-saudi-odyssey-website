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

# Allow Apache access to /var/www/html/ and set default index files
RUN printf '<Directory /var/www/html/>\n    Options +Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\nDirectoryIndex index.php home.php index.html\n' > /etc/apache2/conf-enabled/site-access.conf

# Copy all your website files into Apache's web folder
# If your site lives inside a subfolder (e.g. ksa_travel), change ". /var/www/html/" to "ksa_travel/ /var/www/html/"
COPY . /var/www/html/

# Set proper permissions so Apache can read your files
RUN chown -R www-data:www-data /var/www/html/

# Expose port 80 (Render detects this automatically)
EXPOSE 80
