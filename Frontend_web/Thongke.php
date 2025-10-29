<?php
session_start(); // Start session for user authentication

$servername = "localhost";
$username = "root";
$password = "";
$database = "newborn_shop1";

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

// Truy vấn dữ liệu doanh thu theo ngày cho biểu đồ
$query_chart = "
    SELECT t.ngayThanhToan, SUM(t.tongTien) AS tongDoanhThu
    FROM thanhtoan t
    GROUP BY t.ngayThanhToan
    ORDER BY t.ngayThanhToan DESC
";
$result_chart = $conn->query($query_chart);

// Mảng để chứa dữ liệu cho biểu đồ
$dates = [];
$sales = [];
while ($row = $result_chart->fetch_assoc()) {
    $dates[] = $row['ngayThanhToan'];
    $sales[] = (float) $row['tongDoanhThu'];
}

// Truy vấn dữ liệu chi tiết đơn hàng cho bảng
$query_table = "
    SELECT t.id AS order_id, t.hoTen, t.email, t.soDienThoai, t.diaChi, t.ngayThanhToan, t.tongTien
    FROM thanhtoan t
    ORDER BY t.ngayThanhToan DESC
";
$result_table = $conn->query($query_table);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Bán Đồ Em Bé - Thống Kê Đơn Hàng</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.3/css/all.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #fff;
            position: fixed;
            width: calc(100% - 250px);
            margin-left: 250px;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Content */
        .content {
            margin-left: 260px;
            padding: 20px;
            margin-top: 60px;
            /* Adjusted for header */
        }

        /* Table */
        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            background-color: #fff;
            border-collapse: collapse;
        }

        th {
            background-color: #a39074;
            color: white;
            text-align: left;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        /* Chart */
        .chart-container {
            margin-top: 20px;
            width: 70%;
            height: 300px;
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

        .btn-secondary {
            border-radius: 30px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Print styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .content,
            .content * {
                visibility: visible;
            }

            .content {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin-left: 0;
            }

            .btn,
            .sidebar,
            .header,
            .chart-container {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="menu" class="sidebar">
        <h2 class="text-center" style="color: #a39074; font-size: 20px;">Shop Bán Đồ Em Bé</h2>
        <hr>
        <a href="../Frontend_web/phanquyen.php">QUẢN LÝ QUYỀN TRUY CẬP</a>
        <a href="../Frontend_web/thongtinnguoidung.php">QUẢN LÝ NHÂN VIÊN</a>
        <a href="./Thongke.php">THỐNG KÊ DOANH THU</a>
    </div>

    <!-- Header -->
    <div class="header">
        <h3 style="color: #a39074;">Thống Kê Đơn Hàng</h3>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="table-container">
            <h2 style="color: #a39074;">Thống kê đơn hàng</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Ngày thanh toán</th>
                        <th>Tổng tiền (VNĐ)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_table->num_rows > 0) {
                        $stt = 1;
                        while ($row = $result_table->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $stt++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['hoTen']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['soDienThoai']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['diaChi']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['ngayThanhToan']) . "</td>";
                            echo "<td>" . number_format($row['tongTien'], 0, ',', '.') . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>Không có đơn hàng nào.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <form class="form-group" style="margin-top: 30px;">
            <a href="./Menu1.php" class="btn btn-primary">Quay lại</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">In Thống Kê</button>
        </form>

        <button class="btn btn-secondary" onclick="toggleChart('lineChartContainer')">Bật/Tắt Biểu Đồ Đường</button>
        <button class="btn btn-secondary" onclick="toggleChart('pieChartContainer')">Bật/Tắt Biểu Đồ Tròn</button>

        <!-- Biểu đồ đường -->
        <div class="chart-container">
            <div id="lineChartContainer">
                <h4 style="color: #a39074;">Biểu đồ đường</h4>
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        <!-- Biểu đồ tròn -->
        <div class="chart-container" style="margin-top: 50px;">
            <div id="pieChartContainer">
                <h4 style="color: #a39074;">Biểu đồ tròn</h4>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Hàm ẩn/hiện biểu đồ
        function toggleChart(chartId) {
            var chartContainer = document.getElementById(chartId);
            if (chartContainer.style.display === 'none' || chartContainer.style.display === '') {
                chartContainer.style.display = 'block';
            } else {
                chartContainer.style.display = 'none';
            }
        }

        // Biểu đồ đường
        var ctx = document.getElementById('lineChart').getContext('2d');
        var lineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Doanh thu theo ngày (VNĐ)',
                    data: <?php echo json_encode($sales); ?>,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });

        // Biểu đồ tròn
        var pieCtx = document.getElementById('pieChart').getContext('2d');
        var pieChart = new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Tỷ lệ doanh thu',
                    data: <?php echo json_encode($sales); ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ],
                    hoverOffset: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw.toLocaleString() + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>