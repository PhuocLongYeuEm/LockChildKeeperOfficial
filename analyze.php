<?php
header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents("php://input"), true);
$text = trim($input["text"] ?? "");

if (!$text) {
  echo json_encode(["error" => "Không có nội dung để phân tích."]);
  exit;
}

// 🧠 Prompt nâng cao gửi đến Gemini
$payload = [
  "contents" => [[
    "parts" => [[
      "text" => "Bạn là hệ thống cảnh báo an toàn trực tuyến có độ nhạy cao. 
Phân tích đoạn văn hoặc tin nhắn sau và đánh giá chi tiết:
1️⃣ Phát hiện các dấu hiệu dụ dỗ, gạ gẫm, mời gọi, hứa hẹn tiền bạc, đầu tư, yêu cầu riêng tư, hoặc lừa đảo.
2️⃣ Nếu phát hiện, đánh giá mức độ rủi ro là 'Cao' hoặc 'Nguy hiểm' — tuyệt đối không để là 'Trung bình'.
3️⃣ Nếu không có, để 'Thấp'.
4️⃣ Trả về kết quả ở định dạng JSON gồm:
   - noidung_goc
   - doc_hai
   - ngon_ngu
   - cam_xuc
   - muc_do_rui_ro (Thấp, Trung bình, Cao, Nguy hiểm)
   - ket_luan

Đoạn văn: \"$text\""
    ]]
  ]]
];

// 🔐 API KEY — thay bằng key của bạn
$API_KEY = "AIzaSyCtQv0p4RP4eLrl1N7_vR8dw2pjI1Xs7kw"; 

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $API_KEY;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);

if (curl_errno($ch)) {
  echo json_encode(["error" => "Lỗi kết nối đến Gemini: " . curl_error($ch)]);
  exit;
}
curl_close($ch);

// 📦 Xử lý kết quả trả về từ Gemini
$result = json_decode($response, true);
$rawText = $result["candidates"][0]["content"]["parts"][0]["text"] ?? "";

if (!$rawText) {
  echo json_encode(["error" => "Không có phản hồi hợp lệ từ Gemini."]);
  exit;
}

// 🧩 Làm sạch kết quả JSON trả về
$cleaned = trim($rawText);
$cleaned = preg_replace('/```json|```/i', '', $cleaned);
$data = json_decode($cleaned, true);

// Nếu AI không trả về JSON chuẩn → tạo mẫu fallback
if (!is_array($data)) {
  $data = [
    "noidung_goc" => $text,
    "doc_hai" => "Không xác định",
    "ngon_ngu" => "Không rõ",
    "cam_xuc" => "Không rõ",
    "muc_do_rui_ro" => "Trung bình",
    "ket_luan" => "Phản hồi không ở định dạng JSON, dùng kết quả mặc định."
  ];
}

// 🚨 Bổ sung kiểm tra từ khóa nguy hiểm (tự tăng mức rủi ro)
$keywords = [
  "nhận tiền", "cho tiền", "chuyển khoản", "link", "gửi link", 
  "bí mật", "riêng tư", "gặp riêng", "đầu tư", "nạp thẻ", "click vào đây", 
  "gửi ảnh", "không nói với ai", "mật khẩu", "trò chuyện riêng"
];

foreach ($keywords as $word) {
  if (stripos($text, $word) !== false) {
    $data["muc_do_rui_ro"] = "Nguy hiểm";
    $data["ket_luan"] = "Phát hiện dấu hiệu dụ dỗ, gạ gẫm hoặc lừa đảo rõ ràng (từ khóa: {$word}).";
    break;
  }
}

// ✅ Trả kết quả về cho frontend
echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
