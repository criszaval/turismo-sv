#  Turismo El Salvador - Implementación MVC en Laravel

##  Descripción del proyecto

Aplicación web desarrollada en Laravel que implementa el patrón arquitectónico **MVC (Modelo - Vista - Controlador)**.

El sistema permite consultar un catálogo de lugares turísticos de El Salvador utilizando archivos JSON como fuente de datos, visualizar información detallada de cada destino y enviar solicitudes de información mediante un formulario de contacto.

El objetivo principal del proyecto es demostrar el flujo completo de una petición HTTP en Laravel y la comunicación entre las capas de presentación y lógica de negocio.



#  Tecnologías utilizadas

- PHP 8.2+
- Laravel 12
- Blade Templates
- Bootstrap 5
- HTML5
- JSON
- Git / GitHub

---

#  Instalación del proyecto

## 1. Clonar el repositorio


git clone https://github.com/criszaval/turismo-sv


Ingresar al proyecto:


cd turismo-sv



## 2. Instalar dependencias

Ejecutar:


composer install


## 3. Configurar archivo de entorno

Crear una copia del archivo `.env`:


cp .env.example .env


Generar la clave de Laravel:


php artisan key:generate




## 4. Crear archivos JSON

El proyecto utiliza archivos JSON para almacenar información.

Ubicación:


storage/app/


Archivos utilizados:


tourists.json
contactos.json


Ejemplo:


storage/app/tourists.json
storage/app/private/contactos.json


---

## 5. Ejecutar aplicación

Iniciar el servidor:


php artisan serve

Abrir en el navegador:


http://127.0.0.1:8000




#  Implementación del patrón MVC

La aplicación sigue la arquitectura MVC de Laravel.

##  Modelo (Model)

Ubicación:

app/Models/Tourist.php


Responsabilidades:

- Representar la información de los lugares turísticos.
- Gestionar la lectura de datos provenientes del archivo JSON.
- Proporcionar los datos necesarios al controlador.



##  Controladores (Controllers)

Ubicación:


app/Http/Controllers/


Controladores utilizados:

### TouristController

Funciones principales:

- Obtener lista de lugares turísticos.
- Mostrar información detallada de un destino.

Flujo:


Request
  ↓
TouristController
  ↓
Modelo Tourist
  ↓
Archivo JSON
  ↓
Vista Blade




### ContactController

Funciones principales:

- Mostrar formulario de contacto.
- Validar información enviada por el usuario.
- Guardar solicitudes en formato JSON.

Flujo:

Formulario
    ↓
ContactController@store
    ↓
Validación Request
    ↓
contactos.json
    ↓
Mensaje de confirmación




#  Ciclo de vida de una petición HTTP

Ejemplo:

Usuario ingresa a:


/tourists


Proceso:


Usuario
  |
  ↓
Ruta web.php
  |
  ↓
TouristController
  |
  ↓
Modelo Tourist
  |
  ↓
Archivo tourists.json
  |
  ↓
Vista Blade
  |
  ↓
Respuesta HTML al usuario




# Estructura principal del proyecto


app
├── Models
│   └── Tourist.php
│
└── Http
    └── Controllers
        ├── TouristController.php
        └── ContactController.php


database
└── json
    ├── tourists.json
    └── contactos.json


resources
└── views
    ├── tourists
    │   ├── index.blade.php
    │   └── show.blade.php
    │
    ├── contact.blade.php
    └── layouts
        └── app.blade.php


routes
└── web.php


screenshots
├── confirmacion.png
├── detalles.png
├── informacion.png
└── listado.png


README.md
.gitignore
composer.json
package.json
artisan

Normalmente, en una aplicación Laravel los archivos de datos temporales o generados por la aplicación se almacenan dentro de la carpeta storage.

Sin embargo, para fines académicos y de demostración del proyecto, los archivos JSON utilizados como datos de prueba fueron ubicados dentro de la carpeta database/json.

Esta decisión permite que los archivos sean incluidos directamente en el repositorio de GitHub y faciliten la instalación, revisión y ejecución del proyecto por parte de otros usuarios.

En un entorno de producción, estos datos podrían manejarse mediante una base de datos utilizando migraciones, modelos Eloquent y almacenamiento adecuado según las necesidades de la aplicación.



#  Funcionalidades implementadas

##  Catálogo turístico

Permite:

✅ Listar lugares turísticos de El Salvador.  
✅ Mostrar departamento.  
✅ Mostrar categoría.  
✅ Mostrar precio.  
✅ Consultar detalles de cada destino.



##  Detalle del lugar turístico

Cada destino muestra información específica:

- Nombre del lugar.
- Departamento.
- Categoría.
- Precio.
- Información adicional.



##  Formulario de contacto

Permite al usuario:

- Registrar nombre.
- Registrar correo electrónico.
- Enviar solicitud de información.

Las solicitudes son almacenadas en:

storage/app/private/contactos.json


Ejemplo:

json
[
    {
        "name": "Usuario",
        "email": "correo@email.com",
        "message": "Deseo información del destino",
        "created_at": "2026-08-01 18:00:00"
    }
]




#  Capturas del sistema

Agregar aquí capturas:

- Página principal con lugares turísticos.
- Vista detalle.
- Formulario de contacto.
- Mensaje de confirmación.
- Archivo JSON generado.

Ejemplo:


## Listado de lugares turísticos

![Listado de lugares](screenshots/listado.png)

---

## Detalle del lugar turístico

![Detalle del lugar](screenshots/detalles.png)

---

## Formulario de contacto

![Formulario de contacto](screenshots/informacion.png)

---

## Mensaje de confirmación

![Confirmación](screenshots/confirmacion.png)

#  Autor
Cristofer Zavala



#  Conclusión

Este proyecto permitió aplicar el patrón MVC en Laravel comprendiendo el flujo completo de una petición HTTP, desde la interacción del usuario hasta la respuesta generada por la aplicación.

Se implementaron rutas, controladores, modelos, vistas Blade y manejo de archivos JSON para simular una fuente de datos y almacenamiento de solicitudes.