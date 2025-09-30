<?php
require_once 'modules/usuarios/controllers/BaseController.php';
require_once 'modules/usuarios/Application/DTO/LoginRequest.php';
require_once 'src/Application/Shared/RequestValidator.php';

class loginController extends BaseController {

    public function index() {
        return $this->executeWithMiddleware(function() {
            if(Session::get('autenticado')) {
                $this->redireccionar();
            }

            $this->_view->titulo = 'Iniciar Sesión';

            if($this->getInt('enviar') == 1) {
                $this->_view->datos = $_POST;

                // Use validator
                $validator = new \Src\Application\Shared\RequestValidator();
                $validator->rules = [
                    'usuario' => ['required' => true, 'type' => 'string', 'min_length' => 1],
                    'pass' => ['required' => true, 'type' => 'string', 'min_length' => 1]
                ];

                try {
                    $validator->validate($_POST);
                    $loginRequest = new LoginRequest($this->getAlphaNum('usuario'), $this->getSql('pass'));
                    $usuarioResponse = $this->usuarioService->login($loginRequest);

                    Session::set('autenticado', true);
                    Session::set('id_usuario', $usuarioResponse->id);
                    Session::set('usuario', $usuarioResponse->email);
                    Session::set('level', $usuarioResponse->rolId);
                    Session::set('tiempo', time());

                    $this->redireccionar();
                } catch (\Src\Application\Shared\Exception\ValidationException $e) {
                    $this->_view->_error = 'Usuario y/o password incorrectos.';
                    $this->_view->renderizar('index', 'login');
                    return $this->responseFormatter->format(null);
                }
            }

            $this->_view->renderizar('index', 'login');
            return $this->responseFormatter->format(null);
        });
    }

    public function cerrar() {
        return $this->executeWithMiddleware(function() {
            Session::destroy(array('autenticado', 'id_usuario', 'usuario', 'level', 'tiempo'));
            $this->redireccionar('login');
            return $this->responseFormatter->format(null);
        }, [
            new \Src\Application\Shared\AuthMiddleware()
        ]);
    }
    }
?>