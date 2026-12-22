<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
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

    public function test_index_lists_only_comments_belonging_to_the_article_with_authors(): void
    {
        $article = Article::factory()->create();
        $otherArticle = Article::factory()->create();
        $author = User::factory()->create(['name' => 'Автор комментария']);

        Comment::factory()->approved()->for($article)->for($author, 'author')->create([
            'content' => 'Комментарий к нужной статье',
        ]);
        Comment::factory()->approved()->for($otherArticle)->create([
            'content' => 'Комментарий к другой статье',
        ]);

        $response = $this->get(route('articles.comments.index', $article));

        $response->assertOk()
            ->assertSee('Комментарий к нужной статье')
            ->assertSee('Автор комментария')
            ->assertDontSee('Комментарий к другой статье');
    }

    public function test_reader_can_view_the_article_list_and_a_single_article(): void
    {
        $reader = $this->reader();
        $article = Article::factory()->create([
            'title' => 'Доступная статья',
            'content' => 'Полный текст статьи',
        ]);

        $this->actingAs($reader)
            ->getJson(route('articles.index'))
            ->assertOk()
            ->assertJsonPath('articles.data.0.title', 'Доступная статья');

        $this->actingAs($reader)
            ->getJson(route('articles.show', $article))
            ->assertOk()
            ->assertJsonPath('article.title', 'Доступная статья')
            ->assertJsonPath('article.content', 'Полный текст статьи');
    }

    public function test_create_displays_the_comment_form_to_a_reader(): void
    {
        $article = Article::factory()->create(['title' => 'Статья с комментариями']);

        $response = $this->actingAs($this->reader())
            ->get(route('articles.comments.create', $article));

        $response->assertOk()
            ->assertSee('Новый комментарий')
            ->assertSee('Статья с комментариями');
    }

    public function test_guest_cannot_create_a_comment(): void
    {
        $article = Article::factory()->create();

        $this->get(route('articles.comments.create', $article))
            ->assertRedirect(route('login'));

        $this->post(route('articles.comments.store', $article), [
            'content' => 'Комментарий гостя',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_store_creates_a_comment_for_the_article_and_authenticated_author(): void
    {
        $article = Article::factory()->create();
        $reader = $this->reader();

        $response = $this->actingAs($reader)
            ->post(route('articles.comments.store', $article), [
                'content' => 'Новый комментарий',
            ]);

        $response->assertRedirect(route('articles.comments.index', $article))
            ->assertSessionHas('success', 'Комментарий отправлен и ожидает модерации.');
        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'content' => 'Новый комментарий',
            'is_approved' => false,
        ]);
    }

    public function test_store_requires_comment_content(): void
    {
        $article = Article::factory()->create();
        $createUrl = route('articles.comments.create', $article);

        $response = $this->actingAs($this->reader())
            ->from($createUrl)
            ->post(route('articles.comments.store', $article));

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

        $response = $this->actingAs($this->reader())
            ->from($createUrl)
            ->post(route('articles.comments.store', $article), [
                'content' => ['Недопустимое значение'],
            ]);

        $response->assertRedirect($createUrl)
            ->assertSessionHasErrors([
                'content' => 'The content field must be a string.',
            ]);
        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }

    public function test_show_displays_the_comment_and_its_author(): void
    {
        $author = User::factory()->create(['name' => 'Иван Читатель']);
        $comment = Comment::factory()->approved()->for($author, 'author')->create([
            'content' => 'Текст отдельного комментария',
        ]);

        $response = $this->get(route('articles.comments.show', [$comment->article, $comment]));

        $response->assertOk()
            ->assertSee('Текст отдельного комментария')
            ->assertSee('Иван Читатель');
    }

    public function test_author_can_open_the_comment_edit_form(): void
    {
        $author = $this->reader();
        $comment = Comment::factory()->for($author, 'author')->create([
            'content' => 'Редактируемый комментарий',
        ]);

        $response = $this->actingAs($author)
            ->get(route('articles.comments.edit', [$comment->article, $comment]));

        $response->assertOk()
            ->assertSee('Редактирование комментария')
            ->assertSee('Редактируемый комментарий');
    }

    public function test_another_reader_cannot_open_the_comment_edit_form(): void
    {
        $role = Role::factory()->create();
        $author = $this->reader($role);
        $otherReader = $this->reader($role);
        $comment = Comment::factory()->for($author, 'author')->create();

        $this->actingAs($otherReader)
            ->get(route('articles.comments.edit', [$comment->article, $comment]))
            ->assertForbidden();
    }

    public function test_author_can_update_the_comment_content(): void
    {
        $author = $this->reader();
        $comment = Comment::factory()->for($author, 'author')->create([
            'content' => 'Старый текст',
        ]);

        $response = $this->actingAs($author)
            ->put(route('articles.comments.update', [$comment->article, $comment]), [
                'content' => 'Обновлённый текст',
            ]);

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Обновлённый текст',
        ]);
    }

    public function test_moderator_can_update_another_users_comment(): void
    {
        $comment = Comment::factory()->create(['content' => 'Старый текст']);

        $response = $this->actingAs($this->moderator())
            ->put(route('articles.comments.update', [$comment->article, $comment]), [
                'content' => 'Текст исправлен модератором',
            ]);

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Текст исправлен модератором',
        ]);
    }

    public function test_another_reader_cannot_update_the_comment(): void
    {
        $role = Role::factory()->create();
        $author = $this->reader($role);
        $otherReader = $this->reader($role);
        $comment = Comment::factory()->for($author, 'author')->create([
            'content' => 'Исходный текст',
        ]);

        $this->actingAs($otherReader)
            ->put(route('articles.comments.update', [$comment->article, $comment]), [
                'content' => 'Чужое изменение',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Исходный текст',
        ]);
    }

    public function test_update_requires_content_and_preserves_the_comment(): void
    {
        $author = $this->reader();
        $comment = Comment::factory()->for($author, 'author')->create([
            'content' => 'Исходный текст',
        ]);
        $editUrl = route('articles.comments.edit', [$comment->article, $comment]);

        $response = $this->actingAs($author)
            ->from($editUrl)
            ->put(route('articles.comments.update', [$comment->article, $comment]), [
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

    public function test_author_can_delete_the_comment(): void
    {
        $author = $this->reader();
        $comment = Comment::factory()->for($author, 'author')->create();

        $response = $this->actingAs($author)
            ->delete(route('articles.comments.destroy', [$comment->article, $comment]));

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_moderator_can_delete_another_users_comment(): void
    {
        $comment = Comment::factory()->create();

        $response = $this->actingAs($this->moderator())
            ->delete(route('articles.comments.destroy', [$comment->article, $comment]));

        $response->assertRedirect(route('articles.comments.index', $comment->article));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_another_reader_cannot_delete_the_comment(): void
    {
        $role = Role::factory()->create();
        $author = $this->reader($role);
        $otherReader = $this->reader($role);
        $comment = Comment::factory()->for($author, 'author')->create();

        $this->actingAs($otherReader)
            ->delete(route('articles.comments.destroy', [$comment->article, $comment]))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_management_controls_are_visible_only_to_the_author_and_moderator(): void
    {
        $role = Role::factory()->create();
        $author = $this->reader($role);
        $otherReader = $this->reader($role);
        $comment = Comment::factory()->approved()->for($author, 'author')->create();
        $editUrl = route('articles.comments.edit', [$comment->article, $comment]);
        $deleteMarker = 'Точно удалить этот комментарий?';

        $this->actingAs($author)
            ->get(route('articles.comments.index', $comment->article))
            ->assertOk()
            ->assertSee($editUrl)
            ->assertSee($deleteMarker, false);

        $this->actingAs($otherReader)
            ->get(route('articles.comments.index', $comment->article))
            ->assertOk()
            ->assertDontSee($editUrl)
            ->assertDontSee($deleteMarker, false);

        $this->actingAs($this->moderator())
            ->get(route('articles.comments.index', $comment->article))
            ->assertOk()
            ->assertSee($editUrl)
            ->assertSee($deleteMarker, false);
    }

    public function test_comment_cannot_be_updated_through_another_articles_route(): void
    {
        $author = $this->reader();
        $comment = Comment::factory()->for($author, 'author')->create([
            'content' => 'Исходный текст',
        ]);
        $otherArticle = Article::factory()->create();

        $response = $this->actingAs($author)
            ->put(route('articles.comments.update', [$otherArticle, $comment]), [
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

        $response = $this->actingAs($this->moderator())
            ->deleteJson(route('articles.destroy', $article));

        $response->assertOk()->assertJson(['success' => 'Статья успешно удалена!']);
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    private function reader(?Role $role = null): User
    {
        return User::factory()->for($role ?? Role::factory(), 'role')->create();
    }

    private function moderator(): User
    {
        return User::factory()->for(Role::factory()->moderator(), 'role')->create();
    }
}
