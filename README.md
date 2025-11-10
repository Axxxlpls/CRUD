Axel Saucedo Palos
22151218
Ing: Tic's

---

Para la creacion de este Crud se necesito instalar las siguientes tecnologias:

    PHP 8.3+ / Laravel 12
    MySQL (Laragon)
    Tailwind CSS v4 + Vite
    Blade Templates

Este Crud es un sistema que permite gestionar Estudiantes y carreras aplicando MVC en laravel,
ademas cuenta con funciones de creacion, actualizacion, y eliminacion de los datos ingresados
en los distintos apartados para estudiantes y carreras

Para poder ralizar esta actividad fue necesario tner instalado Laragon ya que este nos ofrece servicos
de un servidor, Node.js 22 y el PHP

Para la crecion de la carpeta utilice la interfaz que viene en laragon ya que esta nos facilita el trabajo
ya una vez creada la carpeta lo siguiente fue modificar el archivo que crea por defecto laravel de nombre .env
aqui modificamos los campos que eran necesarios para poder conectarnos a la base de datos y que no tuvieramos errores al momento de la ejecucion

Despues en la misma carpeta que nos creoo laravel instalamos taildwind con el comado:

    npm install -D tailwindcss postcss autoprefixer

Este comando nos descargo la siguiente version:'tailwindcss@4.1.16 (Tailwind CSS v4)'

Ya despues en la terminal donde esta nuestra carpeta de Laravel ejecutamos los comandos:

    php artisan key:generate
    php artisan config:clear

Que el primero nos sirve para poder cifrar las sesiones o las cookies
Y el segundo nos ayuda a eliminar la memoria cache para que laravel vuelva a leer nuestro archivo que modificamos
el .env

Despues de esto ejecutamos los comandos de las migraciones para que las tablas y columnas que necesitamos se agreguen automaticamente a la base de datos

Ya hablando sobre el funciamiento de este CRUD tiene uan interfaz sencilla e intuitiva la cula nos permite agregar los
campos solicitados en las intrucciones de la actividad ademas de reflejar alertas de errores en caso de que algunas
condiciones no se cumplan, tambien permite editar datos ya registrados y eliminiar un registro completo.

Trate de optar por un fronted basico pero pero que sea intuitivo para los usuarios que lleguen a usar la pagina para que puedan usarla sin la necesidad de usar un manual de como funciona la pagina
Entre los elementos que use en la implementacion de de este proyecto fueron

    Blade (Laravel): layout (layouts/app.blade.php), parciales (partials/flash.blade.php) y vistas (students/*, careers/*).

    Tailwind CSS v4 + Vite: @import "tailwindcss"; en resources/css/app.css y @vite(['resources/js/app.js']) en el layout.

    Clases: bg-white shadow, max-w-5xl mx-auto px-4 py-3, flex items-center justify-between, tipografía font-semibold, text-sm.

Contenedores y tipografía

    Contenedor principal: max-w-5xl mx-auto px-4 py-6.

    Títulos: text-xl font-bold.

    Colores base: bg-gray-50 text-gray-800.



    Éxito: rounded border border-green-200 bg-green-50 px-4 py-3 text-green-800.

    Errores: rounded border border-red-200 bg-red-50 px-4 py-3 text-red-800.



    Primario: px-3 py-2 rounded bg-blue-600 text-white.

    Secundario/ghost: px-3 py-2 rounded border.

    Peligro (eliminar): text-red-600 text-sm.

    Contenedor: bg-white shadow rounded overflow-hidden.

    Tabla: min-w-full divide-y divide-gray-200.

    Encabezado: bg-gray-50, celdas px-4 py-2 text-left text-sm font-semibold.

    Filas: divide-y divide-gray-100.

    Inputs/selects: w-full border rounded px-3 py-2.

    Grupos con space-y-4 y etiquetas block text-sm font-medium mb-1.

    Campos: nombre, correo (type=email), semestre (type=number, min="1" max="12"), carrera (select).

    Confirmación en eliminar: onsubmit="return confirm('¿Eliminar ...?');" (JS nativo).

    Paginación: {{ $students->links() }} (componente de paginación de Laravel; hereda estilos básicos, puede estilizarse con Tailwind si se desea).

    Espaciado: p-, px-, py-, m-, mb-, mt-, gap-, space-y-.

    Tipografía: text-sm, text-xl, font-semibold, font-bold.

    Flex y grid: flex, items-center, justify-between.

    Bordes/sombras: rounded, border, shadow.

    Colores: bg-*, text-*, border-* (grays, blue, green, red).

    Layout responsive (si lo deseas): utilidades sm:, md: (no imprescindibles en esta práctica).
