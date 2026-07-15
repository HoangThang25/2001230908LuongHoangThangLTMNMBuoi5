<?php
//  kết nối CSDL 
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 9
$sql = "SELECT p.name, SUM(od.quantity) AS total_sold 
        FROM products p 
        
        -- Nối bảng Sản phẩm (products) với Chi tiết đơn (order_details) 
        -- để moi ra thông tin xem món nào đã được tống vào giỏ hàng
        JOIN order_details od ON p.product_id = od.product_id 
        
        -- GHI CHÚ TINH TẾ CHỖ NÀY:
        -- Tại sao ở trên SELECT chỉ lấy p.name mà ở dưới GROUP BY lại phải gom cả p.product_id và p.name?
        -- => Đây là thói quen code chuẩn! Đề phòng trường hợp CSDL có 2 sản phẩm trùng tên nhau nhưng khác ID. 
        -- Gom nhóm theo ID trước sẽ đảm bảo máy tính không bị 'lú' mà cộng dồn nhầm số lượng của 2 món khác nhau.
        GROUP BY p.product_id, p.name 
        
        -- Bước xếp hạng (Leaderboard):
        -- Sắp xếp cột 'total_sold' theo thứ tự giảm dần (DESC - số to nằm trên, số nhỏ nằm dưới).
        -- Sau đó dùng LIMIT 3 để 'chặt' lấy đúng 3 ông top đầu.
        ORDER BY total_sold DESC LIMIT 3";

// Chuẩn bị câu lệnh (nạp đạn)
$stmt = $pdo->prepare($sql);

// Bóp cò chạy lệnh
$stmt->execute();

// Hứng kết quả mang về
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 9</title>
</head>
<body>
    <h2>Bài 9: Top 3 sản phẩm bán chạy nhất</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên sản phẩm</th>
            <th>Tổng số lượng đã bán</th>
        </tr>
        
        <!-- Mở vòng lặp để xướng tên 3 gương mặt vàng trong làng doanh thu -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <!-- In tổng số lượng ra -->
            <td><?= htmlspecialchars($row['total_sold']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>