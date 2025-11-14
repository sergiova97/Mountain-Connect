# 🏔️ MOUNTAIN CONNECT
**Mountain Connect** es una aplicación web PHP enfocada en la comunidad de escaladores, con registro de usuarios, gestión de rutas, perfiles y subida de fotografías.

Desarrollado con **PHP**, **Bootstrap 5**, **SCSS** y **Apache** para entorno de desarrollo local.

Trabajo para la asignatura **Desarrollo Web en Entorno Servidor** del **Grado Superior de Desarrollo de Aplicaciones Web** en **CPIFP Los Enlaces**.

---

## ⚙️ Instalación y entorno de desarrollo

### 1️⃣ Clonar el repositorio
```bash
git clone https://github.com/sergiova97/mountain-connect.git
cd mountain-connect
```

### 2️⃣ Instalar dependencias npm
```bash
npm install
```

### 3️⃣ Compilar SCSS
Para generar el archivo CSS hace falta compilar el SCSS
```bash
npx sass scss/styles.scss:assets/css/styles.css --watch
```
o
```bash
sass --watch scss/styles.scss:assets/css/styles.css --load-path=node_modules
```

---

## 💻 Trabajo realizado en:
- Servidor Apache alojado en una máquina virtual Lubuntu con la siguiente configuración:
```bash
<VirtualHost *:80>
    ServerName mountain-connect.local

    DocumentRoot /var/www/html/mountain-connect/public
    Alias /assets /var/www/html/mountain-connect/assets
    Alias /mountain-connect/assets /var/www/html/mountain-connect/assets
    Alias /uploads /var/www/html/mountain-connect/uploads
    Alias /mountain-connect/uploads /var/www/html/mountain-connect/uploads

    <Directory /var/www/html/mountain-connect/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    <Directory /var/www/html/mountain-connect/assets>
        Require all granted
    </Directory>

    <Directory /var/www/html/mountain-connect/uploads>
        Require all granted
    </Directory>
    ErrorLog ${APACHE_LOG_DIR}/mountain-connect_error.log
    CustomLog ${APACHE_LOG_DIR}/mountain-connect_access.log combined
</VirtualHost>
```

---

## 🧠 Tecnologías utilizadas
- PHP 8+
- Bootstrap 5 (via npm)
- SASS (SCSS)
- Node.js + npm

---
## 🔒 Seguridad
- No se incluyen archivos de configuración con credenciales reales

---
## 👥 Autores
Desarrollado por **Sergio Villanueva Agreda**