<?php 

declare(strict_types=1);

spl_autoload_register(function($class) {
    
    $class = str_replace(['\\', 'App/'], ['/', 'src/'], $class);
    $file = "$class.php";

    if (file_exists($file)) {
        require_once $file;
    }

});
