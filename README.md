# Sistema de Certificados (ITECNOBA)

Sistema automatizado de emisión de certificados PDF masivos con motor de plantillas Drag & Drop.

## 📦 Instrucciones de Portabilidad / Instalación

Este proyecto se ha configurado para ser portable **conservando los datos de producción y diseños**. Sigue estos pasos para instalarlo en una nueva computadora:

### 1. Requisitos Previos
- PHP >= 8.1
- Composer
- Node.js y NPM
- MySQL / MariaDB (ej. XAMPP, Laragon)

### 2. Clonar el repositorio
```bash
git clone https://github.com/joaquinweb7/certificados.git
cd certificados
```

### 3. Instalar dependencias
```bash
composer install
npm install
npm run build
```

### 4. Configurar el Entorno (`.env`)
- Copia el archivo de ejemplo y renómbralo:
  ```bash
  cp .env.example .env
  ```
- Abre el `.env` e ingresa los datos de conexión a tu nueva base de datos MySQL local:
  ```env
  DB_DATABASE=itecnoba_certificados
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- Genera la llave de la aplicación:
  ```bash
  php artisan key:generate
  ```

### 5. Restaurar Base de Datos y Archivos (IMPORTANTE)
**NO EJECUTES** `php artisan migrate:fresh --seed` porque perderás los datos reales.
1. Crea la base de datos `itecnoba_certificados` vacía en tu MySQL.
2. Importa el archivo `database_backup.sql` que se encuentra en la raíz del proyecto.
3. Copia manualmente tu carpeta antigua de `storage/app/public` (y cualquier otra de `storage/app/private` si es necesario) al nuevo proyecto para conservar los recursos ignorados por Git.

### 6. Iniciar el Servidor
Crea el enlace simbólico:
```bash
php artisan storage:link
```
Levanta el servidor:
```bash
php artisan serve --port=8002
```
