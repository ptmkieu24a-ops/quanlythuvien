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