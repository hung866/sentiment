<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ProductAiAnalysis;
use App\Models\TikiCommentAnalysis;
use App\Models\Comment;
use App\Models\SellerReply;

class GeminiController extends Controller
{
    public function analyzeComments(Request $request)
    {
        // 1️⃣ LẤY DỮ LIỆU ĐẦU VÀO
        // Lấy ID từ request body
        $externalId = $request->input('product_id');
        // Tìm Product trong DB để lấy ID nội bộ
        $product = \App\Models\Product::where('product_id', $externalId)->first();

        if (!$product) {
            \Log::error("GeminiController: ❌ Không tìm thấy sản phẩm trong DB với ID: $externalId");
            return response()->json(['success' => false, 'message' => 'Sản phẩm chưa được crawl'], 404);
        }

        $internalId = $product->id;

        // 2️⃣ LẤY BÌNH LUẬN TỪ DB
        // Chỉ lấy comment có nội dung, mới nhất
        $commentQuery = Comment::where('product_id', $internalId)
            ->whereNotNull('comment')
            ->where('comment', '!=', '');

        if (Comment::where('product_id', $internalId)->whereNotNull('is_spam')->exists()) {
            $commentQuery->where('is_spam', false);
        }

        $comments = $commentQuery->latest()->get(); // Lấy hết để đảm bảo đủ dữ liệu

        $commentCount = $comments->count();

        if ($comments->isEmpty()) {
            \Log::warning("GeminiController: ⚠️ Không có bình luận nào để phân tích.");
            return response()->json([
                'success' => false,
                'message' => 'Chưa có dữ liệu bình luận nào (Hãy crawl trước)',
            ], 400);
        }

        // Gộp nội dung thành chuỗi: "[Tên]: Nội dung"
        // Giới hạn 200 comment đầu tiên nếu quá nhiều
        $text = $comments->take(200)->map(function ($c) {
            return "{$c->commenter_name}: {$c->comment}";
        })->implode("\n");

        // Xác định vai trò người dùng
        $role = auth()->check() ? auth()->user()->role : 'seller';
        
        $roleInstruction = '';
        if ($role === 'buyer') {
            $roleInstruction = "Nội dung đoạn văn cần được viết CỤ THỂ theo góc nhìn của NGƯỜI MUA (Buyer): chỉ tập trung phân tích và nhận xét về trải nghiệm sử dụng thực tế, độ bền, và chất lượng tinh túy của sản phẩm. Tuyệt đối không đứng ở góc độ người bán.";
        } else {
            $roleInstruction = "Nội dung đoạn văn cần được viết CỤ THỂ theo góc nhìn của NGƯỜI BÁN (Seller): chỉ tập trung nhận xét về khâu giao nhận, chất lượng đóng gói, dịch vụ chăm sóc khách hàng, và những điều chủ shop cần rút kinh nghiệm. Tuyệt đối không đóng vai người mua.";
        }

        // 3️⃣ PROMPT CHUẨN HÓA (TIẾNG VIỆT, KHÔNG JSON)
        $prompt = <<<PROMPT
Dựa trên các bình luận sau, hãy viết một đoạn tóm tắt cảm xúc tổng hợp thành một đoạn văn ngắn gọn, tự nhiên (KHÔNG trả về định dạng JSON).
$roleInstruction

Danh sách bình luận:
$text
PROMPT;

        // 4️⃣ GỌI API GEMINI
        $summary = '';
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
             \Log::error("GeminiController: ❌ ERR_MISSING_API_KEY - Chưa cấu hình GEMINI_API_KEY trong .env");
             return response()->json(['success' => false, 'message' => 'Lỗi cấu hình server: Thiếu API Key'], 500);
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        try {
            $response = Http::retry(3, 2000)->post($url, [
                'contents' => [[
                    'parts' => [['text' => $prompt]]
                ]]
            ]);

            if ($response->failed()) {
                \Log::error('Gemini API Error Body: ' . $response->body());
                return response()->json(['success' => false, 'message' => 'Lỗi kết nối API Gemini: ' . $response->status()], 500);
            }

            // Lấy text trả về
            $summary = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';

            if (empty($summary)) {
                \Log::warning('GeminiController: ⚠️ AI trả về nội dung rỗng!');
                return response()->json(['success' => false, 'message' => 'AI không trả về kết quả nào'], 500);
            }

        } catch (\Exception $e) {
            \Log::error('Gemini Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
        }

        // 5️⃣ TÍNH RATING VÀ SENTIMENT LABEL
        $averageRating = $comments->avg('rating');
        $averageRating = $averageRating ? round($averageRating, 1) : 0;

        $sentimentLabel = 'Kém';
        if ($averageRating >= 4) {
            $sentimentLabel = 'Tốt';
        } elseif ($averageRating >= 2.5) {
            $sentimentLabel = 'Trung bình';
        }

        // 6️⃣ LƯU VÀO DB (ProductAiAnalysis)
        ProductAiAnalysis::updateOrCreate(
            ['product_id' => $internalId], 
            [
                'summary'        => $summary,
                'average_rating' => $averageRating,
                'sentiment_label'=> $sentimentLabel,
                'total_comments' => $comments->count(),
            ]
        );

        // 7️⃣ TRẢ VỀ VIEW (JSON cho AJAX)
        return response()->json([
            'success' => true,
            'message' => 'Phân tích thành công',
            'data'    => [
                'summary' => $summary,
                'average_rating' => $averageRating,
                'sentiment_label' => $sentimentLabel
            ]
        ]);
    }

    /**
     * ✅ API CHO INSIGHT PAGE
     */
    public function getInsight($productId)
    {
        $analysis = ProductAiAnalysis::where('product_id', $productId)->first();

        if (!$analysis) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa có dữ liệu phân tích'
            ], 404);
        }

        // 📊 THỐNG KÊ CẢM XÚC
        $sentiments = TikiCommentAnalysis::where('product_id', $productId)->get();

        $sentimentStats = [
            'positive' => $sentiments->where('sentiment', 'positive')->count(),
            'neutral'  => $sentiments->where('sentiment', 'neutral')->count(),
            'negative' => $sentiments->where('sentiment', 'negative')->count(),
        ];

        return response()->json([
            'success'        => true,
            'product_id'     => $productId,
            'average_rating' => $analysis->average_rating,
            'summary'        => $analysis->summary, // Client needs to parse this JSON
            'total_comments' => $analysis->total_comments,
            'sentiments'     => $sentimentStats,
        ]);
    }

    public function generateSellerReply(Request $request)
    {
        $request->validate([
            'comment_id' => 'required|integer',
        ]);

        $commentId = $request->input('comment_id');
        $comment = Comment::find($commentId);

        if (!$comment) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy bình luận'], 404);
        }

        $role = auth()->check() ? auth()->user()->role : 'seller';

        if ($role === 'buyer') {
            $prompt = <<<PROMPT
Bạn là người mua hàng. Hãy gợi ý một câu bình luận tiếp theo tự nhiên để phản hồi lại bình luận dưới đây.
Yêu cầu:
- Trả lời với vai trò NGƯỜI MUA khác.
- Nếu bình luận tích cực (rating >= 4) → Gợi ý câu hỏi hoặc tương tác thêm (VD: "Bạn có dự định mua lại sản phẩm này không?", "Bạn thấy sản phẩm này phù hợp với ai nhất?", "Bạn có muốn thử thêm sản phẩm tương tự không?")
- Nếu bình luận tiêu cực (rating < 4) → Gợi ý góp ý hoặc hỏi thêm trải nghiệm (VD: "Bạn có thể chia sẻ rõ hơn về vấn đề gặp phải không?", "Theo bạn sản phẩm cần cải thiện điều gì?")
- KHÔNG dùng 1 format cố định, hãy sinh câu linh hoạt, đa dạng, tự nhiên.
- Chỉ trả về đoạn văn tự nhiên, ngắn gọn (1-2 câu). Không có prefix.

Nội dung bình luận hiện tại:
Khách hàng đánh giá {$comment->rating} sao.
Nhận xét: "{$comment->comment}"
PROMPT;
        } else {
            $prompt = <<<PROMPT
Bạn là người bán hàng. Hãy viết câu trả lời lịch sự cho khách hàng dựa trên bình luận sau của họ về sản phẩm của bạn.
Yêu cầu:
- Trả lời với vai trò NGƯỜI BÁN
- Lịch sự, chuyên nghiệp
- Nếu nhận xét tích cực → Cảm ơn chân thành
- Nếu nhận xét tiêu cực → Xin lỗi và đưa ra hướng xử lý/bảo hành
- Ngắn gọn, tự nhiên, mang tính con người (1-3 câu). Không có prefix.

Nội dung bình luận của khách hàng:
Khách hàng đánh giá {$comment->rating} sao.
Nhận xét: "{$comment->comment}"
PROMPT;
        }

        $replyText = '';
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json(['success' => false, 'message' => 'Lỗi server: Thiếu API Key'], 500);
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        try {
            $response = Http::retry(3, 2000)->post($url, [
                'contents' => [[
                    'parts' => [['text' => $prompt]]
                ]]
            ]);

            if ($response->failed()) {
                return response()->json(['success' => false, 'message' => 'Lỗi kết nối Gemini API'], 500);
            }

            $replyText = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';

            if (empty(trim($replyText))) {
                return response()->json(['success' => false, 'message' => 'AI trả về nội dung rỗng'], 500);
            }

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Hệ thống lỗi: ' . $e->getMessage()], 500);
        }

        $sellerReply = SellerReply::updateOrCreate(
            ['comment_id' => $commentId],
            ['reply_text' => trim($replyText)]
        );

        return response()->json([
            'success' => true,
            'message' => 'Đã tạo xong',
            'data'    => $sellerReply->reply_text
        ]);
    }
}
