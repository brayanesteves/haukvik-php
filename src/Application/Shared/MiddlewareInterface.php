<?php

namespace Src\Application\Shared;

/**
 * Middleware interface for request processing pipeline
 */
interface MiddlewareInterface
{
    /**
     * Process the request through middleware
     *
     * @param mixed $request The request object
     * @param callable $next The next middleware in the pipeline
     * @return mixed The response
     */
    public function handle($request, callable $next);
}