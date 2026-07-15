<?php
// Gọi file kết nối CSDL quen thuộc
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 5
$sql = "SELECT c.category_name, p.name, p.price 
        FROM products p 
        -- Nối bảng Sản phẩm (products) với bảng Loại hàng (categories) để lấy được tên loại
        JOIN categories c ON p.category_id = c.category_id 
        
        -- ĐIỂM ĂN TIỀN CỦA BÀI NÀY: Dùng Truy vấn con (Subquery)
        -- Chỗ này có nghĩa là: Chỉ lấy những sản phẩm có giá (p.price) BẰNG VỚI mức giá cao nhất của nhóm đó.
        WHERE p.price = (
            -- Đoạn code nằm trong ngoặc tròn này chính là Truy vấn con. 
            -- Nó sẽ chạy ngầm bên trong để đi tìm cái giá cao nhất (MAX) của từng loại hàng.
            -- Lưu ý: Mình phải đặt tên biến ảo cho bảng products ở đây là 'p2' để phân biệt với bảng 'p' ở câu lệnh bên ngoài, nếu không máy tính sẽ bị lú.
            SELECT MAX(p2.price) 
            FROM products p2 
            WHERE p2.category_id = p.category_id
        )";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Thực thi câu lệnh
$stmt->execute();

// Lấy toàn bộ dữ liệu trả về và lưu vào mảng $results
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 5</title>
</head>
<body>
    <h2>Bài 5: Tìm sản phẩm có giá cao nhất trong từng loại hàng</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên loại hàng</th>
            <th>Sản phẩm đắt nhất</th>
            <th>Giá tiền</th>
        </tr>
        
        <!-- Vòng lặp in ra danh sách các món đồ đắt đỏ nhất của từng loại -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <!-- Nhớ xài number_format để tiền hiển thị dấu phẩy cho đẹp và sang nha -->
            <td><?= number_format($row['price']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>