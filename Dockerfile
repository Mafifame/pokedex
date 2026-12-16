# La recette de l'image de l'application (étape 9).

# Partir de l'image officielle PHP 8.3, qui contient déjà Apache.
FROM php:8.3-apache

# Installer l'extension PDO pour MySQL/MariaDB (sans elle : « could not find driver »).
RUN docker-php-ext-install pdo_mysql

# Copier les fichiers du projet dans le dossier servi par Apache.
COPY . /var/www/html/

# Copier les réglages Docker sous le nom config.php (ils lisent les variables d'environnement : aucun mot de passe ici).
COPY config.docker.php /var/www/html/config.php