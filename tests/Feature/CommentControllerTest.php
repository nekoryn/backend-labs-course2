<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_index_lists_only_comments_belonging_to_the_article(): void
    {
        $article = Article::factory()->create();
        $otherArticle = Article::factory()->create();
        Comment::factory()->for($article)->create(['content' => 'Комментарий к нужной статье']);
        Comment::factory()->for($otherArticle)->create(['content' => 'Комментарий к другой статье']);

        $response = $this->get(route('articles.comments.index', $article));

        $response->assertOk()
            ->assertSee('Комментарий к нужной статье')
            ->assertDontSee('Комментарий к другой статье');
    }

    public function test_create_displays_the_comment_form(): void
    {
        $article = Article::factory()->create(['title' => 'Статья с комментариями']);

        $response = $this->get(route('articles.comments.create', $article));

        $response->assertOk()
            ->assertSee('Новый комментарий')
            ->assertSee('Статья с комментариями');
    }

    public function test_store_creates_a_comment_for_the_article(): void
    {
        $article = Article::factory()->create();

        $response = $this->post(route('articles.comments.store', $article), [
            'content' => 'Новый комментарий',
        ]);

        $response->assertRedirect(route('articles.comments.index', $article));
        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'content' => 'Новый комментарий',
        ]);
    }

    public function test_store_requires_comment_content(): void
    {
        $article = Article::factory()->create();
        $createUrl = route('articles.comments.create', $article);

        $response = $this->from($createUrl)->post(route('articles.comments.store', $article));

        $response->assertRedirect($createUrl)
            ->assertSessionHasErrors([
                'content' => 'The content field is required.',
            ]);
        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }

    public function test_store_rejects_non_string_comment_content(): void
    {
        $article = Article::factory()->create();
        $createUrl = route('articles.comments.create', $article);

        $response = $this->from($createUrl)->post(route('articles.comments.store', $article), [
            'content' => ['Недопустимое значение'],
        ]);

        $response->assertRedirect($createUrl)
            ->assertSessionHasErrors([
                'content' => 'The content field must be a string.',
            ]);
        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }

    public function test_show_displays_the_comment(): void
    {
        $comment = Comment::factory()->create(['content' => 'Текст отдельного комментария']);

        $response = $this->get(route('articles.comments.show', [$comment->article, $comment]));

        $response->assertOk()->assertSee('Текст отдельного комментария');
    }

    public function test_edit_displays_the_comment_form(): void
    {
        $comment = Comment::factory()->create(['content' => 'Редактируемый комментарий']);

        $response = $this->get(route('articles.comments.edit', [$comment->article, $comment]));

        $response->assertOk()
            ->assertSee('Редактирование комментария')
            ->assertSee('Редактируемый комментарий');
    }

    public function test_update_changes_the_comment_content(): void
    {
        $comment = Comment::factory()->create(['content' => 'Старый текст']);

        $response = $this->put(route('articles.comments.update', [$comment->article, $comment]), [
            'content' => 'Обновлённый текст',
        ]);

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Обновлённый текст',
        ]);
    }

    public function test_update_requires_content_and_preserves_the_comment(): void
    {
        $comment = Comment::factory()->create(['content' => 'Исходный текст']);
        $editUrl = route('articles.comments.edit', [$comment->article, $comment]);

        $response = $this->from($editUrl)->put(route('articles.comments.update', [$comment->article, $comment]), [
            'content' => '',
        ]);

        $response->assertRedirect($editUrl)
            ->assertSessionHasErrors([
                'content' => 'The content field is required.',
            ]);
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Исходный текст',
        ]);
    }

    public function test_destroy_deletes_the_comment(): void
    {
        $comment = Comment::factory()->create();

        $response = $this->delete(route('articles.comments.destroy', [$comment->article, $comment]));

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_comment_cannot_be_updated_through_another_articles_route(): void
    {
        $comment = Comment::factory()->create(['content' => 'Исходный текст']);
        $otherArticle = Article::factory()->create();

        $response = $this->put(route('articles.comments.update', [$otherArticle, $comment]), [
            'content' => 'Изменённый через чужую статью',
        ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Исходный текст',
        ]);
    }

    public function test_deleting_an_article_deletes_its_comments(): void
    {
        $article = Article::factory()->create();
        $comment = Comment::factory()->for($article)->create();

        $response = $this->delete(route('articles.destroy', $article));

        $response->assertRedirect(route('articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
