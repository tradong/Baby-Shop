<?php
// Start session to access session variables
session_start();

$servername = "localhost"; // Địa chỉ server (thường là localhost)
$username = "root"; // Tên người dùng MySQL
$password = ""; // Mật khẩu MySQL
$database = "newborn_shop1"; // Tên cơ sở dữ liệu

// Tạo kết nối
$conn = new mysqli('127.0.0.1', 'root', '', 'newborn_shop1');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Check if the user is logged in (optional if this page is for admin)
if (!isset($_SESSION['user_id'])) {
    header("Location: dangnhapky.php");
    exit();
}

// Query to retrieve completed orders
$query = "
    SELECT t.id AS order_id, t.hoTen, t.email, t.soDienThoai, t.diaChi, t.ngayThanhToan, t.tongTien
    FROM thanhtoan t
    ORDER BY t.ngayThanhToan DESC
";

$result = $conn->query($query);

// Check for query errors
if (!$result) {
    die("Error retrieving orders: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách đơn hàng</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            background-color: #f9f9f9;
            color: #6d6d6d;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #f1f1f1;
            height: 100%;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            padding: 15px;
            display: block;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #d1d1d1;
        }

        /* Content */
        .container {
            max-width: 1000px;
            margin-left: 260px;
            /* Adjusted for sidebar width */
            padding: 20px;
            margin-top: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #a39074;
            /* Consistent with previous pages */
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .order-total {
            color: #a39074;
            /* Consistent with previous pages */
            font-weight: bold;
        }

        .btn-primary {
            background-color: #a39074;
            border: none;
            border-radius: 30px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #8d7a5e;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="menu" class="sidebar">
        <h2 class="text-center" style="color: #a39074; font-size: 20px;">Shop Bán Đồ Em Bé</h2>
        <hr>
        <a href="./admin2.php">QUẢN LÝ SẢN PHẨM</a>
        <a href="./ql_donhang.php">QUẢN LÝ ĐƠN HÀNG</a>
        <a href="./ql_khchhang.php">QUẢN LÝ KHÁCH HÀNG</a>

    </div>

    <!-- Content -->
    <div class="container">
        <h1>Danh sách đơn hàng đã thanh toán</h1>

        <table>
            <thead>
                <tr>
                    <th>ID Đơn hàng</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Ngày thanh toán</th>
                    <th>Tổng tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Display each order row
                if ($result->num_rows > 0) {
                    while ($order = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($order['order_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($order['hoTen']) . "</td>";
                        echo "<td>" . htmlspecialchars($order['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($order['soDienThoai']) . "</td>";
                        echo "<td>" . htmlspecialchars($order['diaChi']) . "</td>";
                        echo "<td>" . htmlspecialchars($order['ngayThanhToan']) . "</td>";
                        echo "<td class='order-total'>" . number_format($order['tongTien'], 0, ',', '.') . " VND</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>Chưa có đơn hàng nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <hr>
        <a href="./Menu1.php" class="btn btn-primary">peratorQuay lại</a>
    </div>
</body>

</html>

<?php
// Close the database connection
$conn->close();
?>