<?php
// Nhúng file kết nối CSDL
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 11
$sql = "SELECT c.category_name, SUM(od.quantity * od.price) AS total_revenue 
        FROM categories c 
        
        -- Bước 1: Nối dây chuyền 3 bảng để tính tiền
        -- Cầu nối 1: Nối bảng Loại hàng (categories) với bảng Sản phẩm (products)
        -- => Để biết nhóm 'Điện thoại' gồm những máy nào, nhóm 'Laptop' gồm những máy nào...
        JOIN products p ON c.category_id = p.category_id 
        
        -- Cầu nối 2: Nối bảng Sản phẩm (products) với bảng Chi tiết đơn hàng (order_details)
        -- => Để tra xem những cái máy đó bán được mấy chiếc, mỗi chiếc giá bao nhiêu.
        JOIN order_details od ON p.product_id = od.product_id 
        
        -- Bước 2: Gom nhóm theo Tên loại hàng.
        -- Hệ thống sẽ tự động lấy (số lượng * đơn giá) của tất cả sản phẩm cùng loại cộng dồn lại thành tổng doanh thu của loại đó.
        GROUP BY c.category_name 
        
        -- Bước 3: Tìm loại hàng 'Kiếm tiền giỏi nhất'
        -- Xếp hạng cột 'total_revenue' theo thứ tự giảm dần (DESC).
        -- Chốt hạ bằng LIMIT 1 để chỉ lấy đúng 1 dòng trên cùng (Quán quân doanh thu).
        ORDER BY total_revenue DESC LIMIT 1";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Chạy lệnh SQL
$stmt->execute();

// Hốt kết quả về mảng
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 11</title>
</head>
<body>
    <h2>Bài 11: Loại hàng có doanh thu cao nhất</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên loại hàng</th>
            <th>Doanh thu cao nhất</th>
        </tr>
        
        <!-- Mở vòng lặp in ra kết quả (thực chất chỉ có 1 dòng vì mình đã LIMIT 1) -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <!-- Dùng number_format để tiền tệ hiển thị rõ ràng, chuyên nghiệp -->
            <td><?= number_format($row['total_revenue']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>