<?php

require_once 'application/Bootstrap.php';
require_once 'src/Application/Shared/MiddlewarePipeline.php';
require_once 'src/Application/Shared/AuthMiddleware.php';
require_once 'src/Application/Shared/AuthorizeMiddleware.php';
require_once 'src/Application/Shared/ResponseFormatter.php';
require_once 'src/Application/Shared/ErrorHandler.php';

/**
 * Base controller for usuarios module with dependency injection support.
 * Provides common functionality and service injection for hexagonal architecture.
 */
abstract class BaseController extends Controller
{
    protected $usuarioService;
    protected $middlewarePipeline;
    protected $responseFormatter;
    protected $errorHandler;

    public function __construct()
    {
        parent::__construct();

        // Get services from DI container
        $this->usuarioService = Bootstrap::getService('UsuarioService');
        $this->responseFormatter = \Src\Application\Shared\ResponseFormatter::getFormatter();
        $this->errorHandler = new \Src\Application\Shared\ErrorHandler(
            Bootstrap::getService('Logger'),
            $this->responseFormatter
        );

        // Initialize middleware pipeline
        $this->middlewarePipeline = new \Src\Application\Shared\MiddlewarePipeline();
    }

    /**
     * Execute action with middleware pipeline
     *
     * @param callable $action
     * @param array $middlewares
     * @return mixed
     */
    protected function executeWithMiddleware(callable $action, array $middlewares = [])
    {
        foreach ($middlewares as $middleware) {
            $this->middlewarePipeline->add($middleware);
        }

        return $this->middlewarePipeline->then(function($request) use ($action) {
            try {
                return $action($request);
            } catch (\Throwable $e) {
                return $this->errorHandler->handle($e);
            }
        })->process($this->_request);
    }
}