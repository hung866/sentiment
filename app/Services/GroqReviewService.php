<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GroqReviewService
{
    public function answerQuestion(Collection $comments, string $question): string
    {
        $apiKey = config('services.groq.key');

        if (!$apiKey) {
            throw new RuntimeException('Chưa cấu hình GROQ_API_KEY trong .env.');
        }

        $prompt = $this->buildPrompt($comments, $question);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->retry(1, 1000)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.chat_model', config('services.groq.model', 'llama-3.1-8b-instant')),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Bạn là trợ lý AI chuyên phân tích đánh giá sản phẩm thương mại điện tử.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.4,
            ]);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message');
            throw new RuntimeException($message ?: 'GroqCloud API lỗi: HTTP ' . $response->status());
        }

        $answer = trim((string) data_get($response->json(), 'choices.0.message.content', ''));

        if ($answer === '') {
            throw new RuntimeException('GroqCloud không trả về nội dung phân tích.');
        }

        return $answer;
    }

    private function buildPrompt(Collection $comments, string $question): string
    {
        $context = $comments->map(function ($comment, int $index) {
            $name = $comment->commenter_name ?: 'Khách hàng';
            $rating = $comment->rating ?? 'N/A';
            $source = $comment->source ?: 'unknown';
            $content = trim((string) $comment->comment);

            return sprintf('%d. [%s] %s - %s/5: %s', $index + 1, $source, $name, $rating, $content);
        })->implode("\n");

        return <<<PROMPT
Bạn là trợ lý AI chuyên phân tích đánh giá sản phẩm thương mại điện tử.

Dưới đây là danh sách bình luận đã thu thập từ sản phẩm:
$context

Câu hỏi của người dùng:
$question

Yêu cầu:
- Trả lời bằng tiếng Việt
- Ngắn gọn, dễ hiểu
- Chỉ dựa trên dữ liệu bình luận được cung cấp
- Không bịa thông tin ngoài dữ liệu
- Nếu dữ liệu không đủ, hãy nói rõ là chưa đủ dữ liệu
- Ưu tiên đưa ra nhận xét thực tế
PROMPT;
    }
}
