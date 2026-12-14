# Local copy of the Goonj CRM, matching production (PHP 8.3, Apache). See local/README.md.
FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
      libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libicu-dev libxml2-dev libxslt1-dev \
      mariadb-client msmtp unzip git less \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j"$(nproc)" bcmath gd intl mysqli pdo_mysql soap xsl zip opcache \
  && rm -rf /var/lib/apt/lists/* \
  && a2enmod rewrite
# Production's limits (Tarun, 14 Dec 2026)
RUN { echo 'memory_limit=768M'; echo 'max_execution_time=180'; echo 'upload_max_filesize=10M'; echo 'post_max_size=10M'; \
      echo 'sendmail_path="/usr/bin/msmtp -t --host=mail --port=1025 --from=local@goonj.test"'; } > /usr/local/etc/php/conf.d/goonj.ini
# WP-CLI 2.11.0 and cv, as on production
RUN curl -fsSL -o /usr/local/bin/wp https://github.com/wp-cli/wp-cli/releases/download/v2.11.0/wp-cli-2.11.0.phar \
  && curl -fsSL -o /usr/local/bin/cv https://download.civicrm.org/cv/cv.phar \
  && chmod +x /usr/local/bin/wp /usr/local/bin/cv
WORKDIR /var/www/html
# CiviCRM's core files live inside the image, not on the shared folder: Docker Desktop's
# macOS file sharing returns an empty directory listing right after a class loads, which
# breaks CiviCRM's schema loading. Rebuild after a CiviCRM upgrade: bin/local-up --rebuild
COPY wp-content/plugins/civicrm /var/www/html/wp-content/plugins/civicrm
RUN chown -R www-data:www-data /var/www/html/wp-content/plugins/civicrm
