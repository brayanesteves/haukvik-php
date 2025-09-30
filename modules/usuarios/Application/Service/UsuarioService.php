<?php

require_once 'modules/usuarios/Application/Service/BaseApplicationService.php';
require_once 'modules/usuarios/Domain/Repository/UsuarioRepository.php';
require_once 'modules/usuarios/Domain/Repository/RolRepository.php';
require_once 'modules/usuarios/Application/DTO/CreateUsuarioRequest.php';
require_once 'modules/usuarios/Application/DTO/LoginRequest.php';
require_once 'modules/usuarios/Application/DTO/GetUsuarioRequest.php';
require_once 'modules/usuarios/Application/DTO/UpdateUsuarioRequest.php';
require_once 'modules/usuarios/Application/DTO/ChangePasswordRequest.php';
require_once 'modules/usuarios/Application/DTO/UsuarioResponse.php';
require_once 'modules/usuarios/Domain/Entity/Usuario.php';
require_once 'modules/usuarios/Domain/Entity/Rol.php';
require_once 'modules/usuarios/Domain/ValueObject/Email.php';
require_once 'modules/usuarios/Domain/ValueObject/Password.php';
require_once 'src/Application/Shared/Exception/ValidationException.php';
require_once 'src/Application/Shared/Exception/ServiceException.php';

use Modules\Usuarios\Domain\Repository\UsuarioRepository;
use Modules\Usuarios\Domain\Repository\RolRepository;

/**
 * Application Service for handling user-related operations.
 * Orchestrates business logic for user registration, authentication, profile management, and updates.
 * Maintains separation of concerns by delegating data access to repositories and domain logic to entities.
 */
class UsuarioService extends BaseApplicationService
{
    private UsuarioRepository $usuarioRepository;
    private RolRepository $rolRepository;

    public function __construct(UsuarioRepository $usuarioRepository, RolRepository $rolRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
        $this->rolRepository = $rolRepository;
    }

    /**
     * Registers a new user.
     * Validates input data, ensures email uniqueness, validates role existence.
     * Creates and saves the new user entity within a transaction.
     *
     * @param CreateUsuarioRequest $request The registration request data
     * @return UsuarioResponse The created user data
     * @throws ValidationException If validation fails
     * @throws ServiceException If service operation fails
     */
    public function register(CreateUsuarioRequest $request): UsuarioResponse
    {
        $this->log('info', 'Starting user registration', ['email' => $request->email]);

        // Validate request data
        $this->validateCreateUsuarioRequest($request);

        return $this->executeInTransaction(function() use ($request) {
            try {
                // Check if email already exists
                $existingUser = $this->usuarioRepository->findByEmail($request->email);
                if ($existingUser !== null) {
                    $this->log('warning', 'Registration failed: email already exists', ['email' => $request->email]);
                    throw new ValidationException(['email' => ['Email already in use']]);
                }

                // Validate role exists
                $rol = $this->rolRepository->findById($request->rolId);
                if ($rol === null) {
                    $this->log('warning', 'Registration failed: invalid role', ['roleId' => $request->rolId]);
                    throw new ValidationException(['rolId' => ['Invalid role ID']]);
                }

                // Create domain objects (value objects handle their own validation)
                $email = new Email($request->email);
                $password = new Password($request->password);

                // Create user entity
                $usuario = new Usuario(
                    null, // ID will be set by repository on save
                    $email,
                    $password,
                    $request->nombre,
                    $request->apellido,
                    $request->rolId
                );

                // Save user
                $this->usuarioRepository->save($usuario);

                $this->log('info', 'User registered successfully', ['userId' => $usuario->getId(), 'email' => $request->email]);

                // Return response DTO
                return new UsuarioResponse(
                    $usuario->getId(),
                    $usuario->getEmail()->getValue(),
                    $usuario->getNombre(),
                    $usuario->getApellido(),
                    $usuario->getRolId()
                );
            } catch (ValidationException $e) {
                throw $e; // Re-throw validation exceptions
            } catch (Exception $e) {
                $this->log('error', 'Registration failed with unexpected error', [
                    'email' => $request->email,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to register user', [], 0, $e);
            }
        });
    }

    /**
     * Authenticates a user with email and password.
     * Verifies credentials and returns user data if successful.
     *
     * @param LoginRequest $request The login request data
     * @return UsuarioResponse The authenticated user data
     * @throws ValidationException If credentials are invalid
     * @throws ServiceException If service operation fails
     */
    public function login(LoginRequest $request): UsuarioResponse
    {
        $this->log('info', 'User login attempt', ['email' => $request->email]);

        // Validate request
        $this->validateLoginRequest($request);

        try {
            // Find user by email
            $usuario = $this->usuarioRepository->findByEmail($request->email);
            if ($usuario === null) {
                $this->log('warning', 'Login failed: user not found', ['email' => $request->email]);
                throw new ValidationException(['credentials' => ['Invalid email or password']]);
            }

            // Verify password
            if (!$usuario->getPassword()->verify($request->password)) {
                $this->log('warning', 'Login failed: invalid password', ['email' => $request->email]);
                throw new ValidationException(['credentials' => ['Invalid email or password']]);
            }

            $this->log('info', 'User logged in successfully', ['userId' => $usuario->getId(), 'email' => $request->email]);

            // Return response DTO
            return new UsuarioResponse(
                $usuario->getId(),
                $usuario->getEmail()->getValue(),
                $usuario->getNombre(),
                $usuario->getApellido(),
                $usuario->getRolId()
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->log('error', 'Login failed with unexpected error', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            throw new ServiceException('Login operation failed', [], 0, $e);
        }
    }

    /**
     * Retrieves user profile by ID.
     *
     * @param GetUsuarioRequest $request The request containing user ID
     * @return UsuarioResponse The user profile data
     * @throws ValidationException If user not found
     * @throws ServiceException If service operation fails
     */
    public function getProfile(GetUsuarioRequest $request): UsuarioResponse
    {
        $this->log('info', 'Retrieving user profile', ['userId' => $request->id]);

        try {
            $usuario = $this->usuarioRepository->findById($request->id);
            if ($usuario === null) {
                $this->log('warning', 'Profile retrieval failed: user not found', ['userId' => $request->id]);
                throw new ValidationException(['id' => ['User not found']]);
            }

            $this->log('info', 'User profile retrieved successfully', ['userId' => $request->id]);

            return new UsuarioResponse(
                $usuario->getId(),
                $usuario->getEmail()->getValue(),
                $usuario->getNombre(),
                $usuario->getApellido(),
                $usuario->getRolId()
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->log('error', 'Profile retrieval failed with unexpected error', [
                'userId' => $request->id,
                'error' => $e->getMessage()
            ]);
            throw new ServiceException('Failed to retrieve user profile', [], 0, $e);
        }
    }

    /**
     * Updates user information.
     * Only updates provided fields, validates email uniqueness if changed.
     *
     * @param UpdateUsuarioRequest $request The update request data
     * @return UsuarioResponse The updated user data
     * @throws ValidationException If validation fails
     * @throws ServiceException If service operation fails
     */
    public function update(UpdateUsuarioRequest $request): UsuarioResponse
    {
        $this->log('info', 'Starting user update', ['userId' => $request->id]);

        // Validate request
        $this->validateUpdateUsuarioRequest($request);

        return $this->executeInTransaction(function() use ($request) {
            try {
                $usuario = $this->usuarioRepository->findById($request->id);
                if ($usuario === null) {
                    $this->log('warning', 'User update failed: user not found', ['userId' => $request->id]);
                    throw new ValidationException(['id' => ['User not found']]);
                }

                // Check email uniqueness if being updated
                if ($request->email !== null && $request->email !== $usuario->getEmail()->getValue()) {
                    $existingUser = $this->usuarioRepository->findByEmail($request->email);
                    if ($existingUser !== null) {
                        $this->log('warning', 'User update failed: email already in use', ['userId' => $request->id, 'email' => $request->email]);
                        throw new ValidationException(['email' => ['Email already in use']]);
                    }
                }

                // Validate role if being updated
                if ($request->rolId !== null) {
                    $rol = $this->rolRepository->findById($request->rolId);
                    if ($rol === null) {
                        $this->log('warning', 'User update failed: invalid role', ['userId' => $request->id, 'roleId' => $request->rolId]);
                        throw new ValidationException(['rolId' => ['Invalid role ID']]);
                    }
                }

                // Create updated user entity
                $updatedUsuario = new Usuario(
                    $usuario->getId(),
                    $request->email !== null ? new Email($request->email) : $usuario->getEmail(),
                    $request->password !== null ? new Password($request->password) : $usuario->getPassword(),
                    $request->nombre ?? $usuario->getNombre(),
                    $request->apellido ?? $usuario->getApellido(),
                    $request->rolId ?? $usuario->getRolId()
                );

                // Save updated user
                $this->usuarioRepository->save($updatedUsuario);

                $this->log('info', 'User updated successfully', ['userId' => $request->id]);

                // Return response DTO
                return new UsuarioResponse(
                    $updatedUsuario->getId(),
                    $updatedUsuario->getEmail()->getValue(),
                    $updatedUsuario->getNombre(),
                    $updatedUsuario->getApellido(),
                    $updatedUsuario->getRolId()
                );
            } catch (ValidationException $e) {
                throw $e;
            } catch (Exception $e) {
                $this->log('error', 'User update failed with unexpected error', [
                    'userId' => $request->id,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to update user', [], 0, $e);
            }
        });
    }

    /**
     * Retrieves all users.
     *
     * @return array Array of UsuarioResponse
     * @throws ServiceException If service operation fails
     */
    public function getAll(): array
    {
        $this->log('info', 'Retrieving all users');

        try {
            $usuarios = $this->usuarioRepository->findAll();
            $responses = [];
            foreach ($usuarios as $usuario) {
                $responses[] = new UsuarioResponse(
                    $usuario->getId(),
                    $usuario->getEmail()->getValue(),
                    $usuario->getNombre(),
                    $usuario->getApellido(),
                    $usuario->getRolId()
                );
            }

            $this->log('info', 'All users retrieved successfully', ['count' => count($responses)]);
            return $responses;
        } catch (Exception $e) {
            $this->log('error', 'Failed to retrieve all users', ['error' => $e->getMessage()]);
            throw new ServiceException('Failed to retrieve users', [], 0, $e);
        }
    }

    /**
     * Retrieves user permissions.
     *
     * @param int $userId
     * @return array
     */
    public function getUserPermissions(int $userId): array
    {
        // This would need to be implemented in repository
        // For now, delegate to model or implement later
        return [];
    }

    /**
     * Retrieves role permissions.
     *
     * @param int $userId
     * @return array
     */
    public function getRolePermissions(int $userId): array
    {
        // This would need to be implemented in repository
        // For now, delegate to model or implement later
        return [];
    }

    /**
     * Updates user permissions.
     *
     * @param int $userId
     * @param string $permission
     * @param int $value
     */
    public function updatePermission(int $userId, string $permission, int $value): void
    {
        // This would need to be implemented in repository
        // For now, delegate to model or implement later
    }

    /**
     * Changes a user's password.
     * Validates current password and ensures new password meets requirements.
     *
     * @param ChangePasswordRequest $request The password change request
     * @throws ValidationException If validation fails
     * @throws ServiceException If service operation fails
     */
    public function changePassword(ChangePasswordRequest $request): void
    {
        $this->log('info', 'Starting password change', ['userId' => $request->userId]);

        // Validate request
        $this->validateChangePasswordRequest($request);

        $this->executeInTransaction(function() use ($request) {
            try {
                $usuario = $this->usuarioRepository->findById($request->userId);
                if ($usuario === null) {
                    throw new ValidationException(['userId' => ['User not found']]);
                }

                // Verify current password
                if (!$usuario->getPassword()->verify($request->currentPassword)) {
                    $this->log('warning', 'Password change failed: invalid current password', ['userId' => $request->userId]);
                    throw new ValidationException(['currentPassword' => ['Current password is incorrect']]);
                }

                // Create new password value object
                $newPassword = new Password($request->newPassword);

                // Update user with new password
                $updatedUsuario = new Usuario(
                    $usuario->getId(),
                    $usuario->getEmail(),
                    $newPassword,
                    $usuario->getNombre(),
                    $usuario->getApellido(),
                    $usuario->getRolId()
                );

                $this->usuarioRepository->save($updatedUsuario);

                $this->log('info', 'Password changed successfully', ['userId' => $request->userId]);
            } catch (ValidationException $e) {
                throw $e;
            } catch (Exception $e) {
                $this->log('error', 'Password change failed with unexpected error', [
                    'userId' => $request->userId,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to change password', [], 0, $e);
            }
        });
    }

    /**
     * Validates CreateUsuarioRequest data.
     *
     * @param CreateUsuarioRequest $request
     * @throws ValidationException
     */
    private function validateCreateUsuarioRequest(CreateUsuarioRequest $request): void
    {
        $errors = [];

        if (empty(trim($request->email))) {
            $errors['email'] = ['Email is required'];
        } elseif (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = ['Invalid email format'];
        }

        if (empty(trim($request->password))) {
            $errors['password'] = ['Password is required'];
        } elseif (strlen($request->password) < 8) {
            $errors['password'] = ['Password must be at least 8 characters long'];
        }

        if (empty(trim($request->nombre))) {
            $errors['nombre'] = ['Name is required'];
        }

        if (empty(trim($request->apellido))) {
            $errors['apellido'] = ['Last name is required'];
        }

        if ($request->rolId <= 0) {
            $errors['rolId'] = ['Valid role ID is required'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Validates ChangePasswordRequest data.
     *
     * @param ChangePasswordRequest $request
     * @throws ValidationException
     */
    private function validateChangePasswordRequest(ChangePasswordRequest $request): void
    {
        $errors = [];

        if ($request->userId <= 0) {
            $errors['userId'] = ['Valid user ID is required'];
        }

        if (empty(trim($request->currentPassword))) {
            $errors['currentPassword'] = ['Current password is required'];
        }

        if (empty(trim($request->newPassword))) {
            $errors['newPassword'] = ['New password is required'];
        } elseif (strlen($request->newPassword) < 8) {
            $errors['newPassword'] = ['New password must be at least 8 characters long'];
        }

        if ($request->currentPassword === $request->newPassword) {
            $errors['newPassword'] = ['New password must be different from current password'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Validates LoginRequest data.
     *
     * @param LoginRequest $request
     * @throws ValidationException
     */
    private function validateLoginRequest(LoginRequest $request): void
    {
        $errors = [];

        if (empty(trim($request->email))) {
            $errors['email'] = ['Email is required'];
        } elseif (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = ['Invalid email format'];
        }

        if (empty(trim($request->password))) {
            $errors['password'] = ['Password is required'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Validates UpdateUsuarioRequest data.
     *
     * @param UpdateUsuarioRequest $request
     * @throws ValidationException
     */
    private function validateUpdateUsuarioRequest(UpdateUsuarioRequest $request): void
    {
        $errors = [];

        if ($request->id <= 0) {
            $errors['id'] = ['Valid user ID is required'];
        }

        if ($request->email !== null) {
            if (empty(trim($request->email))) {
                $errors['email'] = ['Email cannot be empty'];
            } elseif (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = ['Invalid email format'];
            }
        }

        if ($request->password !== null) {
            if (empty(trim($request->password))) {
                $errors['password'] = ['Password cannot be empty'];
            } elseif (strlen($request->password) < 8) {
                $errors['password'] = ['Password must be at least 8 characters long'];
            }
        }

        if ($request->nombre !== null && empty(trim($request->nombre))) {
            $errors['nombre'] = ['Name cannot be empty'];
        }

        if ($request->apellido !== null && empty(trim($request->apellido))) {
            $errors['apellido'] = ['Last name cannot be empty'];
        }

        if ($request->rolId !== null && $request->rolId <= 0) {
            $errors['rolId'] = ['Valid role ID is required'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Deletes user permission.
     *
     * @param int $userId
     * @param string $permission
     */
    public function deletePermission(int $userId, string $permission): void
    {
        // This would need to be implemented in repository
        // For now, delegate to model or implement later
    }
}