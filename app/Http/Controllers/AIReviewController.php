<?php

namespace App\Http\Controllers;

use App\Models\AIReviewChat;
use App\Models\Comment;
use App\Models\Product;
use App\Services\GroqReviewService;
use Illuminate\Http\Request;

class AIReviewController extends Controller
{
    public function chat(Request $request, string $product)
    {
        $resolvedProduct = $this->resolveProduct($product, $request->query('shop_id'), $request->query('product_db_id'));

        abort_if(!$resolvedProduct, 404, 'Không tìm thấy sản phẩm.');

        return view('ai-review.chat', [
            'product' => $resolvedProduct,
            'productId' => $resolvedProduct->product_id,
            'shopId' => $resolvedProduct->shop_id,
            'shopName' => $resolvedProduct->shop_name,
        ]);
    }

    public function ask(Request $request, GroqReviewService $groqReviewService)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'shop_id' => ['nullable', 'integer'],
            'product_db_id' => ['nullable', 'integer'],
            'question' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $product = $this->resolveProduct(
            (string) $validated['product_id'],
            $validated['shop_id'] ?? null,
            $validated['product_db_id'] ?? null
        );

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm đã crawl.',
            ], 404);
        }

        $commentQuery = Comment::where('product_id', $product->id)
            ->whereNotNull('comment')
            ->where('comment', '!=', '');

        $hasFiltered = Comment::where('product_id', $product->id)->whereNotNull('is_spam')->exists();

        if ($hasFiltered) {
            $commentQuery->where('is_spam', false);
        }

        $comments = $commentQuery->latest()->limit(30)->get();

        if ($comments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm này chưa có bình luận để phân tích.',
                'error' => 'Sản phẩm này chưa có bình luận để phân tích.',
            ], 400);
        }

        try {
            $answer = $groqReviewService->answerQuestion($comments, $validated['question']);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }

        AIReviewChat::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'question' => $validated['question'],
            'answer' => $answer,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'answer' => $hasFiltered
                    ? $answer
                    : "Gợi ý: Bạn nên lọc bình luận rác trước để kết quả trả lời chính xác hơn.\n\n" . $answer,
                'product_id' => $product->product_id,
                'shop_id' => $product->shop_id,
            ],
        ]);
    }

    private function resolveProduct(string $productRef, $shopId = null, $productDbId = null): ?Product
    {
        if ($productDbId) {
            $product = Product::find($productDbId);

            if ($product) {
                return $product;
            }
        }

        if ($shopId !== null && $shopId !== '') {
            return Product::where('product_id', $productRef)
                ->where('shop_id', $shopId)
                ->latest()
                ->first();
        }

        $product = Product::find($productRef);

        if ($product) {
            return $product;
        }

        return Product::where('product_id', $productRef)->latest()->first();
    }
}
