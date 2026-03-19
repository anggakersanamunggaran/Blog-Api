<?php

namespace App\UI\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Application\Post\Services\PostService;
use App\Domain\Post\DTOs\PostData;
use App\UI\Http\Requests\StorePostRequest;
use App\UI\Http\Resources\PostResource;
use Illuminate\Http\JsonResponse;



class PostController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

    public function index(): JsonResponse
    {
        $posts = $this->postService->findPublished();

        return response()->json(PostResource::collection($posts));
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $dto = new PostData(
            title:  $request->input('title'),
            body:   $request->input('body'),
            userId: 1,
        );

        $post = $this->postService->create($dto);


        return response()->json(new PostResource($post), 201);
    }

    public function show(int $id): JsonResponse
    {
        $post = $this->postService->findById($id);

        return response()->json(new PostResource($post));
    }

    public function update(StorePostRequest $request, int $id): JsonResponse
    {
        $post = $this->postService->update(
            $id,
            new PostData(
                title:  $request->input('title'),
                body:   $request->input('body'),
                userId: $request->user()->id,
            )
        );

        return response()->json(new PostResource($post));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->postService->delete($id);

        return response()->json(['message' => 'Post deleted'], 200);
    }

    public function publish(int $id): JsonResponse
    {
        $post = $this->postService->publish($id);

        return response()->json(new PostResource($post));
    }
}