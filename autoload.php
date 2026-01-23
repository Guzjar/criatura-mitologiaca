<?php
spl_autoload_register(function ($clase) {
    $rutas = ['models', 'controllers'];
    foreach ($rutas as $ruta) {
        $archivo = __DIR__ . "/$ruta/$clase.php";
        if (file_exists($archivo)) {
            require_once $archivo;
        }
    }
});
