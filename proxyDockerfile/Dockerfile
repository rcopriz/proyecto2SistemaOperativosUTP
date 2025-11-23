# Usa la imagen oficial de NGINX como base
FROM nginx:stable-alpine

# Argumento para el usuario de autenticación
ARG AUTH_USER="ricardo"

# --- 1. Generación del archivo .htpasswd ---

# Instalar 'apache2-utils' para usar htpasswd
# Usamos un paso multi-stage build para que las herramientas no queden en la imagen final
RUN apk add --no-cache apache2-utils

# Genera una contraseña aleatoria y guarda el hash en un archivo temporal.
# NOTA: En un entorno de producción, es mejor generar este archivo FUERA
# del contenedor y luego copiarlo. Aquí lo hacemos para simplificar el ejemplo.
# Usar 'echo' para la contraseña es INSEGURO para producción.
RUN PASSWORD="ricardo" \
    && echo "Generando archivo .htpasswd..." \
    && htpasswd -b -c /tmp/.htpasswd $AUTH_USER $PASSWORD \
    && cat /tmp/.htpasswd

# --- 2. Preparación de Archivos de Configuración ---

# Copia el archivo de configuración personalizado de NGINX.
# Asumimos que tienes un archivo llamado 'nginx.conf' en el mismo directorio.
COPY nginx.conf /etc/nginx/nginx.conf

# Copia el archivo de contraseñas generado temporalmente a la ubicación final de NGINX.
RUN mv /tmp/.htpasswd /etc/nginx/.htpasswd

# Expone el puerto por defecto de NGINX
EXPOSE 80

# Comando por defecto para iniciar NGINX
CMD ["nginx", "-g", "daemon off;"]
