<?php

namespace App\Http\Controllers;

use App\Http\Controllers\GeminiController;
use App\Models\Comment;
use App\Models\Product;
use App\Services\GroqSpamFilterService;
use App\Services\TikiCrawler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CrawlController extends Controller
{
    public function index()
    {
        if (session()->has('pending_comments')) {
            $pendingProduct = session('pending_product');

            return view('dashboard', [
                'pendingComments' => collect(session('pending_comments')),
                'pendingProduct' => $pendingProduct,
                'pendingSource' => session('pending_source'),
                'productId' => $pendingProduct['product_id'] ?? null,
                'shopId' => $pendingProduct['shop_id'] ?? null,
                'shopName' => $pendingProduct['shop_name'] ?? null,
            ]);
        }

        $lastProductId = session('last_product_id');
        $lastShopId = session('last_shop_id', 0);

        if ($lastProductId) {
            $product = Product::where('product_id', $lastProductId)
                ->where('shop_id', $lastShopId)
                ->first();

            if ($product) {
                $comments = $product->comments()->with('sellerReply')->get();
                $analysis = \App\Models\ProductAiAnalysis::where('product_id', $product->id)->first();

                return view('dashboard', [
                    'comments' => $comments,
                    'productId' => $lastProductId,
                    'shopId' => $product->shop_id,
                    'shopName' => $product->shop_name,
                    'summary' => $analysis ? $analysis->summary : null,
                    'averageRating' => $analysis ? $analysis->average_rating : null,
                    'sentimentLabel' => $analysis ? $analysis->sentiment_label : null,
                ]);
            }
        }

        return view('dashboard');
    }

    public function resetDisplay()
    {
        session()->forget([
            'last_product_id',
            'last_shop_id',
            'comments',
            'product',
            'summary',
            'average_rating',
            'sentiment_label',
            'total_comments',
            'current_product',
            'crawl_result',
            'pending_comments',
            'pending_product',
            'pending_source',
            'status',
            'success',
            'error',
            '_old_input',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Đã làm mới dữ liệu hiển thị.');
    }

    public function crawl(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
        ]);

        $productIdInput = $request->product_id;
        $productId = null;

        if (preg_match('/-p(\d+)\.html/', $productIdInput, $matches)) {
            $productId = (int) $matches[1];
        } elseif (is_numeric($productIdInput)) {
            $productId = (int) $productIdInput;
        } else {
            return redirect()->back()->with('error', 'Link hoặc ID sản phẩm Tiki không hợp lệ.');
        }

        $crawler = new TikiCrawler();
        $productDetails = $crawler->getProductDetails($productId);
        $commentsData = $crawler->getComments($productId);

        $pendingProduct = [
            'product_id' => $productId,
            'shop_id' => $productDetails['shop_id'] ?? 0,
            'shop_name' => $productDetails['shop_name'] ?? null,
            'product_name' => $productDetails['product_name'] ?? null,
            'source' => 'tiki',
        ];

        $pendingComments = $this->normalizePendingComments($commentsData, 'tiki');

        session()->forget(['last_product_id', 'last_shop_id']);
        session([
            'pending_comments' => $pendingComments,
            'pending_product' => $pendingProduct,
            'pending_source' => 'tiki',
        ]);

        return view('dashboard', [
            'pendingComments' => collect($pendingComments),
            'pendingProduct' => $pendingProduct,
            'pendingSource' => 'tiki',
            'productId' => $pendingProduct['product_id'],
            'shopId' => $pendingProduct['shop_id'],
            'shopName' => $pendingProduct['shop_name'],
            'status' => empty($pendingComments)
                ? 'Sản phẩm chưa có đánh giá.'
                : 'Đã crawl tạm ' . count($pendingComments) . ' bình luận từ Tiki. Hãy bấm Lọc bình luận để lưu vào database.',
        ]);
    }

    public function filterAndSave(GroqSpamFilterService $spamFilterService)
    {
        $pendingComments = session('pending_comments', []);
        $pendingProduct = session('pending_product');

        if (empty($pendingComments) || empty($pendingProduct)) {
            return redirect()->route('dashboard')->with('error', 'Không có bình luận tạm thời để lọc.');
        }

        try {
            $filterResults = collect($spamFilterService->filterComments($pendingComments, $pendingProduct))->keyBy('temp_id');
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('dashboard')->with('error', $e->getMessage());
        }

        $product = Product::updateOrCreate(
            [
                'product_id' => $pendingProduct['product_id'],
                'shop_id' => $pendingProduct['shop_id'] ?? 0,
            ],
            [
                'shop_name' => $pendingProduct['shop_name'] ?? null,
                'name' => $pendingProduct['product_name'] ?? null,
                'user_id' => session('user_id') ?? (Auth::check() ? Auth::user()->user_id : 'guest'),
            ]
        );

        foreach ($pendingComments as $pendingComment) {
            $result = $filterResults->get($pendingComment['temp_id'], [
                'is_spam' => false,
                'spam_type' => null,
                'spam_reason' => null,
            ]);

            Comment::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'comment' => $pendingComment['comment'],
                    'commenter_name' => $pendingComment['commenter_name'],
                    'rating' => $pendingComment['rating'],
                    'source' => $pendingComment['source'],
                ],
                [
                    'user_id' => session('user_id') ?? (Auth::check() ? Auth::user()->user_id : 'guest'),
                    'is_spam' => (bool) ($result['is_spam'] ?? false),
                    'spam_type' => $result['spam_type'] ?? null,
                    'spam_reason' => $result['spam_reason'] ?? null,
                ]
            );
        }

        session()->forget(['pending_comments', 'pending_product', 'pending_source']);
        session([
            'last_product_id' => $product->product_id,
            'last_shop_id' => $product->shop_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Đã lọc và lưu bình luận thành công.');
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $productId = $request->product_id;

        $geminiController = new GeminiController();
        $geminiController->analyzeComments(new Request(['product_id' => $productId]));

        return redirect()->back()->with('status', 'Đã tạo tóm tắt thành công!');
    }

    public function summaryIndex()
    {
        $products = Product::whereHas('comments')
            ->with(['productAiAnalysis', 'comments'])
            ->latest()
            ->get();

        return view('summary-index', compact('products'));
    }

    public function summary($productId, $shopId)
    {
        $product = Product::where('product_id', $productId)->where('shop_id', $shopId)->firstOrFail();
        $analysis = \App\Models\ProductAiAnalysis::where('product_id', $product->id)->first();

        if (!$analysis) {
            $geminiController = new GeminiController();
            $geminiController->analyzeComments(new Request(['product_id' => $product->product_id]));
            $analysis = \App\Models\ProductAiAnalysis::where('product_id', $product->id)->first();
        }

        $totalComments = $product->comments()->count();
        $spamComments = $product->comments()->where('is_spam', true)->count();
        $validComments = max($totalComments - $spamComments, 0);

        return view('summary', [
            'summary' => $analysis ? $analysis->summary : 'No summary available',
            'productId' => $productId,
            'shopId' => $shopId,
            'shopName' => $product->shop_name,
            'userId' => $product->user_id,
            'averageRating' => $analysis ? $analysis->average_rating : null,
            'totalComments' => $totalComments,
            'validComments' => $validComments,
            'spamComments' => $spamComments,
            'spamRate' => $totalComments > 0 ? round(($spamComments / $totalComments) * 100, 1) : 0,
            'hasSpamFilter' => $totalComments > 0,
        ]);
    }

    public function crawlLazada(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        $url = $request->url;
        $shopId = 0;
        $productId = hexdec(substr(md5($url), 0, 8));
        $shopName = 'Lazada Shop';
        $productName = $this->extractLazadaProductName($url);

        if (preg_match('/-i(\d+)-/', $url, $matches)) {
            $productId = $matches[1];
        } elseif (preg_match('/item_id=(\d+)/', $url, $matches)) {
            $productId = $matches[1];
        }

        $pythonPath = 'C:\\Users\\Vivobook\\AppData\\Local\\Programs\\Python\\Python311\\python.exe';
        $scriptPath = base_path('lazada_crawler.py');
        $cmd = escapeshellcmd($pythonPath) . ' ' . escapeshellarg($scriptPath) . ' ' . escapeshellarg($url);

        $output = shell_exec($cmd);

        if (!$output) {
            return redirect()->back()->with('error', 'Lỗi: Không thể chạy script Python Lazada.');
        }

        $commentsData = json_decode(trim($output), true);

        if (json_last_error() !== JSON_ERROR_NONE || isset($commentsData['error'])) {
            $errMsg = $commentsData['error'] ?? 'Dữ liệu Lazada trả về lỗi JSON. Có thể API bị thay đổi.';
            return redirect()->back()->with('error', 'Lỗi khi crawl Lazada: ' . $errMsg);
        }

        if (empty($commentsData)) {
            return redirect()->back()->with('error', 'Không tìm thấy bình luận nào từ link Lazada này.');
        }

        $pendingProduct = [
            'product_id' => $productId,
            'shop_id' => $shopId,
            'shop_name' => $shopName,
            'product_name' => $productName,
            'source' => 'lazada',
        ];

        $pendingComments = $this->normalizePendingComments($commentsData, 'lazada');

        session()->forget(['last_product_id', 'last_shop_id']);
        session([
            'pending_comments' => $pendingComments,
            'pending_product' => $pendingProduct,
            'pending_source' => 'lazada',
        ]);

        return view('dashboard', [
            'pendingComments' => collect($pendingComments),
            'pendingProduct' => $pendingProduct,
            'pendingSource' => 'lazada',
            'productId' => $productId,
            'shopId' => $shopId,
            'shopName' => $shopName,
            'status' => 'Đã crawl tạm ' . count($pendingComments) . ' bình luận từ Lazada. Hãy bấm Lọc bình luận để lưu vào database.',
        ]);
    }

    private function normalizePendingComments(array $commentsData, string $source): array
    {
        $normalized = [];
        $index = 1;

        foreach ($commentsData as $item) {
            $content = trim((string) ($item['content'] ?? $item['comment'] ?? ''));

            $normalized[] = [
                'temp_id' => $index,
                'rating' => (int) ($item['rating'] ?? 0),
                'comment' => $content,
                'commenter_name' => $item['commenter_name'] ?? ($item['user'] ?? 'Người dùng ẩn danh'),
                'source' => $source,
            ];

            $index++;
        }

        return $normalized;
    }

    private function extractLazadaProductName(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (!$path) {
            return null;
        }

        $slug = basename($path);
        $slug = preg_replace('/-i\d+.*$/', '', $slug);
        $slug = preg_replace('/\.html$/', '', $slug);
        $slug = trim(str_replace('-', ' ', (string) $slug));

        return $slug !== '' ? mb_convert_case($slug, MB_CASE_TITLE, 'UTF-8') : null;
    }
}
