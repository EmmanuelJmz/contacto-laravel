# Mini aplicación de formulario de contacto – Laravel

## Descripción

Este proyecto es una mini aplicación de formulario de contacto desarrollada con **Laravel**.
Permite guardar los mensajes enviados por el usuario y mostrarlos en una página de registros.
Los datos se almacenan en un archivo **JSON**, sin utilizar base de datos.

---

## Enunciado del ejercicio

### Ejercicio 1: Lógica y Programación (Frontend y Backend)

**Objetivo**
Evaluar habilidades en HTML, Bootstrap, JavaScript y PHP mediante la creación de una aplicación funcional desarrollada en Laravel.

**Tarea**
Crear una mini aplicación de formulario de contacto que guarde los mensajes en el servidor y los muestre en otra página.

---

## Requisitos

### Formulario

* Campos: **Nombre**, **Email** y **Mensaje**
* Estilos con **Bootstrap**

### Validación

* Validar con **JavaScript o jQuery** que los campos no estén vacíos

### Envío asíncrono (AJAX)

* El formulario debe enviarse sin recargar la página

### Backend

* Recibir y almacenar los datos en un archivo llamado `mensajes.json`

### Visualización

* Leer el archivo `mensajes.json` y mostrar los registros en una tabla HTML

---

## Tecnologías utilizadas

* Laravel **12.49.0**
* PHP **8.5.2**
* Bootstrap **5.3**
* jQuery **3.7**
* Servidor local con **PHP Artisan**
* Almacenamiento mediante archivo **JSON**

---

## Instalación y ejecución

Clonar el repositorio:

```bash
git clone https://github.com/EmmanuelJmz/contacto-laravel.git
```

Entrar al directorio del proyecto:

```bash
cd contacto-laravel
```

Instalar dependencias:

```bash
composer install
```

Crear el archivo de entorno:

```bash
cp .env.example .env
```

Generar la clave de la aplicación:

```bash
php artisan key:generate
```

Configurar las sesiones para usar archivos (sin base de datos).
En el archivo `.env`:

```
SESSION_DRIVER=file
```

Limpiar caché de configuración:

```bash
php artisan optimize:clear
```

Ejecutar el servidor:

```bash
php artisan serve
```

La aplicación estará disponible en:

```
http://127.0.0.1:8000
```

---

## Rutas disponibles

| Ruta               | Método | Descripción                          |
| ------------------ | ------ | ------------------------------------ |
| `/`                | GET    | Formulario de contacto               |
| `/guardar-mensaje` | POST   | Guarda el mensaje en el archivo JSON |
| `/registros`       | GET    | Muestra los mensajes guardados       |

---

## Funcionamiento

1. El usuario llena el formulario con nombre, email y mensaje.
2. Se valida con JavaScript que los campos no estén vacíos.
3. El formulario se envía mediante AJAX sin recargar la página.
4. El controlador guarda la información en `mensajes.json`.
5. La vista de registros muestra los datos en una tabla HTML.

---

## Almacenamiento de datos

Los mensajes se almacenan en el archivo:

```
storage/app/mensajes.json
```

---

## Consideraciones

* No se utiliza base de datos.
