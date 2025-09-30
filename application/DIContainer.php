<?php
require_once 'src/Application/Shared/ErrorRenderer.php';

/**
 * Simple Dependency Injection Container
 */
class DIContainer
{
    private static $instance = null;
    private $services = [];
    private $singletons = [];

    private function __construct() {}

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function register(string $name, callable $factory, bool $singleton = false): void
    {
        $this->services[$name] = ['factory' => $factory, 'singleton' => $singleton];
    }

    public function get(string $name)
    {
        if (!isset($this->services[$name])) {
            echo \Src\Application\Shared\ErrorRenderer::render("Service '$name' not registered", 'dicontainer'); exit;
        }

        if ($this->services[$name]['singleton']) {
            if (!isset($this->singletons[$name])) {
                $this->singletons[$name] = call_user_func($this->services[$name]['factory'], $this);
            }
            return $this->singletons[$name];
        }

        return call_user_func($this->services[$name]['factory'], $this);
    }

    public function has(string $name): bool
    {
        return isset($this->services[$name]);
    }

}