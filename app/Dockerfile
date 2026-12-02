# Image de l'application R-FIL.
# Même image de base que R-PHP, sans l'étape dev-envs.
FROM php:8.5-apache

# Pilote PDO pour MariaDB et MySQL
RUN docker-php-ext-install pdo_mysql

# Configuration PHP de production : les erreurs ne sont pas affichées au visiteur
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Le code est copié dans l'image : une image étiquetée correspond à une livraison
COPY src/ /var/www/html/
