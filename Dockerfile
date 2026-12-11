# HelpHive: PHP 8.3 + Apache for Render (Docker runtime).
# MySQL is not hosted by Render, so DB_HOST must point to an external MySQL server.
FROM php:8.3-apache

# mysqli for the app's database calls, plus the tools the entrypoint uses.
RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# The app lives under /helphive_ui_updates because BASE_URL in
# backend/settings/app-settings.php is "/helphive_ui_updates".
COPY apache-helphive.conf /etc/apache2/sites-available/000-default.conf
COPY . /var/www/app
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh \
    && chown -R www-data:www-data /var/www/app \
    && rm -f /var/www/app/backend/settings/private-settings.php

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
