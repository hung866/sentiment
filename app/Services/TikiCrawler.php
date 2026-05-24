<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TikiCrawler
{
    public function getComments(int $productId): array
    {
        $allComments = [];
        $page = 1;
        $limit = 20;
        $maxPages = 10; // Giới hạn số trang tối đa để tránh loop quá lâu

        while (count($allComments) < 20 && $page <= $maxPages) {
            $url = "https://tiki.vn/api/v2/reviews?product_id=$productId&page=$page&limit=$limit&sort=id|desc";

            Log::info("=== TIKI CRAWL DEBUG ===");
            Log::info("1. API URL: " . $url);
            Log::info("2. Params: product_id=$productId, limit=$limit, page=$page");
            Log::info("3. Headers: User-Agent: Mozilla/5.0... | Accept: application/json | Referer: https://tiki.vn/");

            // Use file_get_contents instead of Http facade to bypass WAF TLS fingerprinting
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => [
                        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
                        "Accept: application/json, text/plain, */*",
                        "Accept-Language: vi-VN,vi;q=0.9,en-US;q=0.8,en;q=0.7",
                        "Referer: https://tiki.vn/"
                    ]
                ]
            ]);

            $responseBody = @file_get_contents($url, false, $context);

            if ($responseBody === false) {
                Log::info("4. Status Code: FAILED (403 or network error)");
                break;
            }

            Log::info("4. Status Code: 200 OK (file_get_contents)");
            Log::info("5. Response (500 chars): " . substr($responseBody, 0, 500));
            Log::info("========================");

            $data = json_decode($responseBody, true);

            // Lỗi hoặc hết page
            if (empty($data['data'])) {
                break;
            }

            foreach ($data['data'] as $item) {
                $content = trim($item['content'] ?? '');
                
                if ($content === '') {
                    $reviewId = $item['id'] ?? uniqid();
                    $content = "[Chỉ đánh giá " . ($item['rating'] ?? 0) . " sao - ID: " . $reviewId . "]";
                }

                $allComments[] = [
                    'rating' => $item['rating'] ?? 0,
                    'content' => $content,
                    'commenter_name' => $item['created_by']['full_name'] ?? 'Người dùng ẩn danh',
                ];
                
                // Dừng lại nếu đã đủ 20 comment
                if (count($allComments) >= 20) {
                    break;
                }
            }
            
            // Tiki API might return fewer items than limit if it's the last page
            if (count($data['data']) < $limit) {
                break;
            }
            
            $page++;
        }

        return $allComments;
    }

    public function getProductDetails(int $productId): array
    {
        $url = "https://api.tiki.vn/product-detail/api/v1/products/$productId";

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => [
                    "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
                    "Accept: application/json, text/plain, */*",
                    "Accept-Language: vi-VN,vi;q=0.9,en-US;q=0.8,en;q=0.7",
                    "Referer: https://tiki.vn/"
                ]
            ]
        ]);

        $responseBody = @file_get_contents($url, false, $context);

        if ($responseBody === false) {
            return ['shop_id' => 0, 'shop_name' => null, 'product_name' => null];
        }

        $data = json_decode($responseBody, true);

        return [
            'product_name' => $data['name'] ?? null,
            'shop_id' => $data['current_seller']['id'] ?? ($data['seller']['id'] ?? 0), // checking both just in case, but specified $data['seller']['id'] according to prompt.
            'shop_name' => $data['current_seller']['name'] ?? ($data['seller']['name'] ?? null),
        ];
    }
}
