<?php

namespace Src\Application\Shared;

use Src\Application\Shared\MiddlewareInterface;

/**
 * Middleware pipeline for processing requests
 */
class MiddlewarePipeline
{
    private array $middlewares = [];
    private $handler;

    /**
     * Add middleware to pipeline
     *
     * @param MiddlewareInterface $middleware
     * @return self
     */
    public function add(MiddlewareInterface $middleware): self
    {
        $this->middlewares[] = $middleware;
        return $this;
    }

    /**
     * Set the final handler
     *
     * @param callable $handler
     * @return self
     */
    public function then(callable $handler): self
    {
        $this->handler = $handler;
        return $this;
    }

    /**
     * Process the request through the pipeline
     *
     * @param mixed $request
     * @return mixed
     */
    public function process($request)
    {
        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            function ($next, MiddlewareInterface $middleware) {
                return function ($request) use ($middleware, $next) {
                    return $middleware->handle($request, $next);
                };
            },
            $this->handler
        );

        return $pipeline($request);
    }
}