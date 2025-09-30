<?php
require_once 'modules/usuarios/controllers/BaseController.php';
require_once 'modules/usuarios/Application/DTO/CreateUsuarioRequest.php';

class registroController extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->_view->setTemplate('test');
    }

    public function index() {
        return $this->executeWithMiddleware(function() {
            if(Session::get('autenticado')) {
                $this->redireccionar();
            }

            $this->_view->titulo = 'Registro';

            if($this->getInt('enviar') == 1) {
                $this->_view->datos = $_POST;

                // Use validator
                $validator = new \Src\Application\Shared\RequestValidator();
                $validator->rules = [
                    'nombre' => ['required' => true, 'type' => 'string', 'min_length' => 1],
                    'usuario' => ['required' => true, 'type' => 'string', 'min_length' => 1],
                    'email' => ['required' => true, 'type' => 'email'],
                    'pass' => ['required' => true, 'type' => 'string', 'min_length' => 8],
                    'confirmar' => ['required' => true, 'type' => 'string']
                ];

                try {
                    $validator->validate($_POST);

                    if($this->getPostParam('pass') != $this->getPostParam('confirmar')) {
                        throw new \Src\Application\Shared\Exception\ValidationException(['confirmar' => ['Passwords do not match']]);
                    }

                    $createRequest = new CreateUsuarioRequest(
                        $this->getPostParam('email'),
                        $this->getSql('pass'),
                        $this->getSql('nombre'),
                        '' // apellido not in form
                    );
                    $usuarioResponse = $this->usuarioService->register($createRequest);

                    // Send email (keep existing logic for now)
                    $this->getLibrary('phpmailer/version/5.1/class.phpmailer');
                    $mail = new PHPMailer();

                    $mail->From = 'www.mvc.dlancedu.com';
                    $mail->FromName = 'Tutorial MVC';
                    $mail->Subject = 'Activacion de cuenta de usuario';
                    $mail->Body = 'Hola <strong>' . $this->getSql('nombre') . '</strong>' . '<p>Se ha registrado en www.mvc.delancedu.com para activar su cuenta haga clic sobre el siguiente enlace:<br/><a href="' . BASE_URL . 'registro/activar/' . $usuarioResponse->id . '/codigo">' . BASE_URL . 'registro/activar/' . $usuarioResponse->id . '/codigo</a></p>';
                    $mail->AltBody = 'Su servidor de correo no soporta HTML.';
                    $mail->AddAddress($this->getPostParam('email'));
                    $mail->Send();

                    $this->_view->datos = false;
                    $this->_view->_mensaje = 'Registro completado, revise su email para activar su cuenta.';
                } catch (\Src\Application\Shared\Exception\ValidationException $e) {
                    $this->_view->_error = 'Error en los datos proporcionados.';
                    $this->_view->renderizar('index', 'registro');
                    return $this->responseFormatter->format(null);
                }
            }

            $this->_view->renderizar('index', 'registro');
            return $this->responseFormatter->format(null);
        });
    }

    public function activar($id, $codigo) {
        // TODO: Implement activation in UsuarioService to remove legacy model calls
        // For now, keeping legacy implementation
        if(!$this->filtrarInt($id) || !$this->filtrarInt($codigo)) {
            $this->_view->_error = 'Esta cuenta no existe.';
            $this->_view->renderizar('activar', 'registro');
            exit;
        }

        $row = $this->_registro->getUsuario($this->filtrarInt($id), $this->filtrarInt($codigo));

        if(!$row) {
            $this->_view->_error = 'Esta cuenta no existe.';
            $this->_view->renderizar('activar', 'registro');
            exit;
        }

        if($row['estado'] == 1) {
            $this->_view->_error = 'Esta cuenta ya ha sido activada.';
            $this->_view->renderizar('activar', 'registro');
            exit;
        }

        $this->_registro->activarUsuario($this->filtrarInt($id), $this->filtrarInt($codigo));

        $row = $this->_registro->getUsuario($this->filtrarInt($id), $this->filtrarInt($codigo));

        if($row['estado'] == 0) {
            $this->_view->_error = 'Error al activar la cuenta, por favor intente mas tarde.';
            $this->_view->renderizar('activar', 'registro');
            exit;
        }

        $this->_view->_mensaje = 'Su cuenta ha sido activada.';
        $this->_view->renderizar('activar', 'registro');
    }
    }
?>