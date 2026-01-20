<?php
// autoload.php
spl_autoload_register(function ($clase) {
    if (file_exists("models/$clase.php")) require "models/$clase.php";
    if (file_exists("controllers/$clase.php")) require "controllers/$clase.php";
});