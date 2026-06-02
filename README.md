# WebApp MiBabyShower - Proyecto de Título

Plataforma web transaccional diseñada para la gestión optimizada de eventos, desarrollada con Laravel 11, MySQL, Redis y Docker.

## Requisitos Previos
- Docker Desktop instalado y corriendo.
- WSL2 (Si se utiliza Windows).

## Instrucciones de Instalación

1. Descomprimir el archivo del proyecto.
2. Abrir la terminal en la raíz del proyecto.
3. Crear el archivo de entorno copiando la plantilla:
   `cp .env.example .env`
4. Instalar las dependencias de PHP (usando un contenedor temporal):
   `docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php83-composer:latest composer install --ignore-platform-reqs`
5. Levantar la infraestructura en Docker:
   `./vendor/bin/sail up -d`
6. Generar la clave de la aplicación:
   `./vendor/bin/sail artisan key:generate`
7. Importar el archivo `mibabyshower_backup.sql` en la base de datos MySQL (Puerto 3306).

## Credenciales de Acceso (Prueba)
- **Rol:** Administrador
- **Email:** [admin@fenrir.com]
- **Password:** [password123]