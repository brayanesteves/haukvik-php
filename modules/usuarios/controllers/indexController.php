<?php
require_once 'modules/usuarios/controllers/BaseController.php';
require_once 'modules/usuarios/Application/DTO/UsuarioResponse.php';

class indexController extends BaseController {

    public function index() {
        return $this->executeWithMiddleware(function() {
            $usuarios = $this->usuarioService->getAll();
            $this->_view->assign("titulo", 'Usuarios');
            $this->_view->setJs(array('main'));
            $this->_view->assign("usuarios", $usuarios);
            $this->_view->renderizar('index');
            return $this->responseFormatter->format(null);
        }, [
            new \Src\Application\Shared\AuthMiddleware(),
            new \Src\Application\Shared\AuthorizeMiddleware('usuarios_view')
        ]);
    }

    // TODO: Implement permissions management in UsuarioService to remove legacy model calls
    // public function permisos($usuarioID) { ... }
    }
?>