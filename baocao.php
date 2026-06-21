<?php
// Kiểm tra đăng nhập trước tiên
include("includes/auth_check.php");
include("config/db_config.php");

// tổng đầu sách
$sqlTongSach = "SELECT COUNT(*) as total FROM sach";
$tongDauSach = $conn->query($sqlTongSach)->fetch_assoc()['total'];

// tổng độc giả
$sqlTongDocGia = "SELECT COUNT(*) as total FROM doc_gia";
$tongDocGia = $conn->query($sqlTongDocGia)->fetch_assoc()['total'];

// đang mượn (bao gồm quá hạn)
$sqlDangMuon = "SELECT COUNT(*) as total FROM muon_tra WHERE TrangThai='Đang mượn' OR TrangThai='Quá hạn'";
$soDangMuon = $conn->query($sqlDangMuon)->fetch_assoc()['total'];

// trễ hạn (quá hạn)
$sqlTreHan = "SELECT COUNT(*) as total FROM muon_tra WHERE TrangThai='Quá hạn'";
$soTreHan = $conn->query($sqlTreHan)->fetch_assoc()['total'];

// sách mượn nhiều nhất
$sqlSachMuonNhieu = "
SELECT sach.TenSach, the_loai.TenTheLoai, COUNT(muon_tra.ID) as SoLuong
FROM muon_tra
JOIN sach ON muon_tra.MaSach = sach.ID
LEFT JOIN the_loai ON sach.MaTheLoai = the_loai.ID
GROUP BY muon_tra.MaSach
ORDER BY SoLuong DESC
LIMIT 5
";
$ketQuaSachMuonNhieu = $conn->query($sqlSachMuonNhieu);

// độc giả mượn nhiều nhất
$sqlDocGiaMuonNhieu = "
SELECT doc_gia.HoTen, COUNT(muon_tra.ID) as SoLuong
FROM muon_tra
JOIN doc_gia ON muon_tra.MaDocGia = doc_gia.ID
GROUP BY muon_tra.MaDocGia
ORDER BY SoLuong DESC
LIMIT 5
";
$ketQuaDocGiaMuonNhieu = $conn->query($sqlDocGiaMuonNhieu);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="robots" content="index,follow" />
    <meta name="generator" content="GrapesJS Studio" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap"
        rel="stylesheet" />

    <!-- bootstrapbootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="assets\css\style.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <title>Trang chủ - Quản lý Thư viện</title>
    <link rel="icon" type="images/png" href="assets/images/LOGO.png">
</head>

<style>
    .content {
        flex: 1;
        padding: 25px;
    }

    /* tiêu đề */

    .page-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    /* card thống kê */

    .report-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: #fff;
        padding: 22px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
    }

    .stat-box i {
        font-size: 22px;
        color: #1e3a8a;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 700;
    }

    .stat-label {
        font-size: 13px;
        color: #64748b;
    }

    /* bảng */

    .table-card {
        background: #fff;
        border-radius: 14px;
        padding: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .table-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f1f5f9;
        padding: 14px;
        text-align: left;
        font-size: 13px;
        text-transform: uppercase;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    tr:hover {
        background: #f8fafc;
    }
</style>

<body id="ipo76" class="gjs-t-body layout-root">
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <?php include("./includes/sidebar.php"); ?>

        <div class="content">

            <div class="page-title">
                Báo Cáo Thống Kê
            </div>


            <!-- thống kê -->

            <div class="report-stats">

                <div class="stat-box">
                    <i class="fa fa-book"></i>
                    <div>
                        <div class="stat-value"><?php echo $tongDauSach; ?></div>
                        <div class="stat-label">Tổng số sách</div>
                    </div>
                </div>

                <div class="stat-box">
                    <i class="fa fa-users"></i>
                    <div>
                        <div class="stat-value"><?php echo $tongDocGia; ?></div>
                        <div class="stat-label">Tổng độc giả</div>
                    </div>
                </div>

                <div class="stat-box">
                    <i class="fa fa-clock"></i>
                    <div>
                        <div class="stat-value"><?php echo $soDangMuon; ?></div>
                        <div class="stat-label">Đang mượn</div>
                    </div>
                </div>

                <div class="stat-box">
                    <i class="fa fa-exclamation-triangle"></i>
                    <div>
                        <div class="stat-value"><?php echo $soTreHan; ?></div>
                        <div class="stat-label">Trễ hạn</div>
                    </div>
                </div>

            </div>


            <!-- bảng sách mượn nhiều -->

            <div class="table-card">

                <div class="table-title">
                    Sách được mượn nhiều
                </div>

                <table id="topBookTable">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sách</th>
                            <th>Thể loại</th>
                            <th>Số lượt mượn</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $stt = 1;
                        while ($dongSach = $ketQuaSachMuonNhieu->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td><?php echo $dongSach['TenSach']; ?></td>
                                <td><?php echo $dongSach['TenTheLoai']; ?></td>
                                <td><?php echo $dongSach['SoLuong']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>


            <!-- bảng độc giả mượn nhiều -->

            <div class="table-card">

                <div class="table-title">
                    Độc giả mượn nhiều
                </div>

                <table id="topReaderTable">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên độc giả</th>
                            <th>Số sách đã mượn</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $stt = 1;
                        while ($dongDocGia = $ketQuaDocGiaMuonNhieu->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td><?php echo $dongDocGia['HoTen']; ?></td>
                                <td><?php echo $dongDocGia['SoLuong']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php include("./includes/footer.php"); ?>

            </div>
        </div>

        <script>
    //     document.getElementById("globalSearch").addEventListener("keyup", function() {
    //     const filter = this.value.toLowerCase();
    //     document.querySelectorAll("table tbody tr").forEach(row => {
    //         row.style.display =
    //             row.innerText.toLowerCase().includes(filter)
    //             ? ""
    //             : "none";
    //     });
    // });
            // tìm kiếm từng bảng
            document.getElementById("globalSearch").addEventListener("keyup", function() {

            const filter = this.value.toLowerCase();

            // Bảng sách
            let foundBook = false;
            document.querySelectorAll("#topBookTable tbody tr").forEach(row => {
                const match = row.innerText.toLowerCase().includes(filter);

                if (match) foundBook = true;

                row.style.display = match || filter === "" ? "" : "none";
            });

            // Bảng độc giả
            let foundReader = false;
            document.querySelectorAll("#topReaderTable tbody tr").forEach(row => {
                const match = row.innerText.toLowerCase().includes(filter);

                if (match) foundReader = true;

                row.style.display = match || filter === "" ? "" : "none";
            });

            // Nếu không có kết quả ở bảng độc giả thì hiện lại toàn bộ
            if (!foundReader) {
                document.querySelectorAll("#topReaderTable tbody tr").forEach(row => {
                    row.style.display = "";
                });
            }

            // Nếu không có kết quả ở bảng sách thì hiện lại toàn bộ
            if (!foundBook) {
                document.querySelectorAll("#topBookTable tbody tr").forEach(row => {
                    row.style.display = "";
                });
            }

        });
        </script>

        <!-- chuyển động của menu -->
        <script src="assets\js\sidebar-toggle.js"></script>
        <script src="assets\js\menu-active.js"></script>

</body>

</html>