<?php
// Gọi file kết nối CSDL
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 6
$sql = "SELECT p.product_id, p.name 
        FROM products p 
        
        -- BƯỚC 1: Dùng LEFT JOIN để lấy TẤT CẢ sản phẩm trong bảng products, 
        -- kể cả những sản phẩm có mặt hay không có mặt trong bảng chi tiết đơn hàng (order_details).
        -- Nếu sản phẩm nào có người mua, nó sẽ ghép thông tin đơn hàng vào.
        -- Nếu sản phẩm nào KHÔNG ai mua, các cột thông tin bên bảng order_details sẽ bị bỏ trống (nhận giá trị NULL).
        LEFT JOIN order_details od ON p.product_id = od.product_id 
        
        -- BƯỚC 2: Dùng WHERE ... IS NULL để lọc ra các sản phẩm 'ế'.
        -- Lệnh này sẽ rà soát, hễ thấy dòng nào mà mã sản phẩm bên bảng order_details bị trống (NULL) 
        -- thì đích thị đó là sản phẩm chưa từng được xuất hiện trong bất kỳ tờ đơn đặt hàng nào.
        WHERE od.product_id IS NULL";

// Chuẩn bị câu lệnh SQL
$stmt = $pdo->prepare($sql);

// Thực thi câu lệnh
$stmt->execute();

// Lấy kết quả về dưới dạng mảng
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 6</title>
</head>
<body>
    <h2>Bài 6: Liệt kê sản phẩm chưa từng được đặt hàng</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Mã sản phẩm</th>
            <th>Tên sản phẩm</th>
        </tr>
        
        <!-- Duyệt mảng để in ra danh sách các sản phẩm đang chịu cảnh "tồn kho" -->
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['product_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>