<?php
require_once 'src/Application/Shared/ErrorRenderer.php';
    abstract class Widget {

        protected function loadModel($model) {
            if(is_readable(ROOT . 'widgets' . DS . 'models' . DS . $model . '.php')) {
                include_once ROOT . 'widgets' . DS . 'models' . DS . $model . '.php';
                $modelClass = $model . 'ModelWidget';

                if(class_exists($modelClass)) {
                    return new $modelClass;
                } else {
                    echo \Src\Application\Shared\ErrorRenderer::render('Error de modelo.', 'widget'); exit;
                }
            }
            echo \Src\Application\Shared\ErrorRenderer::render('Error de modelo de widget.', 'widget'); exit;
        }

        protected function render($view, $data = array(), $ext = 'phtml') {
            if(is_readable(ROOT . 'widgets' . DS . 'views' . DS . $view . '.' . $ext)) {
                ob_start();
                extract($data);
                include ROOT . 'widgets' . DS . 'views' . DS . $view . '.' . $ext;
                $content = ob_get_contents();
                ob_end_clean();
                
                return $content;
            }
            echo \Src\Application\Shared\ErrorRenderer::render('Error de vista de widget.', 'widget'); exit;
        }

    }
?>