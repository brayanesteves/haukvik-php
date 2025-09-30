<?php

require_once 'modules/usuarios/Application/DTO/UsuarioResponse.php';

/**
 * ViewModel for menu rendering.
 * Generates menu items based on user authentication and permissions.
 */
class MenuViewModel
{
    private array $menuItems;
    private bool $isAuthenticated;
    private ?UsuarioResponse $user;

    public function __construct(?UsuarioResponse $user = null)
    {
        if ($user === null && Session::get('autenticado')) {
            // TODO: Get user from service if needed
            $this->user = null; // For now
        } else {
            $this->user = $user;
        }
        $this->isAuthenticated = (bool) Session::get('autenticado');
        $this->buildMenu();
    }

    private function buildMenu(): void
    {
        $this->menuItems = [
            [
                'id' => 'inicio',
                'titulo' => 'Inicio',
                'enlace' => BASE_URL,
                'icon' => 'icon-home',
            ],
            [
                'id' => 'post',
                'titulo' => 'Post',
                'enlace' => BASE_URL . 'post',
                'icon' => 'icon-flag',
            ],
            [
                'id' => 'hola',
                'titulo' => 'Hola',
                'enlace' => BASE_URL . 'hola',
                'icon' => '',
            ],
        ];

        if ($this->isAuthenticated) {
            $this->menuItems[] = [
                'id' => 'login',
                'titulo' => 'Cerrar Sesión',
                'enlace' => BASE_URL . 'login/cerrar',
                'icon' => '',
            ];

            // Add user-specific items if needed
            if ($this->user && $this->user->rolId == 1) { // Assuming 1 is admin
                $this->menuItems[] = [
                    'id' => 'usuarios',
                    'titulo' => 'Usuarios',
                    'enlace' => BASE_URL . 'usuarios',
                    'icon' => 'icon-user',
                ];
                $this->menuItems[] = [
                    'id' => 'acl',
                    'titulo' => 'Listas de control de acceso',
                    'enlace' => BASE_URL . 'acl',
                    'icon' => 'icon-list-alt',
                ];
            }
        } else {
            $this->menuItems[] = [
                'id' => 'login',
                'titulo' => 'Iniciar Sesión',
                'enlace' => BASE_URL . 'login',
                'icon' => '',
            ];
            $this->menuItems[] = [
                'id' => 'registro',
                'titulo' => 'Registro',
                'enlace' => BASE_URL . 'registro',
                'icon' => 'icon-book',
            ];
        }
    }

    public function getMenuItems(): array
    {
        return $this->menuItems;
    }

    public function isAuthenticated(): bool
    {
        return $this->isAuthenticated;
    }

    public function getUser(): ?UsuarioResponse
    {
        return $this->user;
    }
}