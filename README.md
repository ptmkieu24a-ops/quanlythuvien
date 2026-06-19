# quanlythuvien
Ứng dụng Quản lý Thư viện trên nền tảng Web
Cấu trúc file: 
- assets: chứa các Tài nguyên cho Frontend
- config: chứa Cấu hình như file kết nối CSDL...
- database: nơi chứa file Export Cơ sở Dữ liệu
- includes: chứa các Thành phần DÙNG CHUNG
    + functions: chứa các Hàm xử lý DÙNG CHUNG
- uploads: chứa các File do Người dùng Tải lên, thường là ảnh
- modules: các Chức năng xử lý chính
    + books: logic liên quan đến Sách
    + readers: logic liên quan đến Độc giả
    + borrow: quản lý Mượn/Trả sách
    + stats: Thống kê & Báo cáo

---
## Danh sách Tài khoản Quản trị viên (Admin)
> **Ngày khởi tạo:** 2026-06-19  
>  **Lưu ý bảo mật:** Đổi mật khẩu ngay sau khi đăng nhập lần đầu!
| STT | Tên đăng nhập | Họ và Tên        | Mật khẩu (gốc)           |
|-----|---------------|------------------|--------------------------|
| 1   | admin1        | Huỳnh Bích Trâm  | trambichchua2026         |
| 2   | admin2        | Trần Thị Hoa     | hoamualanno2026          |
| 3   | admin3        | Lê Văn Lý        | lyvankhoemanh2026        |
| 4   | admin4        | Phạm Thị Hằng    | hangthangcong2026        |
| 5   | admin5        | Hoàng Văn Nam    | namhoangluat2026         |
| 6   | admin6        | Đỗ Thị Thảo      | thaodotuyetdep2026       |
| 7   | admin7        | Bùi Quang Huy    | huybuisangsuot2026       |
| 8   | admin8        | Vũ Thị Lan       | lanvudiuem2026           |
| 9   | admin9        | Ngô Văn Phúc     | phucngothinhvuong2026    |
| 10  | admin10       | Đinh Thị Thu     | thudinhduyen2026         |
> Mật khẩu được lưu dưới dạng **bcrypt hash** trong cơ sở dữ liệu (bảng `quan_tri_vien`).
---
-- ======================================================
-- MỘT SỐ TRUY VẤN MẪU (thống kê, báo cáo)

-- 1. Thống kê tổng quan: tổng sách, độc giả đang hoạt động, giao dịch hôm nay
SELECT 
    (SELECT COUNT(*) FROM sach) AS TongSach,
    (SELECT COUNT(*) FROM doc_gia WHERE TrangThai = 'Hoạt động') AS DocGiaHoatDong,
    (SELECT COUNT(*) FROM muon_tra WHERE DATE(NgayMuon) = CURDATE()) AS GiaoDichHomNay;

-- 2. Danh sách sách đang được mượn (chưa trả)
SELECT s.TenSach, d.HoTen, m.NgayMuon, m.HanTra
FROM muon_tra m
JOIN sach s ON m.MaSach = s.ID
JOIN doc_gia d ON m.MaDocGia = d.ID
WHERE m.NgayTra IS NULL;

-- 3. Top 5 độc giả mượn nhiều sách nhất
SELECT d.HoTen, COUNT(m.ID) AS SoLanMuon
FROM doc_gia d
LEFT JOIN muon_tra m ON d.ID = m.MaDocGia
GROUP BY d.ID
ORDER BY SoLanMuon DESC
LIMIT 5;

-- 4. Thống kê số lượng sách theo từng thể loại
SELECT tl.TenTheLoai, COUNT(s.ID) AS SoLuongSach
FROM the_loai tl
LEFT JOIN sach s ON tl.ID = s.MaTheLoai
GROUP BY tl.ID;

-- 5. Báo cáo các giao dịch đang quá hạn
SELECT m.ID, d.HoTen, s.TenSach, m.HanTra, m.TienPhat
FROM muon_tra m
JOIN doc_gia d ON m.MaDocGia = d.ID
JOIN sach s ON m.MaSach = s.ID
WHERE m.TrangThai = 'Quá hạn';