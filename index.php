<?php
include("includes/auth_check.php");
include("config/db_config.php");

// tổng sách
$sqlSach = "SELECT COUNT(*) as total FROM sach";
$resultSach = $conn->query($sqlSach);
$rowSach = $resultSach->fetch_assoc();
$totalSach = $rowSach['total'];

// độc giả
$sqlDG = "SELECT COUNT(*) as total FROM doc_gia WHERE TrangThai='Hoạt động'";
$resultDG = $conn->query($sqlDG);
$rowDG = $resultDG->fetch_assoc();
$totalDG = $rowDG['total'];

// giao dịch hôm nay
$sqlGD = "SELECT COUNT(*) as total FROM muon_tra WHERE DATE(NgayMuon)=CURDATE()";
$resultGD = $conn->query($sqlGD);
$rowGD = $resultGD->fetch_assoc();
$totalGD = $rowGD['total'];

// quá hạn
$sqlQH = "SELECT COUNT(*) as total FROM muon_tra WHERE TrangThai='Quá hạn'";
$resultQH = $conn->query($sqlQH);
$rowQH = $resultQH->fetch_assoc();
$totalQH = $rowQH['total'];

$sqlHoatDong = "
SELECT 
    muon_tra.NgayMuon,
    doc_gia.HoTen,
    sach.TenSach,
    muon_tra.TrangThai
FROM muon_tra
JOIN doc_gia ON muon_tra.MaDocGia = doc_gia.ID
JOIN sach ON muon_tra.MaSach = sach.ID
ORDER BY muon_tra.NgayMuon DESC
LIMIT 5
";

$result = $conn->query($sqlHoatDong);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="robots" content="index,follow" />
    <meta name="generator" content="GrapesJS Studio" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap"
        rel="stylesheet" />

    <!-- bootstrapbootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="assets\css\style.css" />

    <title>Trang chủ - Quản lý Thư viện</title>
    <link rel="icon" type="images/png" href="assets/images/LOGO.png">
    <style>
        /* ===== CONTENT ===== */
        .content {
            flex: 1;
            padding: 25px;
        }

        /* ===== STATS ===== */
        .book-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            border-left: 5px solid var(--primary-navy);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .stat-card .label {
            color: #64748b;
        }

        .stat-card .value {
            font-size: 24px;
            font-weight: 700;
        }

        /* ===== TOOLBAR ===== */
        .book-toolbar {
            background: #fff;
            padding: 15px;
            border-radius: 14px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .book-toolbar input,
        .book-toolbar select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .btn-add {
            background: var(--primary-navy);
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-add:hover {
            background: var(--primary-navy);
            opacity: 0.9;
        }

        /* ===== TABLE ===== */
        .table-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.05);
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
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .out {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ===== PAGE TITLE ===== */

        .page-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
        }
    </style>
</head>

<body id="ipo76" class="gjs-t-body layout-root">

    <?php include("./includes/header.php"); ?>

    <div class="content-shell" id="ifotz">

        <?php include("./includes/book_modal.php"); ?>
        <?php include("./includes/reader_modal.php"); ?>
        <?php include("./includes/borrow_modal.php"); ?>
        <?php include("./includes/sidebar.php"); ?>

        <!-- ===== CONTENT ===== -->
        <div class="content">
            <div class="page-title">
                Bảng Điều Khiển
            </div>
            <!-- STATS -->
            <div class="book-stats-grid">
                <div class="stat-card">
                    <div class="label">Tổng số sách</div>
                    <div class="value"><?php echo $totalSach; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--warning)">
                    <div class="label">Độc giả hoạt động</div>
                    <div class="value"><?php echo $totalDG; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--success)">
                    <div class="label">Giao dịch hôm nay</div>
                    <div class="value"><?php echo $totalGD; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--danger)">
                    <div class="label">Quá hạn</div>
                    <div class="value"><?php echo $totalQH; ?></div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="book-toolbar">
                <button class="btn-add" onclick="openModal()">
                    <i class="fa fa-plus"></i> Thêm sách mới
                </button>
                <button class="btn-add" onclick="openReaderModal()">
                    <i class="fa fa-user-plus"></i> Thêm độc giả
                </button>
                <button class="btn-add" onclick="openBorrowModal()">
                    <i class="fa fa-exchange"></i> Giao dịch mượn/trả
                </button>
                <!-- <button class="btn-add">
                    <i class="fa fa-download"></i> Xuất báo cáo
                </button> -->
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <table id="activityTable" class="data-table">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Loại</th>
                            <th>Người thực hiện</th>
                            <th>Chi tiết</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <!-- <td><?php echo date("H:i", strtotime($row['NgayMuon'])); ?></td> -->
                                <td>
                                    <?php
                                    $ngayMuon = $row['NgayMuon'];

                                    // Ngày của dữ liệu
                                    $dateMuon = date("Y-m-d", strtotime($ngayMuon));

                                    // Ngày hôm nay
                                    $today = date("Y-m-d");

                                    if ($dateMuon == $today) {
                                        // Nếu là hôm nay → chỉ hiện giờ:phút
                                        echo date("H:i", strtotime($ngayMuon));
                                    } else {
                                        // Nếu là ngày cũ → hiện giờ:phút + ngày
                                        echo date("H:i d/m/Y", strtotime($ngayMuon));
                                    }
                                    ?>
                                </td>
                                <td>Mượn/Trả</td>
                                <td><?php echo $row['HoTen']; ?></td>
                                <td><?php echo $row['TenSach']; ?></td>
                                <td>
                                    <?php
                                    if ($row['TrangThai'] == 'Đang mượn') {
                                        echo '<span class="status" style="background:#fef3c7;color:#92400e;">' . $row['TrangThai'] . '</span>';
                                    } elseif ($row['TrangThai'] == 'Đã trả') {
                                        echo '<span class="status available">' . $row['TrangThai'] . '</span>';
                                    } else {
                                        echo '<span class="status out">' . $row['TrangThai'] . '</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php include("./includes/footer.php"); ?>
        </div>
    </div>

    <script src="assets\js\book-modal.js"></script>
    <script src="assets\js\reader-modal.js"></script>
    <script src="assets\js\borrow-modal.js"></script>
    <script src="assets\js\sidebar-toggle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" id="irscdl"></script>

    <script>
        /* ===== Tìm kiếm trên bảng hoạt động gần đây ===== */
        document.getElementById("globalSearch").addEventListener("keyup", function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll("#activityTable tbody tr");

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
            });
        });
    </script>
</body>

</html>