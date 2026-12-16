<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-AR" lang="es-AR" dir="ltr">
    <head>
        <meta charset="UTF-8" />
        <meta name="description" content="Gastón R. Nan | Programador Web Independiente" lang="es-AR" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>        
        <title>Gastón R. Nan | Programador Web Independiente | - @yield('title')</title>
        
        @vite(['resources/less/app.less', 'resources/js/app.js'])

    </head>
    <body>

            
        @yield('content')

    </body>
</html>
