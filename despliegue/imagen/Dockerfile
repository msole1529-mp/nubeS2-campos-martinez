FROM php:8.3-cli
RUN docker-php-ext-install pdo_mysql
WORKDIR /app
COPY . /app
EXPOSE 8137
CMD ["sh","iniciar.sh"] 
