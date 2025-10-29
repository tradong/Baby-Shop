<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "newborn_shop1";

$conn = new mysqli('127.0.0.1', 'root', '', 'newborn_shop1');

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$sql = "SELECT * FROM users WHERE role = 'nhanvien'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý nhân viên</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            background-color: #f9f9f9;
            color: #6d6d6d;
        }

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

        .content {
            margin-left: 260px;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #fff;
            position: fixed;
            width: calc(100% - 250px);
            left: 250px;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .search-bar input[type="text"] {
            padding: 8px;
            border-radius: 20px;
            border: 1px solid #ddd;
            width: 250px;
            outline: none;
        }

        .avatar {
            position: relative;
            display: inline-block;
        }

        .avatar img {
            width: 40px;
            border-radius: 50%;
            cursor: pointer;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1;
            min-width: 160px;
            border-radius: 5px;
        }

        .dropdown-menu a {
            color: black;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            font-size: 14px;
        }

        .dropdown-menu a:hover {
            background-color: #f1f1f1;
        }

        .avatar:hover .dropdown-menu {
            display: block;
        }

        .table-container {
            margin-top: 80px;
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

        .btn-primary,
        .btn-warning,
        .btn-danger {
            border-radius: 30px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            background-color: #a39074;
            border: none;
            color: white;
            text-decoration: none;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: black;
            text-decoration: none;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            color: white;
            text-decoration: none;
        }

        .btn-primary:hover {
            background-color: #8d7a5e;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        form {
            max-width: 700px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        form h2 {
            color: #a39074;
            text-align: center;
            margin-bottom: 20px;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .input-field:focus {
            border-color: #a39074;
        }

        button[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #a39074;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #8d7a5e;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
    </style>
</head>

<body>
    <div id="menu" class="sidebar">
        <h2 class="text-center" style="color: #a39074;font-size: 20px;">Shop Bán Đồ Em Bé</h2>
        <a href="../Frontend_web/phanquyen.php">QUẢN LÝ QUYỀN TRUY CẬP</a>
        <a href="../Frontend_web/thongtinnguoidung.php">QUẢN LÝ NHÂN VIÊN</a>
        <a href="./Thongke.php">THỐNG KÊ DOANH THU</a>
    </div>
    <div class="header">
        <div class="search-bar">
            <input type="text" placeholder="Tìm kiếm vai trò..." id="searchInput" />
            <div id="searchResults" style="display: none; position: absolute; background: #fff; border: 1px solid #ddd; border-radius: 5px; max-width: 400px; padding: 10px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); z-index: 1000;"></div>
        </div>
    </div>
    <div class="content" style="margin-top: 30px;">
        <h2>Quản lý nhân viên</h2>
        <?php
        if (isset($_GET['success'])) {
            echo "<p style='color: green;'>" . htmlspecialchars($_GET['success']) . "</p>";
        }
        if (isset($_GET['error'])) {
            echo "<p style='color: red;'>" . htmlspecialchars($_GET['error']) . "</p>";
        }
        ?>
        <form action="../Backend_thongtinnguoidung/add_nv.php" method="POST" onsubmit="return validateForm()" novalidate>
            <input type="text" id="name" class="input-field" name="name" placeholder="Tên Của nhân viên" required>

            <input type="tel" id="phone" class="input-field" name="phone" placeholder="Số Điện Thoại nhân viên" required>

            <input type="email" id="email" class="input-field" name="email" placeholder="Email Của nhân viên" required>

            <input type="text" id="address" class="input-field" name="address" placeholder="Địa Chỉ Của nhân viên" required>

            <input type="password" id="password" class="input-field" name="password" placeholder="Mật Khẩu Của nhân viên" required>

            <select id="role" class="input-field" name="role" required>
                <option value="nhanvien">Nhân viên</option>
            </select>
            <button type="submit" class="btn btn-primary">Thêm nhân viên</button>
        </form>
        <h2>Danh sách nhân viên</h2>
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên nhân viên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Vai trò</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $stt = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $stt++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                            echo "<td>" . ucfirst(htmlspecialchars($row['role'])) . "</td>";
                            echo "<td>
                                <a href='../Backend_thongtinnguoidung/edit_user.php?id=" . $row['id'] . "' class='btn btn-warning'>Sửa</a>
                                <a href='../Backend_thongtinnguoidung/xoa_nv.php?id=" . $row['id'] . "' class='btn btn-primary' onclick='return confirm(\"Bạn có chắc chắn muốn xóa?\")'>Xóa</a>
                            </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Chưa có nhân viên nào</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="form-group">
                <button class="btn btn-primary" type="button"><a href="./Menu.php">QUAY LẠI</a></button>
            </div>
        </div>
    </div>
    <script>
        function validateForm() {
            const nameInput = document.querySelector('input[name="name"]').value;
            const name = nameInput.trim();
            const phoneInput = document.querySelector('input[name="phone"]').value;
            const phone = phoneInput.trim();
            const emailInput = document.querySelector('input[name="email"]').value;
            const email = emailInput.trim();
            const addressInput = document.querySelector('input[name="address"]').value;
            const address = addressInput.trim();
            const passwordInput = document.querySelector('input[name="password"]').value;
            const password = passwordInput.trim();

            // Kiểm tra nếu tất cả các trường đều trống
            if (name === "") {
                if (phone === "") {
                    if (email === "") {
                        if (address === "") {
                            if (password === "") {
                                alert('Vui lòng điền đầy đủ thông tin nhân viên!');
                                return false;
                            }
                        }
                    }
                }
            }

            // Kiểm tra name
            if (nameInput.length > 0) {
                if (name === "") {
                    alert('Vui lòng nhập tên nhân viên!');
                    return false;
                }
            }
            if (name === "") {
                alert('Vui lòng nhập tên nhân viên!');
                return false;
            }
            if (name.length <= 1) {
                alert('Tên quá ngắn, phải từ 5 ký tự trở lên!');
                return false;
            }
            if (name.length > 50) {
                alert('Tên quá dài! Tối đa 50 ký tự!');
                return false;
            }

            // Kiểm tra phone
            if (phoneInput.length > 0) {
                if (phone === "") {
                    alert('Số điện thoại không được chứa chỉ khoảng trắng!');
                    return false;
                }
            }
            if (phone === "") {
                alert('Vui lòng nhập số điện thoại !');
                return false;
            }
            if (/\s/.test(phone)) {
                alert('Số điện thoại phải gồm 10 chữ số!');
                return false;
            }
            if (/[a-zA-Z]/.test(phone)) {
                alert('Số điện thoại không được chứa chữ cái!');
                return false;
            }
            if (/[^0-9]/.test(phone)) {
                alert('Số điện thoại không được chứa ký tự đặc biệt!');
                return false;
            }
            if (!/^\d{10}$/.test(phone)) {
                alert('Số điện thoại phải gồm đúng 10 chữ số!');
                return false;
            }
            if (/^(\d)\1{9}$/.test(phone)) {
                alert('Số điện thoại không được chứa từ 6 ký tự giống nhau !');
                return false;
            }
            let hasSixConsecutive = false;
            for (let i = 0; i <= phone.length - 6; i++) {
                const digit = phone[i];
                if (phone.slice(i, i + 6) === digit.repeat(6)) {
                    hasSixConsecutive = true;
                    break;
                }
            }
            if (hasSixConsecutive) {
                alert('Số điện thoại không được chứa từ 6 ký tự giống nhau!');
                return false;
            }
            if (!/^(03|05|07|08|09)\d{8}$/.test(phone)) {
                alert('Số điện thoại phải bắt đầu bằng 03, 05, 07, 08, hoặc 09!');
                return false;
            }

            // Kiểm tra email
            if (emailInput.length > 0) {
                if (email === "") {
                    alert('Email không được chứa chỉ khoảng trắng!');
                    return false;
                }
            }
            if (email === "") {
                alert('Vui lòng nhập Email!');
                return false;
            }
            if (/\s/.test(email)) {
                alert('Email không được chứa khoảng trắng!');
                return false;
            }
            if (!email.includes('@')) {
                alert('Email không hợp lệ');
                return false;
            }
            const localPart = email.split('@')[0];
            const domainPart = email.split('@')[1];
            if (/[^a-zA-Z0-9._-]/.test(localPart)) {
                alert('Email không được chứa ký tự đặc biệt nào ngoài @!');
                return false;
            }
            if (email.startsWith('@') || email.match(/@/g)?.length > 1) {
                alert('Email không hợp lệ!');
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Email không hợp lệ!');
                return false;
            }
            // Kiểm tra phần domain của email
            if (!/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(domainPart)) {
                alert('Email không được chứa ký tự đặc biệt nào ngoài @!');
                return false;
            }
            if (/[^a-zA-Z0-9.-]/.test(domainPart)) {
                alert('Email không hợp lệ! Tên miền không được chứa ký tự đặc biệt.');
                return false;
            }

            // Kiểm tra address
            if (addressInput.length > 0) {
                if (address === "") {
                    alert('Địa chỉ không được chứa chỉ khoảng trắng!');
                    return false;
                }
            }
            if (address === "") {
                alert('Vui lòng nhập địa chỉ!');
                return false;
            }
            if (/[!@#$%^&*()_+\=\[\]{};':"\\|<>\/]/.test(address)) {
                alert('Địa chỉ không được chứa ký tự đặc biệt!');
                return false;
            }
            if (address.length < 5) {
                alert('Địa chỉ quá ngắn, phải từ 5 ký tự trở lên');
                return false;
            }
            if (address.length > 70) {
                alert('Địa chỉ không được dài hơn 70 ký tự');
                return false;
            }

            // Kiểm tra password
            if (passwordInput.length > 0) {
                if (password === "") {
                    alert('Mật khẩu không được chứa chỉ khoảng trắng!');
                    return false;
                }
            }
            if (password === "") {
                alert('Vui lòng nhập mật khẩu!');
                return false;
            }
            if (password.length < 8) {
                alert('Mật khẩu phải dài ít nhất 8 ký tự !');
                return false;
            }

            return true;
        }

        document.getElementById("searchInput").addEventListener("input", function() {
            const keyword = document.getElementById("searchInput").value.trim();
            const resultsContainer = document.getElementById("searchResults");

            if (keyword === "") {
                resultsContainer.style.display = "none";
                return;
            }

            fetch(`/QL_web_new_born/timkiemnv.php?keyword=${encodeURIComponent(keyword)}&searchBy=role`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Lỗi phản hồi từ máy chủ");
                    }
                    return response.json();
                })
                .then(data => {
                    resultsContainer.innerHTML = "";
                    if (data.length === 0) {
                        resultsContainer.innerHTML = "<p>Không tìm thấy vai trò phù hợp.</p>";
                        resultsContainer.style.display = "block";
                        return;
                    }

                    const resultList = document.createElement("ul");
                    resultList.style.listStyle = "none";
                    resultList.style.margin = "0";
                    resultList.style.padding = "0";

                    data.forEach(item => {
                        const listItem = document.createElement("li");
                        listItem.style.marginBottom = "10px";
                        listItem.innerHTML = `
                            <div style="display: flex; align-items: center;">
                                <div>
                                    <a href="/QL_web_new_born/Frontend_web/ChiTietNguoiDung.php?id=${item.id}" 
                                        style="text-decoration: none; color: #333; font-weight: bold;">
                                        ${item.name} - ${item.role}
                                    </a>
                                    <p style="margin: 5px 0; color: #888;">
                                        Vai trò: ${item.role}
                                    </p>
                                </div>
                            </div>
                        `;
                        resultList.appendChild(listItem);
                    });

                    resultsContainer.appendChild(resultList);
                    resultsContainer.style.display = "block";
                })
                .catch(error => {
                    console.error("Lỗi tìm kiếm:", error);
                    alert("Có lỗi xảy ra khi tìm kiếm. Vui lòng thử lại!");
                    resultsContainer.style.display = "none";
                });
        });

        document.addEventListener("click", function(event) {
            const resultsContainer = document.getElementById("searchResults");
            const searchInput = document.getElementById("searchInput");

            if (!resultsContainer.contains(event.target) && event.target !== searchInput) {
                resultsContainer.style.display = "none";
            }
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>