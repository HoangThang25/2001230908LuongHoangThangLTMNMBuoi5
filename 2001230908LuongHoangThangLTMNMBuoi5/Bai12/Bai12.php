<?php
// Gọi file kết nối CSDL lần cuối cùng cho bài lab này
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 12
$sql = "SELECT p.name, COUNT(od.order_id) AS order_count 
        FROM products p 
        
        -- BÍ KÍP NẰM Ở ĐÂY: Dùng LEFT JOIN thay vì JOIN bình thường
        -- JOIN bình thường (INNER JOIN) sẽ BỎ QUA những sản phẩm chưa được ai mua.
        -- LEFT JOIN thì giữ lại TẤT CẢ sản phẩm bên bảng products. Sản phẩm nào chưa ai mua thì thông tin bên bảng order_details sẽ là NULL.
        LEFT JOIN order_details od ON p.product_id = od.product_id 
        
        -- Gom nhóm theo ID và Tên sản phẩm.
        -- Lúc này hàm COUNT(od.order_id) ở trên mới phát huy tác dụng: 
        -- Đếm xem mã sản phẩm này xuất hiện bao nhiêu lần trong các tờ hóa đơn. 
        -- Đặc biệt: Nhờ xài LEFT JOIN, những món không có trong hóa đơn (NULL) sẽ được hàm COUNT đếm thành số 0 (Quá xịn!).
        GROUP BY p.product_id, p.name";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Chạy lệnh SQL
$stmt->execute();

// Lấy toàn bộ kết quả trả về mảng
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 12</title>
</head>
<body>
    <h2>Bài 12: Số lần đặt hàng của tất cả sản phẩm</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên sản phẩm</th>
            <th>Số lần được đặt hàng</th>
        </tr>
        
        <!-- Vòng lặp in ra toàn bộ danh sách sản phẩm và số lượt chốt đơn -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <!-- In ra số lần được đặt hàng -->
            <td><?= htmlspecialchars($row['order_count']) ?> lần</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>