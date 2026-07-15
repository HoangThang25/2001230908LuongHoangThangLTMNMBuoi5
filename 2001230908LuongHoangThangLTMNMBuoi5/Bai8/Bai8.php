<?php
// Gọi file kết nối CSDL quen thuộc
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 8
$sql = "SELECT 
            c.category_name, 
            -- Tính tổng số lượng sản phẩm bán ra của loại đó
            SUM(od.quantity) AS total_quantity, 
            -- Đồng thời tính luôn tổng doanh thu (số lượng * đơn giá) của loại đó
            SUM(od.quantity * od.price) AS total_revenue 
        FROM categories c 
        
        -- BẮT ĐẦU NỐI BẢNG (Dò ngược từ trên xuống):
        -- 1. Nối bảng Loại hàng (categories) với Sản phẩm (products) để biết loại này có những món đồ nào
        JOIN products p ON c.category_id = p.category_id 
        
        -- 2. Nối tiếp bảng Sản phẩm (products) với Chi tiết đơn (order_details) để rà xem những món đồ đó bán được bao nhiêu cái, giá nào
        JOIN order_details od ON p.product_id = od.product_id 
        
        -- Cuối cùng, gom nhóm tất cả đống dữ liệu vừa dò được theo Tên loại hàng.
        -- Lúc này 2 hàm SUM() ở trên mới bắt đầu phát huy tác dụng: cộng dồn số lượng và doanh thu theo từng nhóm.
        GROUP BY c.category_name";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Chạy lệnh SQL
$stmt->execute();

// Hốt dữ liệu về mảng
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 8</title>
</head>
<body>
    <h2>Bài 8: Tổng số lượng và doanh thu từng loại sản phẩm</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên loại hàng</th>
            <th>Tổng số lượng bán ra</th>
            <th>Tổng doanh thu</th>
        </tr>
        
        <!-- Duyệt mảng để in kết quả báo cáo -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            
            <!-- In tổng số lượng sản phẩm -->
            <td><?= htmlspecialchars($row['total_quantity']) ?></td>
            
            <!-- In tổng doanh thu, tiếp tục dùng number_format để ra dáng tiền tệ -->
            <td><?= number_format($row['total_revenue']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>