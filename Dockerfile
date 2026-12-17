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

# Enable Apache mod_rewrite and allow .htaccess overrides in /var/www/
RUN a2enmod rewrite \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copy all project files into Apache's document root
# (If your site files are inside a subfolder like ksa_travel/, change ". /var/www/html/" to "ksa_travel/ /var/www/html/")
COPY . /var/www/html/

# If no index.php or index.html exists at the root, create a starter page instead of showing 403 Forbidden
RUN if [ ! -f /var/www/html/index.php ] && [ ! -f /var/www/html/index.html ]; then \
      echo '<!doctype html><html><head><title>Aban’s Saudi Odyssey</title></head><body><h1>Aban’s Saudi Odyssey</h1><p>Container is running. Check subfolders or add an index.php/index.html file.</p></body></html>' > /var/www/html/index.html; \
    fi

# Ensure Apache can read all files cleanly
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/

# Expose port 80
EXPOSE 80
