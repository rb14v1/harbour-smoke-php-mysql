FROM php:8.3-cli AS build
RUN docker-php-ext-install pdo_mysql

FROM php:8.3-cli
COPY --from=build /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=build /usr/local/etc/php/conf.d/docker-php-ext-pdo_mysql.ini /usr/local/etc/php/conf.d/
RUN groupadd --system --gid 10001 app && useradd --system --uid 10001 --gid 10001 app
WORKDIR /app
COPY --chown=app:app index.php .
USER app
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT} index.php"]
