<?php

namespace Src\Application\Shared;

class ErrorRenderer
{
    public static function render(string $message, string $view, bool $useLayout = false): string
    {
        $error_message = $message;
        
        if ($useLayout) {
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
            return ob_get_clean();
        } else {
            ob_start();
            include "views/error/$view.phtml";
            return ob_get_clean();
        }
    }
}