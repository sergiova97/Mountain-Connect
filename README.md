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