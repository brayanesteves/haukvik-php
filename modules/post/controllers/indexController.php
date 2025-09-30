<?php
require_once 'modules/post/controllers/BaseController.php';
require_once 'modules/post/Application/DTO/CreatePostRequest.php';
require_once 'modules/post/Application/DTO/GetPostRequest.php';
require_once 'modules/post/Application/DTO/UpdatePostRequest.php';

class indexController extends BaseController {
    // Note: BaseController initializes $this->postService, $this->responseFormatter and middleware support
    protected $_post;

    public function index($pagina = false) {
        return $this->executeWithMiddleware(function() use ($pagina) {
            if(!$this->filtrarInt($pagina)) {
                $page = false;
            } else {
                $page = (int) $pagina;
            }

            $this->getLibrary('dlancedu-paginator-library-php-modify-framework-mvc/paginador');
            $paginador = new Paginador();

            // Get posts from service and convert to view format
            $postsResponse = $this->postService->getAll();
            error_log("DEBUG: Posts response count: " . count($postsResponse));

            $posts = array_map(function($post) {
                return [
                    'id' => $post->id,
                    'titulo' => $post->title,
                    'cuerpo' => $post->content,
                    'imagen' => $post->image
                ];
            }, $postsResponse);
            error_log("DEBUG: Mapped posts count: " . count($posts));

            $paginatedPosts = $paginador->paginar($posts, $page);
            $this->_view->assign("posts", $paginatedPosts);
            error_log("DEBUG: Assigned posts count: " . count($paginatedPosts));
            $this->_view->assign("paginacion", $paginador->getView('prueba', 'post/index'));
            $this->_view->assign("titulo", 'Portada');
            $this->_view->setJs(array('main'));
            $this->_view->renderizar('index');
            return $this->responseFormatter->format(null);
        }, [
            new \Src\Application\Shared\AuthMiddleware(),
            new \Src\Application\Shared\AuthorizeMiddleware('post_view')
        ]);
    }

    public function paginadorprueba($pagina = false) {

        /*if(!$this->filtrarInt($pagina)) {
            $pagina = false;
        } else {
            $pagina = (int) $pagina;
        }*/

        require_once ROOT . 'modules' . DS . 'post' . DS . 'models' . DS . 'indexModel.php';
        $this->_post = new PostModel();

        $this->getLibrary('dlancedu-paginator-library-php-modify-framework-mvc/paginador');
        $paginador = new Paginador();

        $ajaxModel = $this->loadModel('ajax');
        $this->_view->setJs(array('paginacion_ajax'));
        $this->_view->assign("paises", $ajaxModel->getPaises());
        $this->_view->assign("posts", $paginador->paginar($this->_post->getPruebaN1()));
        $this->_view->assign("paginacion", $paginador->getView('paginacion_ajax'));
        $this->_view->assign("titulo", 'Portada');
        $this->_view->renderizar('prueba');
    }

    public function insertarpostsmock() {
        $postModel = $this->loadModel('post');
        for($i = 0; $i < 300; $i++) {
            $postModel->insertarPost('Titulo ' . $i, 'Cuerpo ' . $i);
        }
    }

    public function pruebaAjax() {
        $pagina = $this->getInt('pagina');
        $nombre = $this->getSql('nombre');
        $pais = $this->getInt('pais');
        $ciudad = $this->getInt('ciudad');
        $registros = $this->getInt('registros');
        $condicion = "";

        if($nombre) {
            $condicion = " AND `nombre` LIKE '%$nombre%' ";
        }

        if($pais) {
            $condicion .= " AND `id_pais` = $pais ";
        }

        if($ciudad) {
            $condicion .= " AND `id_ciudad` = $ciudad ";
        }

        $this->getLibrary('dlancedu-paginator-library-php-modify-framework-mvc/paginador');         
        $paginador = new Paginador();

        $this->_view->setJs(array('paginacion_ajax'));
        $this->_view->assign("posts", $paginador->paginar($this->_post->getPruebaN1($condicion), $pagina, $registros));
        $this->_view->assign("paginacion", $paginador->getView('paginacion_ajax'));
        /**
         * [ENGLISH]
         * ===============
         * [SPANISH]
         * Viene de '\views\post\assets\ajax\prueba.tpl'
         */
        $this->_view->renderizar('ajax/prueba', false, true);
    }

    public function nuevo() {

        Session::accesoEstricto(array('usuario'));
        $this->_acl->acceso('nuevo_post');

        $this->_view->assign("titulo", 'Nuevo Post');
        $this->_view->setJsPlugin(array('jquery.validate'));
        $this->_view->setJs(array('nuevo'));

        if($this->getInt('guardar') == 1) {

            $this->_view->datos = $_POST;

            if(!$this->getTexto('titulo')) {
                $this->_view->_error = 'Debe introducir el titulo del post';
                $this->_view->renderizar('nuevo', 'modules/post');
                exit;
            }

            if(!$this->getTexto('cuerpo')) {
                $this->_view->_error = 'Debe introducir el cuerpo del post';
                $this->_view->renderizar('nuevo', 'modules/post');
                exit;
            }

            $imagen = '';
            if(isset($_FILES['imagen']['name'])) {
                $this->getLibrary('class.uploader' . DS . 'version' . DS . '0.31' . DS . 'class.upload');
                $ruta = ROOT . 'public' . DS . 'img' . DS . 'post' . DS;
                $upload = new Upload($_FILES['imagen']);
                $upload->allowed = array('image/*');
                $upload->file_new_name_body = 'upl_' . uniqid();
                $upload->process($ruta);

                if($upload->processed) {
                    $imagen = $upload->file_dst_name;
                    $thumb = new Upload($upload->file_dst_pathname);
                    $thumb->image_resize = true;
                    $thumb->image_x = 100;
                    $thumb->image_y = 70;
                    $thumb->file_name_body_pre = 'thumb_';
                    $thumb->process($ruta . 'thumb' . DS);
                } else {
                    $this->_view->assign('_error', $upload->error);
                    $this->_view->renderizar('nuevo');
                    exit;
                }
                
            }

            try {
                $createRequest = new CreatePostRequest(
                    $this->getPostParam('titulo'),
                    $this->getPostParam('cuerpo'),
                    //$imagen,
                    'imagen.png'
                );
                $this->postService->create($createRequest);
                $this->redireccionar('post');
            } catch (Exception $e) {
                $this->_view->_error = 'Error creating post: ' . $e->getMessage();
                $this->_view->renderizar('nuevo');
                exit;
            }
        }
        $this->_view->renderizar('nuevo');
    }

    public function editar($id) {
        $this->_acl->acceso('editar_post');
        if(!$this->filtrarInt($id)) {
            $this->redireccionar('post');
        }

        try {
            $getRequest = new GetPostRequest($this->filtrarInt($id));
            $post = $this->postService->getById($getRequest);
        } catch (Exception $e) {
            $this->_view->_error = 'Error creating post: ' . $e->getMessage();
            $this->redireccionar('post');
        }

        $this->_view->assign("titulo", 'Editar Post');
        $this->_view->setJs(array('nuevo'));

        if($this->getInt('guardar') == 1) {

            $this->_view->datos = $_POST;

            if(!$this->getTexto('titulo')) {
                $this->_view->assign("_error", 'Debe introducir el titulo del post');
                $this->_view->renderizar('editar');
                exit;
            }

            if(!$this->getTexto('cuerpo')) {
                $this->_view->assign("_error", 'Debe introducir el cuerpo del post');
                $this->_view->renderizar('editar');
                exit;
            }

            try {
                $updateRequest = new UpdatePostRequest(
                    $this->filtrarInt($id),
                    $this->getTexto('titulo'),
                    $this->getTexto('cuerpo')
                );
                $this->postService->update($updateRequest);
                $this->redireccionar('post');
            } catch (Exception $e) {
                $this->_view->_error = 'Error updating post: ' . $e;
                $this->_view->renderizar('editar');
                exit;
            }
        }

        $this->_view->datos = [
            'id' => $post->id,
            'titulo' => $post->title,
            'cuerpo' => $post->content,
            'imagen' => $post->image
        ];
        $this->_view->renderizar('editar');
    }

    public function view($id) {
        if(!$this->filtrarInt($id)) {
            $this->redireccionar('post');
        }

        try {
            $getRequest = new GetPostRequest($this->filtrarInt($id));
            $post = $this->postService->getById($getRequest);
        } catch (Exception $e) {
            $this->redireccionar('post');
        }

        $this->_view->assign("titulo", 'Ver Post');
        $this->_view->assign("post", [
            'id' => $post->id,
            'titulo' => $post->title,
            'cuerpo' => $post->content,
            'imagen' => $post->image
        ]);
        $this->_view->renderizar('view');
    }

    public function eliminar($id) {
        $this->_acl->acceso('eliminar_post');

        Session::acceso('admin');

        if(!$this->filtrarInt($id)) {
            $this->redireccionar('post');
        }

        try {
            $this->postService->deleteById($this->filtrarInt($id));
        } catch (Exception $e) {
            // Post not found, redirect anyway
        }

        $this->redireccionar('post');
    }

    public function test() {
        // For test, use mock data or first post
        try {
            $posts = $this->postService->getAll();
            $mockPost = !empty($posts) ? $posts[0] : null;
            $this->_view->assign("posts", $mockPost ? [
                'id' => $mockPost->id,
                'titulo' => $mockPost->title,
                'cuerpo' => $mockPost->content
            ] : []);
        } catch (Exception $e) {
            $this->_view->assign("posts", []);
        }
        $this->_view->assign("titulo", '[Test] Portada');
        $this->_view->renderizar('test');
    }

    public function nuevotest() {
        $this->_view->assign("titulo", 'Nuevo Post');
        $this->_view->setJs(array('nuevotest'));
        $this->_view->assign("prueba", $this->getTexto('titulo'));
        $this->_view->assign("prueba_getInt", $this->getInt('guardar'));
        $this->_view->renderizar('nuevotest', '', true);
    }
}