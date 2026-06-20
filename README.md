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
-- Tạo Database với utf8 unicode ci
-- Mật khẩu đăng nhập : 123456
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