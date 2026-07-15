<?php
// Nhúng file kết nối CSDL. Dấu '../' nghĩa là lùi ra thư mục cha một cấp để tìm thư mục DBconnect
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL để lấy dữ liệu
$sql = "SELECT c.category_name, COUNT(p.product_id) AS total_products 
        FROM categories c 
        -- Dùng LEFT JOIN để lấy tất cả loại hàng, kể cả loại chưa có sản phẩm nào
        LEFT JOIN products p ON c.category_id = p.category_id 
        -- Nhóm các kết quả lại theo tên loại hàng để đếm số lượng
        GROUP BY c.category_name";

// Chuẩn bị câu lệnh SQL (Đây là cơ chế bảo mật của PDO giúp chống hack SQL Injection)
$stmt = $pdo->prepare($sql);

// Thực thi (chạy) câu lệnh SQL vừa chuẩn bị
$stmt->execute();

// Lấy toàn bộ dữ liệu trả về từ CSDL và lưu vào biến $results dưới dạng mảng kết hợp (PDO::FETCH_ASSOC)
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 1</title>
</head>
<body>
    <h2>Bài 1: Thống kê số lượng sản phẩm trong từng loại hàng</h2>
    
    <!-- Tạo bảng HTML với viền (border), khoảng cách chữ (cellpadding) -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <!-- Tiêu đề của các cột trong bảng -->
            <th>Tên loại hàng</th>
            <th>Số lượng sản phẩm</th>
        </tr>
        
        <!-- Dùng vòng lặp foreach để duyệt qua từng dòng dữ liệu (từng mảng con) trong biến $results -->
        <?php foreach ($results as $row): ?>
        <tr>
            <!-- 
                In dữ liệu ra màn hình bằng cú pháp ngắn gọn 
                Hàm htmlspecialchars() dùng để biến đổi các ký tự đặc biệt thành văn bản thuần, 
                giúp trang web không bị lỗi giao diện hoặc bị hacker chèn mã độc (XSS).
            -->
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td><?= htmlspecialchars($row['total_products']) ?></td>
        </tr>
        <?php endforeach; ?> <!-- Kết thúc vòng lặp -->
        
    </table>
</body>
</html>