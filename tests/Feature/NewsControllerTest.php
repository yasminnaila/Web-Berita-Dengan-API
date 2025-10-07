<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NewsControllerTest extends TestCase
{
    /**
     * Test homepage loads successfully
     */
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('news.index');
    }

    /**
     * Test get news endpoint returns data
     */
    public function test_get_news_endpoint_returns_data(): void
    {
        // Mock HTTP response
        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([
                'success' => true,
                'data' => [
                    [
                        'title' => 'Test News Title',
                        'link' => 'https://example.com/news/1',
                        'isoDate' => now()->toISOString(),
                        'description' => 'Test description'
                    ]
                ]
            ], 200)
        ]);

        $response = $this->get('/api/news?source=cnn-news&type=terbaru');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        $response->assertJsonStructure([
            'success',
            'data',
            'source',
            'type'
        ]);
    }

    /**
     * Test search endpoint works
     */
    public function test_search_endpoint_works(): void
    {
        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([
                'success' => true,
                'data' => [
                    [
                        'title' => 'Politik Indonesia',
                        'link' => 'https://example.com/news/1',
                        'isoDate' => now()->toISOString(),
                        'description' => 'Berita politik terkini'
                    ],
                    [
                        'title' => 'Ekonomi Nasional',
                        'link' => 'https://example.com/news/2',
                        'isoDate' => now()->toISOString(),
                        'description' => 'Berita ekonomi'
                    ]
                ]
            ], 200)
        ]);

        $response = $this->get('/api/news/search?q=politik&source=cnn-news');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
    }

    /**
     * Test API error handling
     */
    public function test_api_error_handling(): void
    {
        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([], 500)
        ]);

        $response = $this->get('/api/news?source=cnn-news');

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false
        ]);
    }

    /**
     * Test caching works
     */
    public function test_caching_works(): void
    {
        Cache::flush();

        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([
                'success' => true,
                'data' => []
            ], 200)
        ]);

        // First request - should hit API
        $this->get('/api/news?source=cnn-news&type=terbaru');

        // Check if cached
        $this->assertTrue(Cache::has('news_cnn-news_terbaru'));

        // Second request - should use cache
        $response = $this->get('/api/news?source=cnn-news&type=terbaru');
        $response->assertStatus(200);
    }

    /**
     * Test different news sources
     */
    public function test_different_news_sources(): void
    {
        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([
                'success' => true,
                'data' => []
            ], 200)
        ]);

        $sources = [
            'cnn-news',
            'cnbc-news',
            'republika-news',
            'tempo-news',
            'antara-news',
            'kompas-news',
            'detik-news'
        ];

        foreach ($sources as $source) {
            $response = $this->get("/api/news?source={$source}");
            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'source' => $source
            ]);
        }
    }

    /**
     * Test different categories
     */
    public function test_different_categories(): void
    {
        Http::fake([
            'berita-indo-api-next.vercel.app/*' => Http::response([
                'success' => true,
                'data' => []
            ], 200)
        ]);

        $categories = [
            'terbaru',
            'politik',
            'ekonomi',
            'olahraga',
            'teknologi',
            'hiburan',
            'gaya-hidup'
        ];

        foreach ($categories as $category) {
            $response = $this->get("/api/news?source=cnn-news&type={$category}");
            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'type' => $category
            ]);
        }
    }
}
