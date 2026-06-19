-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 19, 2026 lúc 01:15 PM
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
  `ID` int(11) NOT NULL COMMENT 'Mã độc giả (tự động tăng, dùng làm mã chính)',
  `HoTen` varchar(100) NOT NULL COMMENT 'Họ tên độc giả',
  `DienThoai` varchar(10) NOT NULL COMMENT 'Số điện thoại',
  `Email` varchar(100) DEFAULT NULL COMMENT 'Địa chỉ email',
  `DiaChi` varchar(255) DEFAULT NULL COMMENT 'Địa chỉ liên hệ (không bắt buộc)',
  `NgayDangKy` date DEFAULT NULL COMMENT 'Ngày đăng ký thành viên',
  `TrangThai` varchar(20) DEFAULT 'Hoạt động' COMMENT 'Hoạt động / Tạm ngưng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Thông tin độc giả (mã độc giả là ID)';

--
-- Đang đổ dữ liệu cho bảng `doc_gia`
--

INSERT INTO `doc_gia` (`ID`, `HoTen`, `DienThoai`, `Email`, `DiaChi`, `NgayDangKy`, `TrangThai`) VALUES
(1, 'Nguyễn Văn An', '0123456789', 'nguyenvana@gmail.com', 'Số 12, ngõ 34, phố Láng Hạ, Đống Đa, Hà Nội', '2025-01-10', 'Hoạt động'),
(2, 'Trần Thị Bích', '0987654321', 'tranthib@gmail.com', '123 Lê Lợi, Quận 1, TP.HCM', '2025-01-15', 'Hoạt động'),
(3, 'Lê Văn Cường', '0912345678', 'levanc@gmail.com', '45 Nguyễn Chí Thanh, Hải Châu, Đà Nẵng', '2025-02-01', 'Hoạt động'),
(4, 'Phạm Thị Dung', '0908765432', 'phamthid@gmail.com', '78 Trần Phú, Vinh, Nghệ An', '2025-02-10', 'Tạm ngưng'),
(6, 'Đỗ Thị Phượng', '0945678901', 'dothif@gmail.com', '23 Nguyễn Trãi, Thanh Xuân, Hà Nội', '2025-03-12', 'Hoạt động'),
(7, 'Bùi Quang Hải', '0956789012', 'buiquangg@gmail.com', '89 Hùng Vương, Nha Trang', '2025-03-20', 'Hoạt động'),
(8, 'Vũ Thị Hoa', '0967890123', 'vuthih@gmail.com', '12 Lý Tự Trọng, Cần Thơ', '2025-04-01', 'Hoạt động'),
(9, 'Ngô Văn Ích', '0978901234', 'ngovani@gmail.com', '67 Nguyễn Huệ, Quảng Ngãi', '2025-04-05', 'Tạm ngưng'),
(10, 'Đinh Thị Khánh', '0989012345', 'dinhthik@gmail.com', '34 Trần Hưng Đạo, Bình Dương', '2025-04-10', 'Hoạt động'),
(12, 'Đặng Tử Kỳ', '0337581446', 'tukyd@gmail.com', 'Quận 2, TP.HCM', '2026-05-17', 'Tạm ngưng'),
(14, 'h', '0123456789', '', '', '2026-06-05', 'Hoạt động');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `muon_tra`
--

CREATE TABLE `muon_tra` (
  `ID` int(11) NOT NULL COMMENT 'Mã giao dịch',
  `MaDocGia` int(11) NOT NULL COMMENT 'Mã độc giả (liên kết doc_gia.ID)',
  `MaSach` int(11) NOT NULL COMMENT 'Mã sách (liên kết sach.ID)',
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
(1, 1, 1, '2026-03-10 09:30:00', '2026-03-24', NULL, 0.00, 'Mượn sách Lập trình C', 'Quá hạn'),
(2, 2, 3, '2026-03-12 14:00:00', '2026-03-26', NULL, 0.00, 'Mượn Clean Code', 'Quá hạn'),
(4, 4, 5, '2026-03-08 11:20:00', '2026-03-22', '2026-05-17 22:31:35', 280000.00, 'Trả trễ 56 ngày', 'Đã trả'),
(6, 6, 4, '2026-03-01 10:00:00', '2026-03-15', '2026-03-16 08:00:00', 5000.00, 'Trả trễ 1 ngày', 'Đã trả'),
(7, 7, 6, '2026-03-09 16:30:00', '2026-03-23', NULL, 0.00, 'Mượn Đắc nhân tâm', 'Quá hạn'),
(8, 8, 8, '2026-05-15 10:32:00', '2026-05-30', NULL, 15000.00, 'Quá hạn 10 ngày', 'Quá hạn'),
(9, 9, 9, '2026-03-14 08:45:00', '2026-03-28', NULL, 0.00, 'Mượn Harry Potter', 'Quá hạn'),
(10, 10, 10, '2026-03-07 15:10:00', '2026-03-21', '2026-03-20 11:00:00', 0.00, 'Trả đúng hạn', 'Đã trả'),
(11, 1, 1, '2026-03-31 10:00:00', '2026-04-14', '2026-05-17 21:22:55', 165000.00, 'Trả trễ 33 ngày', 'Đã trả'),
(12, 2, 4, '2026-03-31 09:55:00', '2026-04-14', '2026-05-17 21:26:42', 165000.00, 'Trả trễ 33 ngày', 'Đã trả'),
(15, 6, 8, '2026-05-19 20:35:00', '2026-05-31', NULL, 0.00, NULL, 'Quá hạn'),
(16, 7, 8, '2026-05-19 21:04:00', '2026-05-21', NULL, 0.00, NULL, 'Quá hạn');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quan_tri_vien`
--

CREATE TABLE `quan_tri_vien` (
  `ID` int(11) NOT NULL COMMENT 'Mã quản trị viên (tự động tăng)',
  `TenDangNhap` varchar(50) NOT NULL COMMENT 'Tên đăng nhập, duy nhất',
  `MatKhau` varchar(255) NOT NULL COMMENT 'Mật khẩu đã mã hóa',
  `HoTen` varchar(100) DEFAULT NULL COMMENT 'Họ tên đầy đủ',
  `NgayTao` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo tài khoản'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Tài khoản quản trị viên';

--
-- Đang đổ dữ liệu cho bảng `quan_tri_vien`
--

INSERT INTO `quan_tri_vien` (`ID`, `TenDangNhap`, `MatKhau`, `HoTen`, `NgayTao`) VALUES
(11, 'admin1', '$2y$10$2y.Uyv6xHhOTXbhsbRuEQ.ZPw5zuMquhuD773wJ5QVNTn7vF/uUXC', 'Huỳnh Bích Trâm', '2026-06-19 13:12:49'),
(12, 'admin2', '$2y$10$5zIN22lY9b6l9U0kLdxDy.uIWV3Ly693o5qycV2DInFM2zOL7sy6K', 'Trần Thị Hoa', '2026-06-19 13:12:49'),
(13, 'admin3', '$2y$10$mdHSJhAN1eTAg8gt6fyKjufUBeMKIBwGgipgIc7MjsCSaCtUZDIqK', 'Lê Văn Lý', '2026-06-19 13:12:49'),
(14, 'admin4', '$2y$10$0QS7mEWNayetraIFFh8WSuU343DlRU3dRz6Syybr0tvWxfGg/PwjO', 'Phạm Thị Hằng', '2026-06-19 13:12:49'),
(15, 'admin5', '$2y$10$pSlM8gpmZ0RRG2DbgRem3ORH/4KglRZSxtZRJAvF67P6EiFVVAYF.', 'Hoàng Văn Nam', '2026-06-19 13:12:49'),
(16, 'admin6', '$2y$10$/H0POy2tzCn5.QqHmstWp.KC1v2WqWWTqyBxMDApcLvjQfWgi.PJq', 'Đỗ Thị Thảo', '2026-06-19 13:12:49'),
(17, 'admin7', '$2y$10$D93zrIGvLOWZitlRByzMb.8OcRi8.rTFIEHzJRK8JWwuXiirqV3Va', 'Bùi Quang Huy', '2026-06-19 13:12:49'),
(18, 'admin8', '$2y$10$wpuSJFC18wK/5MuUJOVaBOF9d78bxqejLKJcbz.Ox0XrtwdV6RCz.', 'Vũ Thị Lan', '2026-06-19 13:12:49'),
(19, 'admin9', '$2y$10$DuG7.gcgI57lm18O3992zuBQuydJcf80G9/IBf8d/2XhkOnrXsVd.', 'Ngô Văn Phúc', '2026-06-19 13:12:49'),
(20, 'admin10', '$2y$10$k0w2.6DTAs9yomkZlLjqke8bDTlQPhzkW/AdmPBnxEgfC0rWHizPC', 'Đinh Thị Thu', '2026-06-19 13:12:49');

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
(1, 'Lập trình C cơ bản', 'Nguyễn Văn A', 1, 'NXB Giáo dục', '2020', 15, 9),
(3, 'Clean Code', 'Robert C. Martin', 1, 'Prentice Hall', '2018', 5, 0),
(4, 'Thiết kế UI/UX hiện đại', 'Trần Minh', 1, 'O\'Reilly', '2021', 7, 4),
(5, 'Lịch sử Việt Nam', 'Phan Huy Lê', 5, 'NXB Đại học Sư phạm', '2017', 10, 7),
(6, 'Đắc nhân tâm', 'Dale Carnegie', 8, 'Simon & Schuster', '2016', 12, 8),
(7, 'Giáo trình Toán cao cấp', 'Lê Văn B', 9, 'NXB Đại học Quốc gia', '2022', 20, 15),
(8, 'Tâm lý học tội phạm', 'Stanton Samenow', 8, 'NXB Trẻ', '2015', 4, 0),
(9, 'Harry Potter và Hòn đá phù thủy', 'J.K. Rowling', 10, 'Bloomsbury', '2000', 6, 3),
(10, 'Kinh tế học vĩ mô', 'N.Gregory Mankiw', 4, 'Cengage Learning', '2020', 9, 5),
(14, 'Lập trình PHP', '', 1, '', '0000', 2, 2),
(15, 'Công nghệ thực phẩm', 'Thầy Phú', 9, '', '0000', 22, 22);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `the_loai`
--

CREATE TABLE `the_loai` (
  `ID` int(11) NOT NULL COMMENT 'Mã thể loại',
  `TenTheLoai` varchar(100) NOT NULL COMMENT 'Tên thể loại',
  `MoTa` text DEFAULT NULL COMMENT 'Mô tả chi tiết'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục thể loại sách';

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
  ADD PRIMARY KEY (`ID`);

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
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã độc giả (tự động tăng, dùng làm mã chính)', AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `muon_tra`
--
ALTER TABLE `muon_tra`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã giao dịch', AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `quan_tri_vien`
--
ALTER TABLE `quan_tri_vien`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã quản trị viên (tự động tăng)', AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `sach`
--
ALTER TABLE `sach`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mã sách', AUTO_INCREMENT=23;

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
