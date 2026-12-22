<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleView;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LogArticleViewTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_opening_an_article_saves_its_url(): void
    {
        $article = Article::factory()->create();
        $url = route('articles.show', $article);

        $this->get($url)->assertOk();

        $this->assertDatabaseHas('article_views', ['url' => $url]);
        $this->assertSame(1, ArticleView::count());
    }

    public function test_non_article_page_does_not_save_url(): void
    {
        $this->get('/about')->assertOk();

        $this->assertDatabaseCount('article_views', 0);
    }
}
