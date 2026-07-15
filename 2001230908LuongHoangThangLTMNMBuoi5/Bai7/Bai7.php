<?php
// Nhúng file kết nối CSDL
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 7
$sql = "SELECT c.customer_id, c.name, SUM(od.quantity) AS total_items 
        FROM customers c 
        -- Vẫn là thao tác nối 3 bảng quen thuộc (như Bài 4) để dò ra thông tin mua hàng của khách
        JOIN orders o ON c.customer_id = o.customer_id 
        JOIN order_details od ON o.order_id = od.order_id 
        
        -- Nhóm dữ liệu lại theo từng khách hàng để hàm SUM() có thể cộng dồn số lượng đồ họ đã mua
        GROUP BY c.customer_id, c.name 
        
        -- BÍ KÍP TÌM TOP 1 NẰM Ở ĐÂY:
        -- Bước 1 (ORDER BY ... DESC): Bắt hệ thống sắp xếp danh sách khách hàng dựa trên cột 'total_items' theo thứ tự giảm dần (DESC - Descending). Tức là ai mua nhiều đứng trên cùng, ai mua ít xuống dưới.
        -- Bước 2 (LIMIT 1): Sau khi đã xếp hàng xong, dùng LIMIT 1 để chỉ 'cắt' lấy đúng 1 người đứng ở vị trí đầu tiên (chính là người mua nhiều nhất).
        ORDER BY total_items DESC 
        LIMIT 1";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Chạy lệnh SQL
$stmt->execute();

// Hốt kết quả về và lưu vào mảng $results
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 7</title>
</head>
<body>
    <h2>Bài 7: Khách hàng mua nhiều sản phẩm nhất</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Mã KH</th>
            <th>Tên khách hàng</th>
            <th>Tổng số lượng SP đã mua</th>
        </tr>
        
        <!-- Chạy vòng lặp để vinh danh vị khách VIP này -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['customer_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <!-- In ra tổng số lượng sản phẩm -->
            <td><?= htmlspecialchars($row['total_items']) ?></td>
        </tr>
        <?php endforeach; ?>
        
    </table>
</body>
</html>