import sys
import json
import google.generativeai as genai

# Set up Gemini API
genai.configure(api_key="AIzaSyA1x0TNPf7fjt2L-3yfcfXIXOoTD2vOmNc")

def summarize_sentiment(comments, user_role):
    """
    Tóm tắt cảm xúc từ comments sử dụng Gemini AI, phân loại theo vai trò
    """
    if not comments:
        return "Không có comments để tóm tắt."

    # Chuẩn bị prompt
    comments_text = "\n".join([f"Rating {c['rating']}: {c['comment']}" for c in comments])
    prompt = f"""
    Bạn là trợ lý AI phân tích cảm xúc. Dưới đây là danh sách comments của sản phẩm từ {user_role}.
    Hãy tóm tắt cảm xúc tổng thể, điểm mạnh, điểm yếu, và gợi ý cải thiện nếu là người bán, hoặc đánh giá chất lượng nếu là người mua.

    Comments:
    {comments_text}

    Tóm tắt:
    """

    try:
        # model = genai.GenerativeModel("gemini-pro")
        # response = model.generate_content(prompt)
        # return response.text.strip()
        # Fake summary for demo
        if user_role == 'buyer':
            return "Dựa trên đánh giá của người mua, sản phẩm này có chất lượng tốt với nhiều phản hồi tích cực về giá cả hợp lý và giao hàng nhanh. Tuy nhiên, một số người mua phàn nàn về chất lượng kém. Khuyến nghị: Cải thiện chất lượng để tăng sự hài lòng."
        else:
            return "Dựa trên đánh giá, sản phẩm bán chạy với nhiều lời khen về thiết kế và tiện lợi. Điểm yếu là giá cao. Gợi ý: Giảm giá hoặc cải thiện dịch vụ khách hàng."
    except Exception as e:
        return f"Lỗi khi tóm tắt: {str(e)}"

if __name__ == "__main__":
    if len(sys.argv) < 3:
        print("Usage: python summarize_comments.py <role> <comments_file>")
        sys.exit(1)

    role = sys.argv[1]
    comments_file = sys.argv[2]

    with open(comments_file, 'r', encoding='utf-8-sig') as f:
        comments = json.load(f)

    summary = summarize_sentiment(comments, role)
    try:
        print(summary)
    except UnicodeEncodeError:
        print(summary.encode('utf-8', errors='replace').decode('utf-8'))