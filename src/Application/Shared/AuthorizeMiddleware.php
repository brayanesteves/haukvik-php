<?php

namespace Src\Application\Shared;

use Src\Application\Shared\MiddlewareInterface;

/**
 * Authorization middleware
 * Checks if user has required permissions
 */
class AuthorizeMiddleware implements MiddlewareInterface
{
    private string $permission;

    public function __construct(string $permission)
    {
        $this->permission = $permission;
    }

    /**
     * Process authorization check
     *
     * @param mixed $request
     * @param callable $next
     * @return mixed
     */
    public function handle($request, callable $next)
    {
        // Get ACL instance (assuming it's in registry)
        $registry = \Registry::getInstancia();
        $acl = $registry->_acl;

        if (!$acl->permiso($this->permission)) {
            if ($this->isApiRequest($request)) {
                return $this->jsonResponse(['error' => 'Forbidden'], 403);
            } else {
                header('location: ' . BASE_URL . 'error/access/5050');
                exit;
            }
        }

        return $next($request);
    }

    /**
     * Check if request is API request
     *
     * @param mixed $request
     * @return bool
     */
    private function isApiRequest($request): bool
    {
        return isset($_SERVER['HTTP_ACCEPT']) &&
               strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
    }

    /**
     * Return JSON response
     *
     * @param array $data
     * @param int $statusCode
     * @return string
     */
    private function jsonResponse(array $data, int $statusCode = 200): string
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }
}