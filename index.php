<!-- CHỨC NĂNG FILE: Frontend - Trang chủ của ứng dụng quản lý thư viện -->

<?php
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

        <?php include("./includes/sidebar.php"); ?>
        <main id="ispci8" class="main">
            <div class="page-title">
                Bảng Điều Khiển
            </div>
            <section class="cards-grid" id="i7arce">
                <div class="card gjs-t-border" id="inf85i">
                    <div class="card-top" id="i39rnf">
                        <div class="card-icon" id="iacyly">
                            <img alt="Books icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-book-open.svg?color=%23334155" id="iclk97" />
                        </div>
                        <div class="card-title" id="io01f2">Tổng số sách</div>
                    </div>
                    <div class="card-value" id="ipitem"><?php echo $totalSach; ?></div>
                </div>
                <div class="card gjs-t-border" id="in3yx5">
                    <div class="card-top" id="is9hjh">
                        <div class="card-icon" id="isecww">
                            <img alt="Readers icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-user-square.svg?color=%23334155" id="i9u3aa" />
                        </div>
                        <div class="card-title" id="iwnqx9">Độc giả hoạt động</div>
                    </div>
                    <div class="card-value" id="i5euch"><?php echo $totalDG; ?></div>
                </div>
                <div class="card gjs-t-border" id="iqs1f9">
                    <div class="card-top" id="i6zeod">
                        <div class="card-icon" id="i2vfai">
                            <img alt="Borrow icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-arrow-right-left.svg?color=%23334155"
                                id="iwzqaw" />
                        </div>
                        <div class="card-title" id="i59glj">Giao dịch hôm nay</div>
                    </div>
                    <div class="card-value" id="i1uk4r"><?php echo $totalGD; ?></div>
                </div>
                <div class="card gjs-t-border" id="il95by">
                    <div class="card-top" id="iqg2eg">
                        <div class="card-icon" id="iufgv7">
                            <img alt="Overdue icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-alarm-clock.svg?color=%23334155" id="iwf4s2" />
                        </div>
                        <div class="card-title" id="i2am8t">Quá hạn</div>
                    </div>
                    <div class="card-value" id="irxqg4"><?php echo $totalQH; ?></div>
                </div>
            </section>
            <section id="ijhvbd" class="actions">
                <button type="button" id="iuh8lz" class="gjs-t-button">
                    <img alt="Add book" width="18" height="18"
                        src="https://api.iconify.design/lucide-plus.svg?color=white" id="itawdg" class="image-icon" />
                    Thêm sách mới
                </button>
                <button type="button" id="ip9e3i" class="gjs-t-button">
                    <img alt="Add reader" width="18" height="18"
                        src="https://api.iconify.design/lucide-user-plus.svg?color=white" id="iu1kn1"
                        class="image-icon" />
                    Thêm độc giả
                </button>
                <button type="button" id="ijaf9m" class="gjs-t-button">
                    <img alt="New transaction" width="18" height="18"
                        src="https://api.iconify.design/lucide-scan-line.svg?color=white" id="ilgflo"
                        class="image-icon" />
                    Giao dịch mượn/trả
                </button>
                <button type="button" id="i3cnud" class="gjs-t-button">
                    <img alt="Export" width="18" height="18"
                        src="https://api.iconify.design/lucide-file-down.svg?color=white" id="i2j6ki"
                        class="image-icon" />
                    Xuất báo cáo
                </button>
            </section>
            <section class="data-panel" id="iyi5uz">
                <div class="panel-head" id="irzdz1">
                    <h2 id="i6cvvl" class="gjs-t-h2">Hoạt động gần đây</h2>
                </div>
                <div id="istmgp" class="table-wrap">
                    <table class="table table-hover align-middle" id="iuxxgb">
                        <thead id="iyo7nl">
                            <tr id="inimrk">
                                <th scope="col" id="ihxa3u" class="cell">Thời gian</th>
                                <th scope="col" id="iemvyh" class="cell">Loại</th>
                                <th scope="col" id="iebp6h" class="cell">Người thực hiện</th>
                                <th scope="col" id="ix58kn" class="cell">Chi tiết</th>
                                <th scope="col" id="i8chqi" class="cell">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td class="cell"><?php echo date("H:i", strtotime($row['NgayMuon'])); ?></td>
                                <td class="cell">Mượn/Trả</td>
                                <td class="cell"><?php echo $row['HoTen']; ?></td>
                                <td class="cell"><?php echo $row['TenSach']; ?></td>
                                <td class="cell">
                                    <span class="badge text-bg-primary cell">
                                        <?php echo $row['TrangThai']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php include("./includes/footer.php"); ?>
        </main>
    </div>
    <!-- <script data-scope="sidebar-toggle" id="isukb5">
        (function() {
            const rootShell = document.querySelector('[data-gjs-name="Content Shell"]');
            const sidebar = document.querySelector('[data-js="sidebar"]');
            const toggleBtn = document.querySelector('[data-js="sidebar-toggle"]');
            const iconEl = toggleBtn ? toggleBtn.querySelector('img') : null;

            function updateLayoutState(collapsed) {
                if (!rootShell) return;
                rootShell.classList.toggle('sidebar-collapsed', collapsed);
                if (iconEl) {
                    iconEl.src = collapsed ?
                        'https://api.iconify.design/lucide-panel-right.svg?color=%23334155' :
                        'https://api.iconify.design/lucide-panel-left.svg?color=%23334155';
                    iconEl.alt = collapsed ? 'Expand' : 'Collapse';
                }
            }

            function init() {
                if (!toggleBtn || !sidebar) return;
                let collapsed = false;
                toggleBtn.addEventListener('click', function() {
                    collapsed = !collapsed;
                    sidebar.classList.toggle('collapsed', collapsed);
                    updateLayoutState(collapsed);
                });
                updateLayoutState(collapsed);
            }

            init();
        })();
    </script> -->
    <script src="assets\js\sidebar-toggle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" id="irscdl"></script>
</body>

</html>