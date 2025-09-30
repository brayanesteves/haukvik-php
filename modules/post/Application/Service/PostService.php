<?php

require_once 'modules/usuarios/Application/Service/BaseApplicationService.php';
require_once 'modules/post/Domain/Repository/PostRepository.php';
require_once 'modules/post/Application/DTO/CreatePostRequest.php';
require_once 'modules/post/Application/DTO/GetPostRequest.php';
require_once 'modules/post/Application/DTO/UpdatePostRequest.php';
require_once 'modules/post/Application/DTO/DeletePostRequest.php';
require_once 'modules/post/Application/DTO/PostResponse.php';
require_once 'modules/post/Domain/Entity/Post.php';
require_once 'modules/post/Domain/ValueObject/Title.php';
require_once 'modules/post/Domain/ValueObject/Content.php';
require_once 'modules/post/Domain/ValueObject/Image.php';
require_once 'src/Application/Shared/Exception/ValidationException.php';
require_once 'src/Application/Shared/Exception/ServiceException.php';

use Modules\Post\Domain\Repository\PostRepository;
/**
 * Application Service for handling post-related operations.
 * Orchestrates business logic for post creation, retrieval, updates, and deletion.
 * Maintains separation of concerns by delegating data access to repositories and domain logic to entities.
 */
class PostService extends BaseApplicationService
{
    private PostRepository $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    /**
     * Creates a new post.
     * Validates input data and creates the post within a transaction.
     *
     * @param CreatePostRequest $request The creation request data
     * @return PostResponse The created post data
     * @throws ValidationException If validation fails
     * @throws ServiceException If service operation fails
     */
    public function create(CreatePostRequest $request): PostResponse
    {
        $this->log('info', 'Starting post creation', ['title' => $request->title]);

        // Validate request data
        $this->validateCreatePostRequest($request);

        return $this->executeInTransaction(function() use ($request) {
            try {
                // Create domain objects (value objects handle their own validation)
                $title = new Title($request->title);
                $content = new Content($request->content);
                $image = $request->image ? new Image($request->image) : null;

                // Create post entity
                $post = new Post(
                    null, // ID will be set by repository on save
                    $title,
                    $content,
                    $image
                );

                // Save post
                $this->postRepository->save($post);

                $this->log('info', 'Post created successfully', ['postId' => $post->getId(), 'title' => $request->title]);

                // Return response DTO
                return new PostResponse(
                    $post->getId(),
                    $post->getTitle()->getValue(),
                    $post->getContent()->getValue(),
                    $post->getImage()?->getPath()
                );
            } catch (ValidationException $e) {
                throw $e; // Re-throw validation exceptions
            } catch (Exception $e) {
                $this->log('error', 'Post creation failed with unexpected error', [
                    'title' => $request->title,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to create post '. $e->getMessage(), [], 0, $e);
            }
        });
    }

    /**
     * Retrieves a post by ID.
     *
     * @param GetPostRequest $request The request containing post ID
     * @return PostResponse The post data
     * @throws ValidationException If post not found
     * @throws ServiceException If service operation fails
     */
    public function getById(GetPostRequest $request): PostResponse
    {
        $this->log('info', 'Retrieving post by ID', ['postId' => $request->id]);

        try {
            $post = $this->postRepository->findById($request->id);
            if ($post === null) {
                $this->log('warning', 'Post retrieval failed: post not found', ['postId' => $request->id]);
                throw new ValidationException(['id' => ['Post not found']]);
            }

            $this->log('info', 'Post retrieved successfully', ['postId' => $request->id]);
            return new PostResponse(
                $post->getId(),
                $post->getTitle()->getValue(),
                $post->getContent()->getValue(),
                $post->getImage()?->getPath()
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->log('error', 'Post retrieval failed with unexpected error', [
                'postId' => $request->id,
                'error' => $e->getMessage()
            ]);
            throw new ServiceException('Failed to retrieve post', [], 0, $e);
        }
    }

    /**
     * Updates an existing post.
     * Only updates provided fields within a transaction.
     *
     * @param UpdatePostRequest $request The update request data
     * @return PostResponse The updated post data
     * @throws ValidationException If post not found or validation fails
     * @throws ServiceException If service operation fails
     */
    public function update(UpdatePostRequest $request): PostResponse
    {
        $this->log('info', 'Starting post update', ['postId' => $request->id]);

        // Validate request
        $this->validateUpdatePostRequest($request);

        return $this->executeInTransaction(function() use ($request) {
            try {
                $post = $this->postRepository->findById($request->id);
                if ($post === null) {
                    $this->log('warning', 'Post update failed: post not found', ['postId' => $request->id]);
                    throw new ValidationException(['id' => ['Post not found']]);
                }

                // Create updated post entity
                $updatedPost = new Post(
                    $post->getId(),
                    $request->title !== null ? new Title($request->title) : $post->getTitle(),
                    $request->content !== null ? new Content($request->content) : $post->getContent(),
                    $request->image !== null ? ($request->image ? new Image($request->image) : null) : $post->getImage()
                );

                // Save updated post
                $this->postRepository->save($updatedPost);

                $this->log('info', 'Post updated successfully', ['postId' => $request->id]);

                // Return response DTO
                return new PostResponse(
                    $updatedPost->getId(),
                    $updatedPost->getTitle()->getValue(),
                    $updatedPost->getContent()->getValue(),
                    $updatedPost->getImage()?->getPath()
                );
            } catch (ValidationException $e) {
                throw $e;
            } catch (Exception $e) {
                $this->log('error', 'Post update failed with unexpected error', [
                    'postId' => $request->id,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to update post', [], 0, $e);
            }
        });
    }

    /**
     * Deletes a post by ID.
     *
     * @param DeletePostRequest $request The delete request containing post ID
     * @throws ValidationException If post not found
     * @throws ServiceException If service operation fails
     */
    public function delete(DeletePostRequest $request): void
    {
        $this->log('info', 'Starting post deletion', ['postId' => $request->id]);

        // Validate request
        $this->validateDeletePostRequest($request);

        $this->executeInTransaction(function() use ($request) {
            try {
                $post = $this->postRepository->findById($request->id);
                if ($post === null) {
                    $this->log('warning', 'Post deletion failed: post not found', ['postId' => $request->id]);
                    throw new ValidationException(['id' => ['Post not found']]);
                }

                $this->postRepository->delete($request->id);

                $this->log('info', 'Post deleted successfully', ['postId' => $request->id]);
            } catch (ValidationException $e) {
                throw $e;
            } catch (Exception $e) {
                $this->log('error', 'Post deletion failed with unexpected error', [
                    'postId' => $request->id,
                    'error' => $e->getMessage()
                ]);
                throw new ServiceException('Failed to delete post', [], 0, $e);
            }
        });
    }

    /**
     * Deletes a post by ID (backward compatibility method).
     *
     * @param int $id The post ID to delete
     * @throws ValidationException If post not found
     * @throws ServiceException If service operation fails
     * @deprecated Use delete(DeletePostRequest $request) instead
     */
    public function deleteById(int $id): void
    {
        $request = new DeletePostRequest($id);
        $this->delete($request);
    }

    /**
     * Retrieves all posts.
     *
     * @return array Array of PostResponse
     * @throws ServiceException If service operation fails
     */
    public function getAll(): array
    {
        $this->log('info', 'Retrieving all posts');

        try {
            $posts = $this->postRepository->findAll();
            $responses = [];
            foreach ($posts as $post) {
                $responses[] = new PostResponse(
                    $post->getId(),
                    $post->getTitle()->getValue(),
                    $post->getContent()->getValue(),
                    $post->getImage()?->getPath()
                );
            }

            $this->log('info', 'All posts retrieved successfully', ['count' => count($responses)]);
            return $responses;
        } catch (Exception $e) {
            $this->log('error', 'Failed to retrieve all posts', ['error' => $e->getMessage()]);
            throw new ServiceException('Failed to retrieve posts', [], 0, $e);
        }
    }

    /**
     * Validates CreatePostRequest data.
     *
     * @param CreatePostRequest $request
     * @throws ValidationException
     */
    private function validateCreatePostRequest(CreatePostRequest $request): void
    {
        $errors = [];

        if (empty(trim($request->title))) {
            $errors['title'] = ['Title is required'];
        }

        if (empty(trim($request->content))) {
            $errors['content'] = ['Content is required'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Validates DeletePostRequest data.
     *
     * @param DeletePostRequest $request
     * @throws ValidationException
     */
    private function validateDeletePostRequest(DeletePostRequest $request): void
    {
        $errors = [];

        if ($request->id <= 0) {
            $errors['id'] = ['Valid post ID is required'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Validates UpdatePostRequest data.
     *
     * @param UpdatePostRequest $request
     * @throws ValidationException
     */
    private function validateUpdatePostRequest(UpdatePostRequest $request): void
    {
        $errors = [];

        if ($request->id <= 0) {
            $errors['id'] = ['Valid post ID is required'];
        }

        if ($request->title !== null && empty(trim($request->title))) {
            $errors['title'] = ['Title cannot be empty'];
        }

        if ($request->content !== null && empty(trim($request->content))) {
            $errors['content'] = ['Content cannot be empty'];
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}