# Use official PHP image with Apache
FROM php:8.2-apache

# Install required dependencies
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    openssl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql zip intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Enable necessary Apache modules
RUN a2enmod ssl rewrite headers

# Create required directories
RUN mkdir -p /etc/apache2/ssl && \
    mkdir -p /var/www/cloud/web && \
    mkdir -p /var/www/cloud/var/logs && \
    mkdir -p /var/www/cloud/var/local

# RUN mkdir -p ./ssl/cloud && \
#     openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout ./ssl/cloud/server.key -out ./ssl/cloud/server.crt -subj "/CN=supla-server" -addext "subjectAltName=DNS:supla-server,DNS:localhost,IP:127.0.0.1" 
#     chmod 600 ./ssl/cloud/server.key
# Copy SSL certificates from project to container
COPY ./ssl/cloud/server.crt /etc/apache2/ssl/server.crt
COPY ./ssl/cloud/server.key /etc/apache2/ssl/server.key

# Configure Apache
RUN echo "ServerName supla-server" >> /etc/apache2/apache2.conf && \
    chmod 600 /etc/apache2/ssl/server.key && \
    a2ensite default-ssl

# Create Apache virtual host configuration
COPY <<EOF /etc/apache2/sites-available/000-default.conf
<VirtualHost *:80>
    ServerName supla-server
    DocumentRoot /var/www/cloud/web
    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
    
    <Location "/api/server-status">
        SetHandler application-status
        Require all granted
    </Location>
    
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/api/server-status
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
EOF

COPY <<EOF /etc/apache2/sites-available/default-ssl.conf
<IfModule mod_ssl.c>
    <VirtualHost _default_:443>
        ServerName supla-server
        DocumentRoot /var/www/cloud/web
        ErrorLog \${APACHE_LOG_DIR}/error.log
        CustomLog \${APACHE_LOG_DIR}/access.log combined
        
        SSLEngine on
        SSLCertificateFile /etc/apache2/ssl/server.crt
        SSLCertificateKeyFile /etc/apache2/ssl/server.key
        
        <Directory /var/www/cloud/web>
            Options FollowSymLinks
            AllowOverride All
            Require all granted
        </Directory>
        
        Header always set Strict-Transport-Security "max-age=63072000; includeSubDomains; preload"
        Header always set X-Content-Type-Options nosniff
        Header always set X-Frame-Options SAMEORIGIN
        Header always set X-XSS-Protection "1; mode=block"
    </VirtualHost>
</IfModule>
EOF

# Set working directory
WORKDIR /var/www/cloud

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files (excluding SSL certs as they're already copied)
COPY . .

# Set proper permissions
RUN chown -R www-data:www-data /var/www/cloud && \
    chmod -R 755 /var/www/cloud/var

# Expose ports
EXPOSE 80 443

# Health check
HEALTHCHECK --interval=30s --timeout=3s \
    CMD curl -f http://localhost/api/server-status || exit 1

# Start Apache in foreground
CMD ["apache2-foreground"]