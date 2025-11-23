# Usamos la imagen base de Nginx
FROM nginx:latest

# Instalamos PHP y las dependencias necesarias
RUN apt-get update && \
    apt-get install -y \
    git \
    php-fpm \
    php-mysqli \
    php-xml \
    php-mbstring \
    php-curl \
    php-zip \
    php-bcmath \
    && apt-get clean

# Clonamos el repositorio dotProject
RUN git clone https://github.com/dotproject/dotProject.git /var/www/html

# Configuramos Nginx para que apunte al directorio correcto
COPY nginx/default.conf /etc/nginx/conf.d/default.conf

# Exponemos el puerto 80
EXPOSE 80

# Iniciamos Nginx y PHP-FPM
CMD nginx -g 'daemon off;'

