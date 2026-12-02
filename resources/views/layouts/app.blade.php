<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sentinel @yield('title')</title>
        @yield('stylesheets')
    </head>

    <body>
        <menu>

        </menu>

        <main>
            @yield('conteudo')
        </main>

        <footer>

        </footer>
    </body>

    @yield('scripts')
</html>