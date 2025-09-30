<?php
class View {
    private $_controlador; // @Deprecated
    private $_request;
    private $_js;
    private $_acl;
    private $_rutas;
    private $_jsPlugin;
    private $_template;
    private $_item;
    private $_data;
    private $_viewModels;

    public function __construct(Request $peticion, ACL $_acl) {
        $this->_request  = $peticion;
        $this->_js       = array();
        $this->_acl      = $_acl;
        $this->_rutas    = array();
        $this->_jsPlugin = array();
        $this->_template = DEFAULT_LAYOUT;
        $this->_item     = '';
        $this->_data     = array();
        $this->_viewModels = array();

        $modulo = $this->_request->getModulo();
        $controlador = $this->_request->getControlador();

        if ($modulo) {
            $this->_rutas['view'] = ROOT . 'modules' . DS . $modulo . DS . 'views' . DS . $controlador . DS;
            $this->_rutas['js']   = BASE_URL . 'modules/' . $modulo . '/views/' . $controlador . '/assets/js/';
        } else {
            $this->_rutas['view'] = ROOT . 'views' . DS . $controlador . DS;
            $this->_rutas['js']   = BASE_URL . 'views/' . $controlador . '/js/';
        }
    }

    public function __set($name, $value) {
        $this->_data[$name] = $value;
    }

    public function __get($name) {
        if (isset($this->_data[$name])) {
            return $this->_data[$name];
        }
        return null;
    }

    public function assign($name, $value) {
        $this->_data[$name] = $value;
    }

    public function renderizar($vista, $item = false, $noLayout = false) {
        if ($item) {
            $this->_item = $item;
        }

        // Use MenuViewModel for menu generation
        require_once 'src/Framework/ViewModels/MenuViewModel.php';
        $menuViewModel = new MenuViewModel(); // TODO: Pass user if authenticated
        $menu = $menuViewModel->getMenuItems();

        $js = array();
        if (count($this->_js)) {
            $js = $this->_js;
        }

        $_layoutParams = array(
            'ruta_css'   => BASE_URL . 'views/layout/' . $this->_template . '/css/',
            'ruta_img'   => BASE_URL . 'views/layout/' . $this->_template . '/img/',
            'ruta_js'    => BASE_URL . 'views/layout/' . $this->_template . '/js/',
            'menu'       => $menu,
            'item'       => $this->_item,
            'js'         => $js,
            'root'       => BASE_URL,
            'js_plugin'  => $this->_jsPlugin,
            'configs'    => array(
                'app_name'    => APP_NAME,
                'app_slogan'  => APP_SLOGAN,
                'app_company' => APP_COMPANY,
            ),
        );

        $rutaView = $this->_rutas['view'] . $vista . '.phtml';

        if (is_readable($rutaView)) {
            if ($noLayout) {
                extract($this->_data);
                $_layoutParams['_acl'] = $this->_acl;
                $_layoutParams['widgets'] = $this->getWidgets();
                extract($_layoutParams);
                include $rutaView;
                exit;
            }
            $this->_data['_contenido'] = $rutaView;
        } else {
            $this->_data['_error'] = $this->renderError('vista', 'Error de vista.');
        }

        $this->_data['widgets'] = $this->getWidgets();
        $this->_data['_acl'] = $this->_acl;
        $this->_data['_layoutParams'] = $_layoutParams;

        if (is_readable($rutaView)) {
            extract($this->_data);
            include_once ROOT . 'views' . DS . 'layout' . DS . DEFAULT_LAYOUT . DS . 'header.php';
            include_once $rutaView;
            include_once ROOT . 'views' . DS . 'layout' . DS . DEFAULT_LAYOUT . DS . 'footer.php';
        } else {
            $this->_data['_error'] = $this->renderError('vista', 'Error de vista.');
        }
    }

    public function setJs(array $js) {
        if (is_array($js) && count($js)) {
            for ($i = 0; $i < count($js); $i++) {
                $this->_js[] = $this->_rutas['js'] . $js[$i] . '.js';
            }
        } else {
            $this->_data['_error'] = $this->renderError('js', 'Error de js.');
        }
    }

    public function setJsPlugin(array $js) {
        if (is_array($js) && count($js)) {
            for ($i = 0; $i < count($js); $i++) {
                $this->_jsPlugin[] = BASE_URL . 'public/js/' . $js[$i] . '.js';
            }
        } else {
            $this->_data['_error'] = $this->renderError('js', 'Error de js Plugin.');
        }
    }

    public function setTemplate($template) {
        $this->_template = (string) $template;
    }

    public function setViewModel($key, $viewModel) {
        $this->_viewModels[$key] = $viewModel;
    }

    public function getViewModel($key) {
        return isset($this->_viewModels[$key]) ? $this->_viewModels[$key] : null;
    }

    public function widget($widget, $method, $options = array()) {
        if (!is_array($options)) {
            $options = array($options);
        }

        $widgetPath = ROOT . 'widgets' . DS . $widget . '.php';
        if (is_readable($widgetPath)) {
            include_once $widgetPath;
            $widgetClass = $widget . 'Widget';

            if (!class_exists($widgetClass)) {
                $this->_data['_error'] = $this->renderError('widget', 'Error de clase de widget: ' . $widgetClass);
            }

            $widgetInstance = new $widgetClass();
            if (is_callable(array($widgetInstance, $method))) {
                if (count($options)) {
                    return call_user_func_array(array($widgetInstance, $method), $options);
                } else {
                    return call_user_func(array($widgetInstance, $method));
                }
            }
            $this->_data['_error'] = $this->renderError('widget', 'Error de metodo de widget: ' . $method);
        }

        $this->_data['_error'] = $this->renderError('widget', 'Error de widget: ' . $widgetPath);
    }

    public function getLayoutPositions() {
        $configPath = ROOT . 'views' . DS . 'layout' . DS . $this->_template . DS . 'configs.php';
        if (is_readable($configPath)) {
            include_once $configPath;
            return get_layout_positions();
        }
        $this->_data['_error'] = $this->renderError('general', 'Error de configuracion de layout.');
    }

    public function getWidgets() {
        $widgets = array(
            'menu-sidebar' => array(
                'config'  => $this->widget('menu', 'getConfig'),
                'content' => array('menu', 'menu', array()), // Define widget, method, and options
            ),
        );

        $positions = $this->getLayoutPositions();
        $keys = array_keys($widgets);

        foreach ($keys as $k) {
            if (isset($positions[$widgets[$k]['config']['position']])) {
                if (!isset($widgets[$k]['config']['hide']) || !in_array($this->_item, $widgets[$k]['config']['hide'])) {
                    if ($widgets[$k]['config']['show'] === 'all' || in_array($this->_item, $widgets[$k]['config']['show'])) {
                        $positions[$widgets[$k]['config']['position']][] = $this->getWidgetContent($widgets[$k]['content']);
                    }
                }
            }
        }
        return $positions;
    }

    private function renderError($type, $message) {
        $error_message = $message;
        $_layoutParams = array(
            'ruta_css'   => BASE_URL . 'views/layout/error/css/',
            'ruta_img'   => BASE_URL . 'views/layout/error/img/',
            'ruta_js'    => BASE_URL . 'views/layout/error/js/',
            'menu'       => array(),
            'item'       => '',
            'js'         => array(BASE_URL . 'views/layout/error/js/error.js'),
            'root'       => BASE_URL,
            'js_plugin'  => array(),
            'configs'    => array(
                'app_name'    => APP_NAME,
                'app_slogan'  => APP_SLOGAN,
                'app_company' => APP_COMPANY,
            ),
        );
        ob_start();
        extract(array('error_message' => $error_message, '_layoutParams' => $_layoutParams));
        include ROOT . 'views/layout/error/template.phtml';
        $content = ob_get_clean();
        return $content;
    }

    public function getWidgetContent(array $content) {
        if (!isset($content[0]) || empty($content[1])) {
            $this->_data['_error'] = $this->renderError('widget', 'Error de contenido de widget.');
        }

        // Pass options as-is without overwriting
        $options = isset($content[2]) ? $content[2] : array();
        return $this->widget($content[0], $content[1], $options);
    }
}
?>