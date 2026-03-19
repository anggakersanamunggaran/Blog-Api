<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Application\Post\Services\PostService;
use App\Domain\Post\Repositories\PostRepositoryInterface;
use App\Domain\Contracts\StreamProducerInterface;
use App\Domain\Post\Enums\PostStatus;

class PostServiceTest extends TestCase
{
    private PostService $service;
    private $mockRepo;
    private $mockStream;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock — simulasi repository tanpa database
        $this->mockRepo   = Mockery::mock(PostRepositoryInterface::class);
        $this->mockStream = Mockery::mock(StreamProducerInterface::class);

        $this->service = new PostService(
            $this->mockRepo,
            $this->mockStream
        );
    }

    /** @test */
    public function it_throws_exception_when_post_not_found(): void
    {
        // Arrange — simulasi repo return null (post tidak ada)
        $this->mockRepo
            ->shouldReceive('findById')
            ->with(999)
            ->andReturn(null);

        // Assert — expect exception
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Post [999] not found');

        // Act — jalankan publish
        $this->service->publish(999);
    }

    /** @test */
    public function it_throws_exception_when_post_already_published(): void
    {
        // Arrange — simulasi post yang sudah published
        $post = new \App\Domain\Post\Models\Post();
        $post->status = \App\Domain\Post\Enums\PostStatus::PUBLISHED;

        $this->mockRepo
            ->shouldReceive('findById')
            ->with(1)
            ->andReturn($post);

        // Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Post [1] already published');

        // Act
        $this->service->publish(1);
    }

    /** @test */
    public function it_successfully_publishes_draft_post(): void
    {
        // Arrange — simulasi draft post
        $draftPost = new \App\Domain\Post\Models\Post();
        $draftPost->status = \App\Domain\Post\Enums\PostStatus::DRAFT;

        $publishedPost = new \App\Domain\Post\Models\Post();
        $publishedPost->id     = 1;
        $publishedPost->title  = 'Hello World';
        $publishedPost->status = \App\Domain\Post\Enums\PostStatus::PUBLISHED;
        $publishedPost->user_id = 1;

        $this->mockRepo
            ->shouldReceive('findById')
            ->with(1)
            ->andReturn($draftPost);

        $this->mockRepo
            ->shouldReceive('publish')
            ->with(1)
            ->andReturn($publishedPost);

        // Mock stream — expect publish dipanggil sekali
        $this->mockStream
            ->shouldReceive('publish')
            ->once()
            ->with('posts', Mockery::on(fn($payload) =>
                $payload['event'] === 'post.published' &&
                $payload['post_id'] === '1'
            ));

        // Act
        $post = $this->service->publish(1);

        // Assert
        $this->assertEquals(PostStatus::PUBLISHED, $post->status);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}