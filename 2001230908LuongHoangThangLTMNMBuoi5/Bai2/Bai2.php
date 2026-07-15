<?php
// Nhúng file kết nối CSDL (nằm ở thư mục DBconnect bên ngoài)
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 2
$sql = "SELECT o.order_date, SUM(od.quantity * od.price) AS total_revenue 
        FROM orders o 
        -- Nối bảng orders (đơn hàng) với bảng order_details (chi tiết đơn) thông qua cột chung là order_id
        JOIN order_details od ON o.order_id = od.order_id 
        -- Nhóm các dữ liệu lại theo từng ngày đặt hàng (order_date)
        -- Trong lúc nhóm, hàm SUM() sẽ tự động lấy (số lượng * đơn giá) cộng dồn lại để ra tổng doanh thu trong ngày
        GROUP BY o.order_date";

// Chuẩn bị câu lệnh SQL (giúp truy vấn an toàn, chống hack)
$stmt = $pdo->prepare($sql);

// Chạy câu lệnh SQL
$stmt->execute();

// Hốt trọn bộ dữ liệu từ CSDL đem về bỏ vào biến $results dưới dạng mảng
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 2</title>
</head>
<body>
    <h2>Bài 2: Tính tổng doanh thu từng ngày</h2>
    
    <!-- Khởi tạo bảng hiển thị dữ liệu -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <!-- Hàng tiêu đề của bảng -->
            <th>Ngày đặt hàng</th>
            <th>Tổng doanh thu</th>
        </tr>
        
        <!-- Mở vòng lặp foreach để duyệt qua từng ngày (từng dòng) trong mảng $results -->
        <?php foreach ($results as $row): ?>
        <tr>
            <!-- In ngày đặt hàng ra màn hình (dùng htmlspecialchars để chuỗi in ra luôn an toàn) -->
            <td><?= htmlspecialchars($row['order_date']) ?></td>
            
            <!-- 
                In tổng doanh thu ra màn hình.
                Hàm number_format() ở đây cực kỳ hữu ích, nó tự động chèn dấu phẩy ngăn cách hàng nghìn 
                (Ví dụ: nó sẽ biến 33990000 thành 33,990,000) nhìn chuyên nghiệp hơn hẳn!
            -->
            <td><?= number_format($row['total_revenue']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?> <!-- Đóng vòng lặp -->
        
    </table>
</body>
</html>