<?php
// CHỨC NĂNG FILE: Xử lý xác thực đăng nhập cho quản trị viên hệ thống thư viện

// Khởi động phiên làm việc (phải gọi trước mọi output)
session_start();

// Chỉ chấp nhận yêu cầu từ phương thức POST
// (ngăn chặn truy cập trực tiếp vào file này qua trình duyệt)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Kết nối cơ sở dữ liệu
include __DIR__ . '/../config/db_config.php';

// Lấy và làm sạch dữ liệu người dùng gửi lên
// trim() loại bỏ khoảng trắng thừa ở đầu/cuối
$tenDangNhap = trim($_POST['ten_dang_nhap'] ?? '');
$matKhau     = $_POST['mat_khau'] ?? '';

// Kiểm tra đầu vào không được để trống
if (empty($tenDangNhap) || empty($matKhau)) {
    $_SESSION['loi_dang_nhap'] = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    header('Location: ../login.php');
    exit;
}

// Truy vấn tài khoản bằng Prepared Statement (chống SQL Injection)
// Chỉ lấy tài khoản khớp với tên đăng nhập, KHÔNG lọc theo mật khẩu ở đây
// (việc kiểm tra mật khẩu sẽ dùng password_verify() bên dưới)
$cauLenh = $conn->prepare(
    "SELECT ID, TenDangNhap, MatKhau, HoTen 
     FROM quan_tri_vien 
     WHERE TenDangNhap = ? 
     LIMIT 1"
);

if (!$cauLenh) {
    // Lỗi chuẩn bị câu lệnh → thông báo chung, không lộ chi tiết kỹ thuật
    $_SESSION['loi_dang_nhap'] = 'Lỗi hệ thống. Vui lòng thử lại sau.';
    header('Location: ../login.php');
    exit;
}

$cauLenh->bind_param("s", $tenDangNhap);
$cauLenh->execute();
$ketQua = $cauLenh->get_result();

// Kiểm tra tài khoản có tồn tại không
if ($ketQua->num_rows === 1) {
    $quanTriVien = $ketQua->fetch_assoc();

    // Xác thực mật khẩu bằng password_verify()
    // Hàm này so sánh mật khẩu người dùng nhập với mật khẩu đã băm trong CSDL
    $matKhauHopLe = password_verify($matKhau, $quanTriVien['MatKhau']);

    if ($matKhauHopLe) {
        // ĐĂNG NHẬP THÀNH CÔNG

        // Tái tạo session ID để ngăn chặn tấn công Session Fixation
        session_regenerate_id(true);

        // Lưu thông tin quản trị viên vào session
        $_SESSION['da_dang_nhap']  = true;
        $_SESSION['ma_quan_tri']   = $quanTriVien['ID'];
        $_SESSION['ten_dang_nhap'] = $quanTriVien['TenDangNhap'];
        $_SESSION['ten_quan_tri']  = $quanTriVien['HoTen'] ?: $quanTriVien['TenDangNhap'];

        $cauLenh->close();
        $conn->close();

        // Chuyển hướng về trang chủ quản trị
        header('Location: ../index.php');
        exit;
    }
}

// ĐĂNG NHẬP THẤT BẠI
// Dùng thông báo chung để không tiết lộ tên đăng nhập có tồn tại hay không
$_SESSION['loi_dang_nhap'] = 'Tên đăng nhập hoặc mật khẩu không chính xác. Vui lòng thử lại.';

$cauLenh->close();
$conn->close();

header('Location: ../login.php');
exit;
