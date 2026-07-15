<?php
// Nhúng file kết nối CSDL quen thuộc
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 4
$sql = "SELECT c.customer_id, c.name, SUM(od.quantity * od.price) AS total_spent 
        FROM customers c 
        
        -- ĐIỂM QUAN TRỌNG NHẤT BÀI NÀY: Nối dây chuyền 3 bảng với nhau!
        -- Cầu nối 1: Nối bảng Khách hàng (customers) với bảng Đơn hàng (orders) thông qua mã KH (customer_id)
        -- => Mục đích: Biết được ông khách này đã đặt những tờ đơn hàng nào.
        JOIN orders o ON c.customer_id = o.customer_id 
        
        -- Cầu nối 2: Nối tiếp bảng Đơn hàng (orders) với bảng Chi tiết đơn (order_details) thông qua mã Đơn (order_id)
        -- => Mục đích: Mở tờ đơn hàng đó ra xem bên trong mua mấy món, giá tiền bao nhiêu để tính tổng.
        JOIN order_details od ON o.order_id = od.order_id 
        
        -- Sau khi gom đủ thông tin, tiến hành nhóm dữ liệu theo Mã và Tên khách hàng.
        -- Phải nhóm lại thì hàm SUM() ở trên mới cộng dồn tiền của từng người được.
        GROUP BY c.customer_id, c.name 
        
        -- Tiếp tục dùng bí kíp HAVING để lọc kết quả sau khi đã cộng dồn (SUM).
        -- Ở đây mình có thể gọi luôn cái biệt danh 'total_spent' vừa đặt ở trên để lọc ra những 'đại gia' tiêu trên 1 triệu.
        HAVING total_spent > 1000000";

// Chuẩn bị câu lệnh SQL (chống hack SQL Injection)
$stmt = $pdo->prepare($sql);

// Chạy lệnh SQL
$stmt->execute();

// Hốt trọn vẹn kết quả về và lưu vào mảng $results
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 4</title>
</head>
<body>
    <h2>Bài 4: Khách hàng có chi tiêu trên 1.000.000</h2>
    
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Mã KH</th>
            <th>Tên khách hàng</th>
            <th>Tổng tiền đã mua</th>
        </tr>
        
        <!-- Mở vòng lặp để vinh danh các khách hàng VIP thỏa điều kiện -->
        <?php foreach ($results as $row): ?>
        <tr>
            <!-- In Mã KH -->
            <td><?= htmlspecialchars($row['customer_id']) ?></td>
            
            <!-- In Tên KH -->
            <td><?= htmlspecialchars($row['name']) ?></td>
            
            <!-- In Tổng tiền chi tiêu, dùng number_format để gắn dấu phẩy ngăn cách hàng nghìn cho con số 1 triệu nhìn rõ ràng hơn -->
            <td><?= number_format($row['total_spent']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>