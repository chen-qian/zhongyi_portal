 FROM wordpress:6.7-php8.2-apache

 # Install required PHP extensions
 RUN docker-php-ext-install pdo pdo_mysql mysqli

 # Enable mod_rewrite for permalinks
 RUN a2enmod rewrite

 # Set upload limits
 RUN echo "upload_max_filesize = 128M" >> /usr/local/etc/php/conf.d/uploads.ini && \
     echo "post_max_size = 128M" >> /usr/local/etc/php/conf.d/uploads.ini && \
     echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/uploads.ini

 # Copy custom theme and plugins
 COPY wp-content/themes /var/www/html/wp-content/themes
 COPY wp-content/plugins /var/www/html/wp-content/plugins

 # Set proper permissions
 RUN chown -R www-data:www-data /var/www/html/wp-content
