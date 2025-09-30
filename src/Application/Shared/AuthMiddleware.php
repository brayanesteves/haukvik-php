<?php

namespace Src\Application\Shared;

use Src\Application\Shared\MiddlewareInterface;

/**
 * Authentication middleware
 * Checks if user is logged in
 */
class AuthMiddleware implements MiddlewareInterface
{
    /**
     * Process authentication check
     *
     * @param mixed $request
     * @param callable $next
     * @return mixed
     */
    public function handle($request, callable $next)
    {
        // Check if user is authenticated (session-based)
        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
            // Redirect to login or return error
            if ($this->isApiRequest($request)) {
                return $this->jsonResponse(['error' => 'Unauthorized'], 401);
            } else {
                header('Location: ' . BASE_URL . 'usuarios/login');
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