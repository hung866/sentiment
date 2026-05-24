import sys
import json
import re
import requests

def log_debug(msg):
    print(f"DEBUG: {msg}", file=sys.stderr)

def crawl_lazada(url):
    try:
        # 1. Trích xuất item_id từ URL
        # Lazada URL thường có dạng: ...-i123456789-s987654321.html
        match = re.search(r'-i(\d+)-', url)
        if not match:
            # Tham số query fallback
            match = re.search(r'item_id=(\d+)', url)
            
        if not match:
            # Cuối cùng tìm chuỗi toàn số ở part uri (hiếm gặp nhưng có thể)
            log_debug("Không nhận diện được ID Sản phẩm. Hệ thống sẽ thử quét toàn bộ số trong đuôi URL.")
            match = re.search(r'i(\d{8,})', url)
            
        if not match:
            log_debug("Thất bại: Không tìm thấy Item ID hợp lệ trong phần dẫn xuất url.")
            return []
            
        item_id = match.group(1)
        log_debug(f"Đã lấy item_id: {item_id}")
        
        # 2. Xây dựng Request API
        log_debug("Đang gọi API Lazada...")
        api_url = f"https://my.lazada.vn/pdp/review/getReviewList?itemId={item_id}&pageSize=20&pageNo=1"
        
        headers = {
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36",
            "Accept": "application/json, text/plain, */*",
            "Accept-Language": "vi-VN,vi;q=0.9,en-US;q=0.8,en;q=0.7",
            "Referer": url,
            "Origin": "https://www.lazada.vn"
        }
        
        try:
            response = requests.get(api_url, headers=headers, timeout=15)
        except requests.exceptions.RequestException as e:
            log_debug(f"Lỗi mạng HTTP khi kết nối API: {e}")
            return []
            
        if response.status_code != 200:
            log_debug(f"Mã lỗi từ máy chủ API: {response.status_code}")
            return []
            
        # 3. Parse JSON Kết quả
        try:
            data = response.json()
        except ValueError:
            log_debug("Lỗi phân tích cú pháp JSON! API trả về mã nguồn HTML do bị chặn Anti-bot.")
            return []

        parsed_comments = []
        if 'model' in data and 'items' in data['model']:
            items = data['model']['items']
            for item in items:
                comment_text = item.get('reviewContent', '')
                rating = item.get('rating', 0)
                user = item.get('buyerName', 'Người dùng ẩn danh')
                
                # Lazada đôi khi trả về comment rỗng chỉ có số sao
                if not comment_text:
                    import uuid
                    comment_text = f"[Chỉ đánh giá {rating} sao - ID: {uuid.uuid4().hex[:8]}]"
                    
                parsed_comments.append({
                    "comment": comment_text,
                    "rating": int(rating),
                    "user": user
                })
                
            log_debug(f"Số comment lấy được: {len(parsed_comments)}")
            return parsed_comments
        else:
            log_debug("Không tìm thấy cấu trúc dữ liệu bình luận hợp lệ trong Payload JSON.")
            return []
            
    except Exception as e:
        import traceback
        return {
            "error": str(e),
            "trace": traceback.format_exc()
        }

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Vui lòng truyền một tham số đường dẫn URL Lazada."}))
        sys.exit(1)
        
    url_input = sys.argv[1]
    result = crawl_lazada(url_input)
    print(json.dumps(result))
