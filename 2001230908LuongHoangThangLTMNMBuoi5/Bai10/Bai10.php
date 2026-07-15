<?php
// Gọi kết nối CSDL
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 10
$sql = "SELECT c.name, SUM(od.quantity * od.price) AS total_spent 
        FROM customers c 
        
        -- Bước 1: Bắc 2 cây cầu nối 3 bảng lại với nhau
        -- Cầu 1: Nối bảng Khách hàng với bảng Đơn hàng (tìm xem ai mua cái bill nào)
        JOIN orders o ON c.customer_id = o.customer_id 
        
        -- Cầu 2: Nối bảng Đơn hàng với bảng Chi tiết đơn (mở bill ra xem mua món gì, giá bao nhiêu)
        JOIN order_details od ON o.order_id = od.order_id 
        
        -- Bước 2: Gom nhóm theo từng khách hàng.
        -- Cứ thấy tên ông A là cộng dồn hết (số lượng * đơn giá) các món ông ấy đã mua vào tổng tiền.
        GROUP BY c.customer_id, c.name 
        
        -- Bước 3: Tìm Top 5 đại gia
        -- Lấy cái cột 'total_spent' vừa tính được, sắp xếp từ lớn đến bé (DESC).
        -- Sau đó dùng LIMIT 5 để chặn lại, chỉ lấy đúng 5 người đứng đầu danh sách.
        ORDER BY total_spent DESC LIMIT 5";

// Chuẩn bị câu lệnh 
$stmt = $pdo->prepare($sql);

// Chạy lệnh 
$stmt->execute();

// Lấy kết quả
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 10</title>
</head>
<body>
    <h2>Bài 10: Top 5 khách hàng chi tiêu nhiều nhất</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên khách hàng</th>
            <th>Tổng chi tiêu</th>
        </tr>
        
        <!-- Duyệt danh sách 5 khách VIP để in ra bảng -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <!-- Dùng number_format để hiển thị tiền có dấu phẩy cho dễ đọc (vd: 10,000,000 VNĐ) -->
            <td><?= number_format($row['total_spent']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>