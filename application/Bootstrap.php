<?php
require_once 'DIContainer.php';
require_once 'src/Application/Shared/Service/FileLogger.php';
require_once 'src/Application/Shared/Service/PDOTransactionManager.php';
require_once 'src/Application/Shared/ErrorRenderer.php';
require_once 'application/Database.php';


    class Bootstrap {
        private static $diContainer;

        public static function init() {
            self::$diContainer = DIContainer::getInstance();
            self::registerServices();
        }

        private static function registerServices() {
            self::$diContainer->register('Database', function($container) {
                return new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHAR);
            }, true);

            self::$diContainer->register('TransactionManager', function($container) {
                return new PDOTransactionManager($container->get('Database'));
            }, true);
            // Register shared services
            self::$diContainer->register('Logger', function($container) {
                return new \Src\Application\Shared\Service\FileLogger(ROOT . 'logs/app.log');
            }, true);
    
            // Register services for modules dynamically
            $modules = array_diff(scandir(ROOT . 'modules'), ['.', '..']);
            $moduleRepos = [];
            foreach ($modules as $module) {
                $repoDir = ROOT . 'modules/' . $module . '/Infrastructure/Repository/';
                if (is_dir($repoDir)) {
                    $repoFiles = glob($repoDir . '*RepositoryAdapter.php');
                    foreach ($repoFiles as $file) {
                        require_once $file;
                        $className = basename($file, '.php');
                        $serviceName = str_replace('RepositoryAdapter', 'Repository', $className);
                        self::$diContainer->register($serviceName, function($container) use ($className) {
                            return new $className();
                        }, true);
                        $moduleRepos[$module][] = $serviceName;
                    }
                }
                $serviceDir = ROOT . 'modules/' . $module . '/Application/Service/';
                if (is_dir($serviceDir)) {
                    $serviceFiles = glob($serviceDir . '*Service.php');
                    foreach ($serviceFiles as $file) {
                        require_once $file;
                        $className = basename($file, '.php');
                        $serviceName = $className;
                        $reflection = new ReflectionClass($className);
                        $constructor = $reflection->getConstructor();
                        $deps = [];
                        if ($constructor) {
                            $params = $constructor->getParameters();
                            foreach ($params as $param) {
                                $type = $param->getType();
                                if ($type && !$type->isBuiltin()) {
                                    $depName = $type->getName();
                                    $parts = explode('\\', $depName);
                                    $shortName = end($parts);
                                    $deps[] = $shortName;
                                }
                            }
                        }
                        self::$diContainer->register($serviceName, function($container) use ($className, $deps) {
                            $instances = array_map(fn($dep) => $container->get($dep), $deps);
                            return new $className(...$instances);
                        }, true);
                    }
                }
            }
        }

        public static function getService(string $name) {
            return self::$diContainer->get($name);
        }

        public static function run(Request $peticion) {

            $modulo = $peticion->getModulo();

            $controller      = $peticion->getControlador() . 'Controller';
            $metodo          = $peticion->getMetodo();
            $args            = $peticion->getArgs();

            // =============================== //
            //              Test               //
            // =============================== //
            // echo $rutaControlador;
            // exit;
            // =============================== //

            /**
             * [SPANISH]
             * Si ahi un controlador base para ese modulo.
             * El prop´´osito del controlador base del módulo, es que proporcione código para el modulo completo.
             * Y ya los controladores dentro del módulo, hereden de este controlador base. (Por ejemplo: 'usuarioController.php' y no de Controller, si 'usuarioController.php' si va a heredar de 'Controller.php').
             */
            if($modulo) {
                $rutaModulo = ROOT . 'modules' . DS . $modulo . DS . 'controllers' . DS . 'BaseController' . '.php';
                if(is_readable($rutaModulo)) {
                    require_once $rutaModulo;
                    $rutaControlador = ROOT . 'modules' . DS . $modulo . DS . 'controllers' . DS . $controller . '.php';
                } else {
                    echo \Src\Application\Shared\ErrorRenderer::render('Error de base de modulo.', 'bootstrap', true);
                }
            } else {
                $rutaControlador = ROOT . 'controllers' . DS . $controller . '.php';
            }

            // =============================== //
            //              Test               //
            // =============================== //
            // echo $rutaControlador;
            // exit;
            // =============================== //

            if(is_readable($rutaControlador)) {
                require_once $rutaControlador;
                $controller = new $controller;

                if(is_callable(array($controller, $metodo))) {
                    $metodo = $peticion->getMetodo();
                } else {
                    $metodo = 'index';
                }

                if(isset($args)) {
                    call_user_func_array(array($controller, $metodo), $args);
                } else {
                    call_user_func(array($controller, $metodo));
                }
            } else {
                echo \Src\Application\Shared\ErrorRenderer::render('No encontrado.', 'bootstrap', true);
            }
        }

    }
?>