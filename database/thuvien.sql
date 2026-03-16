-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 16, 2026 lúc 03:36 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `thuvien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `doc_gia`
--

CREATE TABLE `doc_gia` (
  `ID` int(11) NOT NULL COMMENT 'Mã độc giả (tự động tăng)',
  `MaDocGia` varchar(20) NOT NULL COMMENT 'Mã độc giả (VD: DG001)',
  `HoTen` varchar(100) NOT NULL COMMENT 'Họ tên độc giả',
  `DienThoai` varchar(15) DEFAULT NULL COMMENT 'Số điện thoại',
  `Email` varchar(100) DEFAULT NULL COMMENT 'Địa chỉ email',
  `DiaChi` text DEFAULT NULL COMMENT 'Địa chỉ liên hệ',
  `NgayDangKy` date DEFAULT NULL COMMENT 'Ngày đăng ký thành viên',
  `TrangThai` varchar(20) DEFAULT 'Hoạt động' COMMENT 'Hoạt động / Tạm ngưng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Thông tin độc giả';

--
-- Đang đổ dữ liệu cho bảng `doc_gia`
--

INSERT INTO `doc_gia` (`ID`, `MaDocGia`, `HoTen`, `DienThoai`, `Email`, `DiaChi`, `NgayDangKy`, `TrangThai`) VALUES
(1, 'DG001', 'Nguyễn Văn A', '0123456789', 'nguyenvana@gmail.com', 'Hà Nội', '2025-01-10', 'Hoạt động'),
(2, 'DG002', 'Trần Thị B', '0987654321', 'tranthib@gmail.com', 'TP.HCM', '2025-01-15', 'Hoạt động'),
(3, 'DG003', 'Lê Văn C', '0912345678', 'levanc@gmail.com', 'Đà Nẵng', '2025-02-01', 'Hoạt động'),
(4, 'DG004', 'Phạm Thị D', '0908765432', 'phamthid@gmail.com', 'Hải Phòng', '2025-02-10', 'Tạm ngưng'),
(5, 'DG005', 'Hoàng Văn E', '0934567890', 'hoangvane@gmail.com', 'Cần Thơ', '2025-03-01', 'Hoạt động'),
(6, 'DG006', 'Đỗ Thị F', '0945678901', 'dothif@gmail.com', 'Huế', '2025-03-12', 'Hoạt động'),
(7, 'DG007', 'Bùi Quang G', '0956789012', 'buiquangg@gmail.com', 'Nha Trang', '2025-03-20', 'Hoạt động'),
(8, 'DG008', 'Vũ Thị H', '0967890123', 'vuthih@gmail.com', 'Vinh', '2025-04-01', 'Hoạt động'),
(9, 'DG009', 'Ngô Văn I', '0978901234', 'ngovani@gmail.com', 'Quảng Ninh', '2025-04-05', 'Tạm ngưng'),
(10, 'DG010', 'Đinh Thị K', '0989012345', 'dinhthik@gmail.com', 'Bình Dương', '2025-04-10', 'Hoạt động');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `muon_tra`
--

CREATE TABLE `muon_tra` (
  `ID` int(11) NOT NULL COMMENT 'Mã giao dịch',
  `MaDocGia` int(11) NOT NULL COMMENT 'Mã độc giả (liên kết doc_gia)',
  `MaSach` int(11) NOT NULL COMMENT 'Mã sách (liên kết sach)',
  `NgayMuon` datetime NOT NULL COMMENT 'Thời điểm mượn',
  `HanTra` date NOT NULL COMMENT 'Hạn trả (ngày)',
  `NgayTra` datetime DEFAULT NULL COMMENT 'Thời điểm trả thực tế (NULL nếu chưa trả)',
  `TienPhat` decimal(10,2) DEFAULT 0.00 COMMENT 'Tiền phạt nếu trả trễ',
  `GhiChu` text DEFAULT NULL COMMENT 'Ghi chú thêm',
  `TrangThai` varchar(20) DEFAULT NULL COMMENT 'Đã trả / Đang mượn / Quá hạn (cập nhật bằng tay hoặc trigger)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Lịch sử mượn/trả sách';

--
-- Đang đổ dữ liệu cho bảng `muon_tra`
--

INSERT INTO `muon_tra` (`ID`, `MaDocGia`, `MaSach`, `NgayMuon`, `HanTra`, `NgayTra`, `TienPhat`, `GhiChu`, `TrangThai`) VALUES
(1, 1, 1, '2026-03-10 09:30:00', '2026-03-24', NULL, 0.00, 'Mượn sách Lập trình C', 'Đang mượn'),
(2, 2, 3, '2026-03-12 14:00:00', '2026-03-26', NULL, 0.00, 'Mượn Clean Code', 'Đang mượn'),
(3, 3, 2, '2026-03-05 08:15:00', '2026-03-19', '2026-03-18 10:00:00', 0.00, 'Đã trả sách 1984', 'Đã trả'),
(4, 4, 5, '2026-03-08 11:20:00', '2026-03-22', NULL, 0.00, 'Mượn Lịch sử Việt Nam', 'Đang mượn'),
(5, 5, 7, '2026-02-28 13:45:00', '2026-03-14', '2026-03-13 09:30:00', 0.00, 'Trả giáo trình đúng hạn', 'Đã trả'),
(6, 6, 4, '2026-03-01 10:00:00', '2026-03-15', '2026-03-16 08:00:00', 5000.00, 'Trả trễ 1 ngày, phạt 5k', 'Đã trả'),
(7, 7, 6, '2026-03-09 16:30:00', '2026-03-23', NULL, 0.00, 'Mượn Đắc nhân tâm', 'Đang mượn'),
(8, 8, 8, '2026-02-20 09:00:00', '2026-03-06', NULL, 15000.00, 'Quá hạn 10 ngày, phạt 15k', 'Quá hạn'),
(9, 9, 9, '2026-03-14 08:45:00', '2026-03-28', NULL, 0.00, 'Mượn Harry Potter', 'Đang mượn'),
(10, 10, 10, '2026-03-07 15:10:00', '2026-03-21', '2026-03-20 11:00:00', 0.00, 'Trả Kinh tế học vĩ mô', 'Đã trả');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quan_tri_vien`
--

CREATE TABLE `quan_tri_vien` (
  `ID` int(11) NOT NULL COMMENT 'Mã quản trị viên (tự động tăng)',
  `TenDangNhap` varchar(50) NOT NULL COMMENT 'Tên đăng nhập, duy nhất, không dấu',
  `MatKhau` varchar(255) NOT NULL COMMENT 'Mật khẩu đã mã hóa (không lưu plain text)',
  `HoTen` varchar(100) DEFAULT NULL COMMENT 'Họ tên đầy đủ',
  `NgayTao` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo tài khoản'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Bảng chứa thông tin tài khoản quản trị viên';

--
-- Đang đổ dữ liệu cho bảng `quan_tri_vien`
--

INSERT INTO `quan_tri_vien` (`ID`, `TenDangNhap`, `MatKhau`, `HoTen`, `NgayTao`) VALUES
(1, 'admin01', 'hashed_123', 'Nguyễn Văn Admin', '2026-03-16 21:33:14'),
(2, 'admin02', 'hashed_123', 'Trần Thị Quản', '2026-03-16 21:33:14'),
(3, 'admin03', 'hashed_123', 'Lê Văn Lý', '2026-03-16 21:33:14'),
(4, 'admin04', 'hashed_123', 'Phạm Thị Hằng', '2026-03-16 21:33:14'),
(5, 'admin05', 'hashed_123', 'Hoàng Văn Nam', '2026-03-16 21:33:14'),
(6, 'admin06', 'hashed_123', 'Đỗ Thị Thảo', '2026-03-16 21:33:14'),
(7, 'admin07', 'hashed_123', 'Bùi Quang Huy', '2026-03-16 21:33:14'),
(8, 'admin08', 'hashed_123', 'Vũ Thị Lan', '2026-03-16 21:33:14'),
(9, 'admin09', 'hashed_123', 'Ngô Văn Phúc', '2026-03-16 21:33:14'),
(10, 'admin10', 'hashed_123', 'Đinh Thị Thu', '2026-03-16 21:33:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sach`
--

CREATE TABLE `sach` (
  `ID` int(11) NOT NULL COMMENT 'Mã sách',
  `TenSach` varchar(255) NOT NULL COMMENT 'Tên sách',
  `TacGia` varchar(100) DEFAULT NULL COMMENT 'Tác giả',
  `MaTheLoai` int(11) DEFAULT NULL COMMENT 'Mã thể loại (liên kết bảng the_loai)',
  `NhaXuatBan` varchar(100) DEFAULT NULL COMMENT 'Nhà xuất bản',
  `NamXB` year(4) DEFAULT NULL COMMENT 'Năm xuất bản',
  `TongSo` int(11) NOT NULL DEFAULT 0 COMMENT 'Tổng số bản sao',
  `ConLai` int(11) NOT NULL DEFAULT 0 COMMENT 'Số bản còn trong thư viện',
  `TrangThai` varchar(20) GENERATED ALWAYS AS (case when `ConLai` > 0 then 'Còn sách' else 'Đã hết' end) STORED COMMENT 'Trạng thái sách (tự động tính)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Thông tin đầu sách';

--
-- Đang đổ dữ liệu cho bảng `sach`
--

INSERT INTO `sach` (`ID`, `TenSach`, `TacGia`, `MaTheLoai`, `NhaXuatBan`, `NamXB`, `TongSo`, `ConLai`) VALUES
(1, 'Lập trình C cơ bản', 'Nguyễn Văn A', 1, 'NXB Giáo dục', '2020', 15, 10),
(2, '1984', 'George Orwell', 3, 'NXB Văn học', '2019', 8, 2),
(3, 'Clean Code', 'Robert C. Martin', 1, 'Prentice Hall', '2018', 5, 0),
(4, 'Thiết kế UI/UX hiện đại', 'Trần Minh', 1, 'O\'Reilly', '2021', 7, 4),
(5, 'Lịch sử Việt Nam', 'Phan Huy Lê', 5, 'NXB Đại học Sư phạm', '2017', 10, 6),
(6, 'Đắc nhân tâm', 'Dale Carnegie', 8, 'Simon & Schuster', '2016', 12, 8),
(7, 'Giáo trình Toán cao cấp', 'Lê Văn B', 9, 'NXB Đại học Quốc gia', '2022', 20, 15),
(8, 'Tâm lý học tội phạm', 'Stanton Samenow', 8, 'NXB Trẻ', '2015', 4, 1),
(9, 'Harry Potter và Hòn đá phù thủy', 'J.K. Rowling', 10, 'Bloomsbury', '2000', 6, 3),
(10, 'Kinh tế học vĩ mô', 'N.Gregory Mankiw', 4, 'Cengage Learning', '2020', 9, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `the_loai`
--

CREATE TABLE `the_loai` (
  `ID` int(11) NOT NULL COMMENT 'Mã thể loại',
  `TenTheLoai` varchar(100) NOT NULL COMMENT 'Tên thể loại (VD: Công nghệ, Văn học)',
  `MoTa` text DEFAULT NULL COMMENT 'Mô tả chi tiết về thể loại'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục các thể loại sách';

--
-- Đang đổ dữ liệu cho bảng `the_loai`
--

INSERT INTO `the_loai` (`ID`, `TenTheLoai`, `MoTa`) VALUES
(1, 'Công nghệ thông tin', 'Sách về lập trình, mạng, cơ sở dữ liệu...'),
(2, 'Khoa học', 'Vật lý, hóa học, sinh học...'),
(3, 'Văn học', 'Tiểu thuyết, truyện ngắn, thơ...'),
(4, 'Kinh tế', 'Quản trị, marketing, tài chính...'),
(5, 'Lịch sử', 'Lịch sử Việt Nam và thế giới'),
(6, 'Ngoại ngữ', 'Tiếng Anh, Nhật, Hàn...'),
(7, 'Nghệ thuật', 'Hội họa, âm nhạc, điêu khắc...'),
(8, 'Tâm lý', 'Tâm lý học, kỹ năng sống'),
(9, 'Giáo trình', 'Sách giáo khoa, giáo trình đại học'),
(10, 'Thiếu nhi', 'Truyện tranh, sách cho trẻ em');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `doc_gia`
--
ALTER TABLE `doc_gia`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `MaDocGia` (`MaDocGia`);

--
-- Chỉ mục cho bảng `muon_tra`
--
ALTER TABLE `muon_tra`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaDocGia` (`MaDocGia`),
  ADD KEY `MaSach` (`MaSach`);

--
-- Chỉ mục cho bảng `quan_tri_vien`
--
ALTER TABLE `quan_tri_vien`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `TenDangNhap` (`TenDangNhap`);

--
-- Chỉ mục cho bảng `sach`
--
ALTER TABLE `sach`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaTheLoai` (`MaTheLoai`);

--
-- Chỉ mục cho bảng `the_loai`
--
ALTER TABLE `the_loai`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `TenTheLoai` (`TenTheLoai`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `doc_gia`
--
ALTER TABLE `doc_gia`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã độc giả (tự động tăng)', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `muon_tra`
--
ALTER TABLE `muon_tra`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã giao dịch', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `quan_tri_vien`
--
ALTER TABLE `quan_tri_vien`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã quản trị viên (tự động tăng)', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `sach`
--
ALTER TABLE `sach`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã sách', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `the_loai`
--
ALTER TABLE `the_loai`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã thể loại', AUTO_INCREMENT=11;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `muon_tra`
--
ALTER TABLE `muon_tra`
  ADD CONSTRAINT `muon_tra_ibfk_1` FOREIGN KEY (`MaDocGia`) REFERENCES `doc_gia` (`ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `muon_tra_ibfk_2` FOREIGN KEY (`MaSach`) REFERENCES `sach` (`ID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `sach`
--
ALTER TABLE `sach`
  ADD CONSTRAINT `sach_ibfk_1` FOREIGN KEY (`MaTheLoai`) REFERENCES `the_loai` (`ID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
