#Prueba tecnica Fullstack: Laravel, Python y React

Este proyecto esta divido en 3 partes comenzando desde el back haciendo una API RESTFUL con un CRUD basico, pasando por el front con React y ejercicios de Logica con Python

##Estructura del poryecto
/backend -> PHP
/frontend -> React
/logica -> Python

### Requisitos
- PHP >= 8.x
- Composer
- MySQL / PostgreSQL / SQLite (según tu preferencia)
- Python >= 3.13
- Vite >= 7.1.12
- Node.js
- npm

###Instalacion
1. Clonar el repositorio
- git clone PruebaTecnica
- cd PruebaTecnica

###Configuracion para Laravel

1. Entrar al proyecto e instalar Dependencias
- cd PruebaMOBOPhp
- cd laravel-apirestful
- composer install
2. Crear archivo .env y configurar la DB
- cp .env.example .env
3. Generar la clave de la aplicacion
- php artisan key:generate
4. Migrar la DB
- php artisan migrate
5. Ejecutar servidor local
- php artisan serve

###Configuracion React + TailwindCSS

1. Instalacion
- cd PruebaMOBOReact
- cd Tarea3/4
- npm install
2. TailwindCSS
- Nota: Para la prueba de React use CLI pero en la otra use el CDN
- Para el CND basta con poner en el "head" :     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
- Para vite simplemente usamos "npm install"

###Python
1. Entrar al proyecto
- cd PruebaMOBOPython
2. Crear entorno virtual
- py -m venv <nombre de tu entorno virtual>
- .\venv\Scripts\activate <- para activar el entorno virtual
3. Instalar pandas 
- pip install pandas
4. Ejecutar script
- py o python main.py