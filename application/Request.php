<?php
    class Request {
        private $_modulo;
        private $_controlador;
        private $_metodo;
        private $_argumentos;
        private $_modules;

        public function __construct() {
            if(isset($_GET['url'])) {
                $url = filter_input(INPUT_GET, 'url', FILTER_SANITIZE_URL);
                $url = explode('/', $url);
                $url = array_filter($url);

                /**
                 * [ENGLISH]
                 * ====================
                 * [SPANISH]
                 * Módulos de la aplicación.
                 */
                $this->_modules = array();
                $modulesDir = 'modules/';
                if (is_dir($modulesDir)) {
                    $entries = scandir($modulesDir);
                    foreach ($entries as $entry) {
                        if ($entry !== '.' && $entry !== '..' && is_dir($modulesDir . $entry)) {
                            $this->_modules[] = $entry;
                        }
                    }
                }

                /**
                 * [ENGLISH]
                 * ====================
                 * [SPANISH]
                 * Tipos de URL's:
                 * 1. modulo/controlador/metodo/argumentos
                 * 2. controlador/metodo/argumentos
                 */ 
                $modulo = array_shift($url);
                $this->_modulo = $modulo ? strtolower($modulo) : null;
                if(!$this->_modulo) {
                    $this->_modulo = false;
                } else {
                    if(count($this->_modules)) {
                        if(!in_array($this->_modulo, $this->_modules)) {
                            $this->_controlador = $this->_modulo;
                            $this->_modulo = false;
                        } else {
                            $controlador = array_shift($url);
                            $this->_controlador = $controlador ? strtolower($controlador) : null;
                            if(!$this->_controlador) {
                                $this->_controlador = 'index';
                            }
                        }
                    } else {
                        $this->_controlador = $this->_modulo;
                        $this->_modulo = false;
                    }
                }

                $method = array_shift($url);
                $this->_metodo = $method ? strtolower($method) : null;
                $this->_argumentos = $url;
            }


            if(!$this->_controlador) {
                $this->_controlador = DEFAULT_CONTROLLER;
            }

            if(!$this->_metodo) {
                $this->_metodo = 'index';
            }

            if(!isset($this->_argumentos)) {
                $this->_argumentos = array();
            }

            // =============================== //
            //              Test               //
            // =============================== //
            // echo $this->_modulo . '/' . $this->_controlador . '/' . $this->_metodo . '/';
            // print_r($this->_argumentos);
            // exit;
            // =============================== //
        }

        public function getModulo() {
            return $this->_modulo;
        }

        public function getControlador() {
            return $this->_controlador;
        }

        public function getMetodo() {
            return $this->_metodo;
        }

        public function getArgs() {
            return $this->_argumentos;
        }
    }
?>