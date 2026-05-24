<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecipeController extends Controller
{
    private const SPOONACULAR_BASE_URL = 'https://api.spoonacular.com';
    private const YOUTUBE_BASE_URL = 'https://www.googleapis.com/youtube/v3';

   
    public function index()
    {
        return view('recipe.search');
    }

    /**
     * Search recipes from Spoonacular API
     */
    public function searchRecipes(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return response()->json(['results' => []]);
        }

        $apiKey = env('SPOONACULAR_API_KEY');

        if (!$apiKey) {
            Log::error('SPOONACULAR_API_KEY missing in .env');
            return response()->json([
                'error' => 'Spoonacular API key not configured. Add SPOONACULAR_API_KEY to your .env file.'
            ], 500);
        }

        try {
            $response = Http::timeout(30)->get(self::SPOONACULAR_BASE_URL . '/recipes/complexSearch', [
                'query' => $query,
                'number' => 9,
                'addRecipeInformation' => true,
                'fillIngredients' => true,
                'apiKey' => $apiKey,
            ]);

            if ($response->failed()) {
                $errorBody = $response->json();
                $errorMsg = $errorBody['message'] ?? 'Unknown API error';
                
                Log::error('Spoonacular API error', [
                    'status' => $response->status(),
                    'message' => $errorMsg
                ]);
                
                return response()->json([
                    'error' => 'Spoonacular API Error: ' . $errorMsg
                ], $response->status());
            }

            $data = $response->json();
            
          
            if (!isset($data['results'])) {
                $data['results'] = [];
            }
            
            return response()->json($data);

        } catch (\Exception $e) {
            Log::error('Recipe search exception: ' . $e->getMessage());
            return response()->json([
                'error' => 'Exception: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detailed recipe info with YouTube video
     */
    public function getRecipeDetail(Request $request, $id)
    {
        $query = $request->get('q', '');
        
        $spoonacularKey = env('SPOONACULAR_API_KEY');
        $youtubeKey = env('YOUTUBE_API_KEY');

        if (!$spoonacularKey) {
            return response()->json([
                'error' => 'Spoonacular API key not configured'
            ], 500);
        }

        try {
            // Fetch recipe details
            $recipeResponse = Http::timeout(30)->get(
                self::SPOONACULAR_BASE_URL . "/recipes/{$id}/information",
                [
                    'apiKey' => $spoonacularKey,
                    'includeNutrition' => false,
                ]
            );

            if ($recipeResponse->failed()) {
                return response()->json([
                    'error' => 'Failed to fetch recipe details from Spoonacular'
                ], $recipeResponse->status());
            }

            $recipe = $recipeResponse->json();

            // Fetch YouTube video
            $youtubeData = null;
            if ($youtubeKey) {
                $youtubeData = $this->fetchYouTubeVideo($recipe['title'] ?? $query, $youtubeKey);
            }

            return response()->json([
                'recipe' => $recipe,
                'youtube' => $youtubeData,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Exception: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch related cooking video from YouTube
     */
    private function fetchYouTubeVideo(string $searchQuery, ?string $apiKey): ?array
    {
        if (!$apiKey || empty($searchQuery)) {
            return null;
        }

        try {
            $response = Http::timeout(30)->get(self::YOUTUBE_BASE_URL . '/search', [
                'part' => 'snippet',
                'q' => $searchQuery . ' recipe cooking tutorial',
                'type' => 'video',
                'maxResults' => 1,
                'videoDuration' => 'medium',
                'key' => $apiKey,
            ]);

            if ($response->failed()) {
                return null;
            }

            $results = $response->json();

            if (empty($results['items'])) {
                return null;
            }

            $video = $results['items'][0];

            return [
                'videoId' => $video['id']['videoId'] ?? null,
                'title' => $video['snippet']['title'] ?? 'Unknown Title',
                'channelTitle' => $video['snippet']['channelTitle'] ?? 'Unknown Channel',
                'thumbnail' => $video['snippet']['thumbnails']['high']['url'] 
                    ?? $video['snippet']['thumbnails']['default']['url'] 
                    ?? null,
            ];

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Test API connectivity
     */
    public function testApi()
    {
        $apiKey = env('SPOONACULAR_API_KEY');
        
        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'SPOONACULAR_API_KEY is not set in .env file'
            ]);
        }

        try {
            $response = Http::timeout(30)->get(self::SPOONACULAR_BASE_URL . '/recipes/complexSearch', [
                'query' => 'pasta',
                'number' => 1,
                'apiKey' => $apiKey,
            ]);

            return response()->json([
                'status' => 'success',
                'http_status' => $response->status(),
                'has_results' => isset($response->json()['results']),
                'sample_data' => $response->json()['results'][0]['title'] ?? 'No title',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}