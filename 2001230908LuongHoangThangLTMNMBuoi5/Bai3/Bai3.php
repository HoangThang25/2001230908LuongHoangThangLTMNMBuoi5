<?php
// Gọi file kết nối CSDL quen thuộc vào
require '../DBconnect/connect.php';

// Khai báo câu lệnh SQL cho Bài 3
$sql = "SELECT c.category_name, COUNT(p.product_id) AS total_products 
        FROM categories c 
        -- JOIN (hoặc INNER JOIN) để kết nối bảng loại hàng (categories) và bảng sản phẩm (products)
        JOIN products p ON c.category_id = p.category_id 
        
        -- Bước 1: Nhóm các sản phẩm lại theo từng loại hàng trước để đếm số lượng
        GROUP BY c.category_name 
        
        -- Bước 2: Dùng HAVING để LỌC ra những loại hàng thỏa mãn điều kiện (> 5 sản phẩm)
        -- LƯU Ý CỰC QUAN TRỌNG: Tại sao không dùng WHERE? 
        -- => Vì WHERE chỉ lọc được dữ liệu CÓ SẴN trong bảng trước khi nhóm. 
        -- => Còn hàm đếm COUNT() là dữ liệu sinh ra SAU KHI nhóm, nên bắt buộc phải dùng HAVING để lọc kết quả của hàm gom nhóm này.
        HAVING COUNT(p.product_id) > 5";

// Đưa câu lệnh SQL vào trạng thái chuẩn bị (bảo mật)
$stmt = $pdo->prepare($sql);

// Bóp cò, chạy lệnh SQL
$stmt->execute();

// Kéo hết kết quả trả về, gói gọn vào mảng $results
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 3</title>
</head>
<body>
    <h2>Bài 3: Tìm loại hàng có trên 5 sản phẩm</h2>
    
    <!-- Dựng khung bảng HTML -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên loại hàng</th>
            <th>Số lượng sản phẩm</th>
        </tr>
        
        <!-- Chạy vòng lặp để duyệt qua những loại hàng đã lọt qua được "khe cửa hẹp" của thằng HAVING -->
        <?php foreach ($results as $row): ?>
        <tr>
            <!-- In tên loại hàng ra (đã được bọc bằng htmlspecialchars cho an toàn) -->
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            
            <!-- In số lượng sản phẩm ra -->
            <td><?= htmlspecialchars($row['total_products']) ?></td>
        </tr>
        <?php endforeach; ?>
        
    </table>
</body>
</html>