<?php
    function autoloadCore($class) {
        if(file_exists(APP_PATH . ucfirst(strtolower($class)) . '.php')) {
            // echo 'Llamando a la clase: ' . $class . '<br />';
            include_once APP_PATH . ucfirst(strtolower($class)) . '.php';
        }
    }

    function autoloadLibs($class) {
        if(file_exists(ROOT . 'libs' . DS . strtolower($class) . '.php')) {
            // echo 'Llamando a la clase: ' . $class . '<br />';
            include_once ROOT . 'libs' . DS . strtolower($class) . '.php';
        }
    }

    function autoloadLibsWithPrefixClass($class) {
        if(file_exists(ROOT . 'libs' . DS . 'class.' . strtolower($class) . '.php')) {
            // echo 'Llamando a la clase: ' . $class . '<br />';
            include_once ROOT . 'libs' . DS . 'class.' . strtolower($class) . '.php';
        }
    }

    function autoloadSrc($class) {
        if (strpos($class, 'Src\\') === 0) {
            $path = str_replace('Src\\', '', $class);
            $path = str_replace('\\', '/', $path);
            $file = ROOT . 'src' . DS . $path . '.php';
            if (file_exists($file)) {
                include_once $file;
            }
        }
    }

    function autoloadModules($class) {
        if (strpos($class, 'Modules\\') === 0) {
            $path = str_replace('Modules\\', '', $class);
            $parts = explode('\\', $path);
            $parts[0] = strtolower($parts[0]);
            $path = implode('/', $parts);
            $file = ROOT . 'modules' . DS . $path . '.php';
            if (file_exists($file)) {
                include_once $file;
            }
        }
    }

    spl_autoload_register("autoloadCore");
    spl_autoload_register("autoloadSrc");
    spl_autoload_register("autoloadModules");
    // spl_autoload_register("autoloadLibs");
    // spl_autoload_register("autoloadLibsWithPrefixClass");
?>