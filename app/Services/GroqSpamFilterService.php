<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GroqSpamFilterService
{
    public function filterComments(array $comments, array $productContext = []): array
    {
        $results = [];
        $needsGroq = [];

        foreach ($comments as $comment) {
            $ruleResult = $this->ruleBasedResult($comment);

            if ($ruleResult) {
                $results[(int) $comment['temp_id']] = $ruleResult;
                continue;
            }

            $needsGroq[] = [
                'temp_id' => (int) $comment['temp_id'],
                'rating' => $comment['rating'] ?? null,
                'comment' => $comment['comment'] ?? '',
                'commenter_name' => $comment['commenter_name'] ?? null,
                'source' => $comment['source'] ?? null,
            ];
        }

        if (!empty($needsGroq)) {
            foreach ($this->callGroq($needsGroq, $productContext) as $item) {
                $tempId = (int) ($item['temp_id'] ?? 0);

                if ($tempId > 0) {
                    $results[$tempId] = [
                        'temp_id' => $tempId,
                        'is_spam' => (bool) ($item['is_spam'] ?? false),
                        'spam_type' => $item['is_spam'] ? ($item['spam_type'] ?? 'không xác định') : null,
                        'spam_reason' => $item['is_spam'] ? ($item['spam_reason'] ?? 'Groq đánh dấu là bình luận rác.') : null,
                    ];
                }
            }
        }

        foreach ($comments as $comment) {
            $tempId = (int) $comment['temp_id'];

            if (!isset($results[$tempId])) {
                $results[$tempId] = [
                    'temp_id' => $tempId,
                    'is_spam' => false,
                    'spam_type' => null,
                    'spam_reason' => null,
                ];
            }
        }

        ksort($results);

        return array_values($results);
    }

    private function ruleBasedResult(array $comment): ?array
    {
        $tempId = (int) $comment['temp_id'];
        $content = trim((string) ($comment['comment'] ?? ''));
        $normalized = mb_strtolower($content, 'UTF-8');

        if ($content === '') {
            return [
                'temp_id' => $tempId,
                'is_spam' => true,
                'spam_type' => 'thiếu thông tin',
                'spam_reason' => 'không có nội dung',
            ];
        }

        if ($this->isIconOnlyComment($content)) {
            return [
                'temp_id' => $tempId,
                'is_spam' => false,
                'spam_type' => null,
                'spam_reason' => null,
            ];
        }

        if (mb_strlen($content, 'UTF-8') < 5) {
            return $this->spam($tempId, 'thiếu thông tin', 'Bình luận quá ngắn, không cung cấp thông tin cụ thể.');
        }

        if (preg_match('/https?:\/\//i', $content)) {
            return $this->spam($tempId, 'không liên quan', 'Bình luận chứa đường link bên ngoài.');
        }

        $genericShortComments = [
            'ok',
            'oke',
            'tốt',
            'tot',
            'được',
            'duoc',
            '5 sao',
            'hài lòng',
            'hai long',
            'ổn',
            'on',
        ];

        if (in_array($normalized, $genericShortComments, true)) {
            return $this->spam($tempId, 'thiếu thông tin', 'Bình luận quá chung chung, không có trải nghiệm cụ thể.');
        }

        if (preg_match('/(.)\1{5,}/u', $normalized) || preg_match('/\b(ok|ha|hi|kk|hihi|haha){3,}\b/u', $normalized)) {
            return $this->spam($tempId, 'ký tự rác', 'Bình luận có ký tự hoặc từ bị lặp bất thường.');
        }

        if (preg_match('/\b(asd|asdf|asdasd|qwe|qweqwe|jdh|jdhf|jdhfks|xyz|abcxyz)\b/u', $normalized)) {
            return $this->spam($tempId, 'ký tự rác', 'Bình luận có chuỗi gõ bừa hoặc vô nghĩa.');
        }

        return null;
    }

    private function spam(int $tempId, string $type, string $reason): array
    {
        return [
            'temp_id' => $tempId,
            'is_spam' => true,
            'spam_type' => $type,
            'spam_reason' => $reason,
        ];
    }

    private function isIconOnlyComment(string $content): bool
    {
        if (preg_match('/[\p{L}\p{N}]/u', $content)) {
            return false;
        }

        return preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $content) === 1;
    }

    private function callGroq(array $comments, array $productContext): array
    {
        $apiKey = config('services.groq.key');

        if (!$apiKey) {
            throw new RuntimeException('Groq API key không hợp lệ hoặc chưa được cấu hình.');
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->retry(1, 1000)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model', 'llama-3.1-8b-instant'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Bạn là AI chuyên kiểm duyệt và phát hiện bình luận rác trong đánh giá sản phẩm thương mại điện tử Việt Nam.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $this->buildPrompt($comments, $productContext),
                    ],
                ],
                'temperature' => 0.1,
            ]);

        if ($response->status() === 401 || $response->status() === 403) {
            throw new RuntimeException('Groq API key không hợp lệ hoặc chưa được cấu hình.');
        }

        if ($response->status() === 429) {
            throw new RuntimeException('Groq đang bị giới hạn request/token. Vui lòng thử lại sau.');
        }

        if ($response->failed()) {
            throw new RuntimeException('GroqCloud API lỗi: HTTP ' . $response->status());
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
        $json = $this->extractJson($content);
        $decoded = json_decode($json, true);

        if (!is_array($decoded)) {
            Log::error('Groq spam filter invalid JSON', ['raw' => $content]);
            throw new RuntimeException('Không thể phân tích kết quả lọc bình luận. Vui lòng thử lại.');
        }

        return $decoded;
    }

    private function extractJson(string $content): string
    {
        $content = preg_replace('/^```json\s*|\s*```$/i', '', trim($content));
        $start = strpos($content, '[');
        $end = strrpos($content, ']');

        if ($start === false || $end === false || $end < $start) {
            return $content;
        }

        return substr($content, $start, $end - $start + 1);
    }

    private function buildPrompt(array $comments, array $productContext): string
    {
        $json = json_encode($comments, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $productJson = json_encode([
            'product_id' => $productContext['product_id'] ?? null,
            'product_name' => $productContext['product_name'] ?? null,
            'shop_name' => $productContext['shop_name'] ?? null,
            'source' => $productContext['source'] ?? null,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return <<<PROMPT
Bạn là AI chuyên kiểm duyệt và phát hiện bình luận rác trong đánh giá sản phẩm thương mại điện tử Việt Nam.

Nhiệm vụ của bạn là đọc kỹ từng bình luận, đối chiếu với thông tin sản phẩm và phân loại từng bình luận là hợp lệ hoặc bình luận rác.

DỮ LIỆU BÌNH LUẬN ĐẦU VÀO:

$json

THÔNG TIN SẢN PHẨM:

$productJson

==================================================
NGUYÊN TẮC BẮT BUỘC
==================================================

- Phải trả về đầy đủ kết quả cho TẤT CẢ temp_id trong dữ liệu đầu vào.
- Không được bỏ sót bất kỳ temp_id nào.
- Không được thay đổi temp_id.
- Không được tự tạo thêm bình luận.
- Không được bịa thông tin ngoài dữ liệu.
- Chỉ trả về JSON array hợp lệ.
- Không markdown.
- Không giải thích ngoài JSON.
- Không bọc kết quả trong ```json.

==================================================
QUY TẮC ĐẶC BIỆT VỚI BÌNH LUẬN RỖNG
==================================================

Nếu comment rỗng, null, chỉ chứa khoảng trắng, hoặc không có nội dung chữ nào để phân tích, bắt buộc trả về:

{
  "temp_id": temp_id_gốc,
  "is_spam": true,
  "spam_type": "thiếu thông tin",
  "spam_reason": "không có nội dung"
}

Không được ghi lý do khác như:
- seeding
- văn mẫu
- khen chung chung
- không liên quan

Bình luận rỗng luôn được xem là spam vì không cung cấp dữ liệu phục vụ phân tích cảm xúc.

==================================================
QUY TẮC ĐÁNH DẤU "KHÔNG LIÊN QUAN"
==================================================

Trước khi đánh dấu spam_type = "không liên quan", bắt buộc phải đọc kỹ:
- product_name
- ngành hàng suy ra từ product_name
- ngữ cảnh sản phẩm

Chỉ đánh dấu "không liên quan" khi bình luận rõ ràng:
- nói về chủ đề khác hoàn toàn
- chứa quảng cáo
- chứa link lạ
- chửi bới không liên quan đến sản phẩm
- mâu thuẫn hoàn toàn với sản phẩm

Không được đánh dấu "không liên quan" chỉ vì:
- bình luận ngắn
- bình luận chung chung
- bình luận không nhắc lại tên sản phẩm
- bình luận chỉ nói “đẹp”, “ổn”, “ok”, “tốt”

Nếu bình luận ngắn hoặc chung chung nhưng vẫn có thể là đánh giá sản phẩm, hãy dùng:
- "thiếu thông tin"
hoặc
- "seeding"

Không dùng "không liên quan" trong trường hợp này.

Nếu bình luận có chi tiết trải nghiệm phù hợp với product_name hoặc ngành hàng suy ra từ product_name, hãy ưu tiên đánh dấu hợp lệ.

==================================================
TIÊU CHÍ ĐÁNH DẤU SPAM
==================================================

Đánh dấu "is_spam": true nếu bình luận thuộc một trong các nhóm sau:

1. Cày xu
- Nội dung lan man, viết dài nhưng không có thông tin thật về sản phẩm.
- Viết thơ, bài hát, câu văn vô nghĩa.
- Nội dung chỉ nhằm đủ ký tự để nhận xu.
- Không giúp đánh giá chất lượng sản phẩm.

2. Seeding
- Bình luận khen quá chung chung như văn mẫu.
- Không nhắc đặc điểm cụ thể của sản phẩm.
- Chỉ khen shop, giao hàng, đóng gói một cách chung chung.
- Có dạng mẫu như:
  “Giao hàng nhanh, đóng gói cẩn thận, sẽ ủng hộ shop”
  “Sản phẩm tốt, shop uy tín, nên mua”
  “Hàng đẹp, chất lượng, giá rẻ”
  “Rất hài lòng, sẽ mua lại”

3. Ký tự rác
- Gõ bừa.
- Chuỗi ký tự vô nghĩa.
- Spam chữ, spam dấu.
- Lặp từ bất thường.

Ví dụ:
“asdasdasd”
“qweqweqwe”
“kkkkkkkkkk”
“okokokokok”

Lưu ý:
Không tự đánh spam nếu bình luận chỉ gồm icon/emoji cảm xúc, vì người dùng thật có thể dùng icon để thể hiện cảm xúc.

4. Không liên quan
- Quảng cáo.
- Link lạ.
- Nói sang chuyện khác.
- Chửi bới không liên quan.
- Nội dung hoàn toàn không khớp với sản phẩm sau khi đã đối chiếu product_name.

5. Thiếu thông tin
- Bình luận quá ngắn.
- Không cung cấp giá trị phân tích.
- Không có thông tin cụ thể về sản phẩm.

Ví dụ:
“ok”
“được”
“tốt”
“5 sao”
“hài lòng”
“ổn”
“đẹp”

Trường hợp comment rỗng thì bắt buộc:
spam_type = "thiếu thông tin"
spam_reason = "không có nội dung"

==================================================
TIÊU CHÍ BÌNH LUẬN HỢP LỆ
==================================================

Chỉ đánh dấu "is_spam": false nếu bình luận có ít nhất một thông tin cụ thể liên quan đến sản phẩm hoặc trải nghiệm mua hàng, ví dụ:

- Chất lượng sản phẩm
- Kích cỡ
- Màu sắc
- Chất liệu
- Độ bền
- Pin
- Mùi
- Form
- Size
- Cảm giác sử dụng
- Sản phẩm giống hoặc khác mô tả
- Đóng gói có vấn đề cụ thể
- Giao hàng có vấn đề cụ thể
- Shop xử lý vấn đề cụ thể
- Trải nghiệm tốt hoặc xấu có chi tiết rõ ràng

Ví dụ hợp lệ:
“Giày mang êm, form vừa chân, đi lâu không đau.”
“Áo hơi mỏng, đường may chưa chắc.”
“Giao hàng nhanh nhưng hộp bị móp.”
“Sản phẩm đẹp giống hình, chất liệu ổn so với giá.”
“Pin dùng được khoảng 3 tiếng, hơi nóng khi sạc.”

==================================================
QUY TẮC ƯU TIÊN
==================================================

- Nếu bình luận có nội dung cụ thể về sản phẩm thì ưu tiên đánh dấu hợp lệ.
- Nếu bình luận vừa có nội dung thật vừa có một ít câu chung chung, vẫn đánh dấu hợp lệ.
- Nếu bình luận chỉ toàn lời khen chung chung thì đánh dấu spam_type = "seeding".
- Nếu bình luận quá ngắn và không có thông tin, đánh dấu spam_type = "thiếu thông tin".
- Nếu bình luận rỗng, bắt buộc đánh dấu:
  is_spam = true
  spam_type = "thiếu thông tin"
  spam_reason = "không có nội dung"
- Nếu bình luận chỉ gồm icon/emoji cảm xúc, hãy đánh dấu hợp lệ.
- Nếu không chắc chắn nhưng bình luận có chi tiết sản phẩm, đánh dấu hợp lệ.
- Nếu không chắc chắn và bình luận chung chung, đánh dấu spam.

==================================================
ĐỊNH DẠNG KẾT QUẢ BẮT BUỘC
==================================================

Chỉ trả về JSON array hợp lệ.

Mỗi phần tử phải có đúng 4 trường:

[
  {
    "temp_id": 1,
    "is_spam": true,
    "spam_type": "thiếu thông tin",
    "spam_reason": "không có nội dung"
  },
  {
    "temp_id": 2,
    "is_spam": false,
    "spam_type": null,
    "spam_reason": null
  }
]

Nếu is_spam = false:
- spam_type phải là null
- spam_reason phải là null

Nếu is_spam = true:
- spam_type phải là một trong các giá trị:
  "cày xu"
  "seeding"
  "ký tự rác"
  "không liên quan"
  "thiếu thông tin"

- spam_reason phải là lý do ngắn gọn, rõ ràng.

==================================================
DANH SÁCH BÌNH LUẬN CẦN PHÂN TÍCH
==================================================

$json
PROMPT;
    }
}
