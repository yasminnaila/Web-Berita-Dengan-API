<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    // Base URL untuk API berita-indo-api
    private $baseUrl = 'https://berita-ex5b3kcvs-satyawikananda.vercel.app/api';

    /**
     * Display news homepage
     */
    public function index()
    {
        return view('news.index');
    }

    /**
     * Get news from specific source
     */
    public function getNews(Request $request)
    {
        try {
            $source = $request->get('source', 'cnn-news');
            $type = $request->get('type', 'terbaru');

            // Cache news for 10 minutes
            $cacheKey = "news_{$source}_{$type}";

            $news = Cache::remember($cacheKey, 600, function () use ($source, $type) {
                // API endpoint tanpa type - API hanya support base endpoint
                $url = "{$this->baseUrl}/{$source}";

                \Log::info("Fetching news from: {$url}");

                $response = Http::timeout(30)->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    \Log::info("News fetched successfully", ['count' => count($data['data'] ?? [])]);
                    return $data;
                }

                \Log::error("Failed to fetch news", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return null;
            });

            if ($news && isset($news['data'])) {
                // Filter by type on client side if needed
                $filteredData = $news['data'];

                // Note: Filtering by type dilakukan di frontend karena API tidak support type parameter

                return response()->json([
                    'success' => true,
                    'data' => $filteredData,
                    'source' => $source,
                    'type' => $type
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch news - No data available'
            ], 500);

        } catch (\Exception $e) {
            \Log::error("Exception in getNews", [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }    /**
     * Search news
     */
    public function search(Request $request)
    {
        try {
            $query = $request->get('q', '');
            $source = $request->get('source', 'cnn-news');
            $type = $request->get('type', 'terbaru');

            // API endpoint tanpa type
            $url = "{$this->baseUrl}/{$source}";

            $response = Http::timeout(30)->get($url);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['data']) && $query) {
                    // Filter news by search query
                    $filtered = array_filter($data['data'], function($item) use ($query) {
                        return stripos($item['title'], $query) !== false ||
                               stripos($item['description'] ?? '', $query) !== false;
                    });

                    return response()->json([
                        'success' => true,
                        'data' => array_values($filtered)
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'data' => $data['data'] ?? []
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to search news'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
