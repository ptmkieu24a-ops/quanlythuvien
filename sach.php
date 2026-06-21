<?php
// Kiểm tra đăng nhập trước tiên
include __DIR__ . '/includes/auth_check.php';
include __DIR__ . '/config/db_config.php';
$tl = $conn->query("SELECT * FROM the_loai");
$sql = "SELECT sach.*, the_loai.TenTheLoai 
        FROM sach 
        LEFT JOIN the_loai ON sach.MaTheLoai = the_loai.ID";
$result = $conn->query($sql);

// Tổng đầu sách
$tongSach = $conn->query("SELECT COUNT(*) as total FROM sach")->fetch_assoc()['total'];

// Số sách đang được mượn (Đang mượn + Quá hạn)
$soDangMuon = $conn->query("
    SELECT COUNT(*) as total 
    FROM muon_tra 
    WHERE TrangThai = 'Đang mượn' OR TrangThai = 'Quá hạn'
")->fetch_assoc()['total'];

// Tổng bản sách trong kho (TongSo)
$tongBanTrongKho = $conn->query("
    SELECT COALESCE(SUM(TongSo), 0) as total FROM sach
")->fetch_assoc()['total'];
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

    <title>Trang chủ - Quản lý Thư viện</title>
    <link rel="icon" type="images/png" href="assets/images/LOGO.png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>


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

    .action-btn {
        background: #f1f5f9;
        border: none;
        padding: 6px 8px;
        border-radius: 6px;
        cursor: pointer;
    }

    .action-btn:hover {
        background: var(--primary-navy);
        color: #fff;
    }

    /* ===== FIX ACTION COLUMN ===== */
    .table-card {
        overflow-x: auto;
    }

    #bookTable th:last-child,
    #bookTable td:last-child {
        width: 130px;
        min-width: 130px;
        text-align: right;
        white-space: nowrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
    }

    td[style*="text-align:right"] {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
    }

    .action-cell {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
    }

    /* ===== PAGE TITLE ===== */

    .page-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 25px;
    }
</style>


<!-- ===== MODAL ===== -->
<?php include("./includes/book_modal.php"); ?>

<body id="ipo76" class="gjs-t-body layout-root">
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <?php include("./includes/sidebar.php"); ?>

        <!-- ===== CONTENT ===== -->
        <div class="content">
            <div class="page-title">
                Quản Lý Sách
            </div>
            <!-- STATS -->
            <div class="book-stats-grid">
                <div class="stat-card">
                    <div class="label">Tổng đầu sách</div>
                    <div class="value" id="statTotalBooks"><?php echo $tongSach; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--warning)">
                    <div class="label">Sách đang mượn</div>
                    <div class="value" id="statBorrowedBooks"><?php echo $soDangMuon; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--success)">
                    <div class="label">Tổng bản sách trong kho</div>
                    <div class="value"><?php echo $tongBanTrongKho; ?></div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="book-toolbar">
                <select id="filterCategory">
                    <option value="all">Tất cả thể loại</option>
                    <?php
                    $rs = $conn->query("SELECT * FROM the_loai");
                    while ($tl = $rs->fetch_assoc()) {
                        echo "<option value='{$tl['TenTheLoai']}'>{$tl['TenTheLoai']}</option>";
                    }
                    ?>
                </select>

                <button class="btn-add" onclick="openModal()">
                    <i class="fa-solid fa-plus"></i> Thêm sách
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <table id="bookTable">
                    <thead>
                        <tr>
                            <th>Tên sách</th>
                            <th>Thể loại</th>
                            <th>Số lượng</th>
                            <th>Trạng thái</th>
                            <th style="text-align:right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr data-id="<?php echo $row['ID']; ?>"
                                data-tacgia="<?php echo htmlspecialchars($row['TacGia'] ?? ''); ?>"
                                data-nhaxuatban="<?php echo htmlspecialchars($row['NhaXuatBan'] ?? ''); ?>"
                                data-namxb="<?php echo $row['NamXB'] ?? ''; ?>">
                                <!-- tạm ẩn, có thể truy vấn nhanh những thông tin trên bằng js dataset -->


                                <td><?php echo htmlspecialchars($row['TenSach']); ?></td>
                                <td><?php echo htmlspecialchars($row['TenTheLoai'] ?? 'Không có'); ?></td>
                                <td><?php echo $row['ConLai']; ?></td>

                                <td>
                                    <span class="status <?php echo $row['ConLai'] > 0 ? 'available' : 'out'; ?>">
                                        <?php echo $row['ConLai'] > 0 ? 'Còn sách' : 'Đã hết'; ?>
                                    </span>
                                </td>

                                <td class="action-cell">
                                    <button class="action-btn edit-btn"><i class="fa-solid fa-pen"></i></button>
                                    <button class="action-btn delete-btn"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php include("./includes/footer.php"); ?>

        </div>

    </div>


    <script>
        /* ===== Xoá & Sửa (Event Delegation) ===== */
        document.querySelector("#bookTable tbody").addEventListener("click", function(e) {
            const row = e.target.closest("tr");
            if (!row) return;
            const id = row.dataset.id;

            // XOÁ
            if (e.target.closest(".delete-btn")) {

                if (confirm("Xoá sách này?")) {
                    fetch("modules/books/delete.php", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },
                            body: "id=" + id
                        })
                        .then(res => res.text())
                        .then(data => {
                            if (data.trim() === "success") {
                                row.remove();
                                updateStats();
                            } else {
                                alert("Xoá thất bại");
                            }
                        });
                }
            }

            // SỬA
            if (e.target.closest(".edit-btn")) {
                openModal(true, row);
            }
        });

        /* ===== Tìm kiếm ===== */
        document.getElementById("globalSearch").addEventListener("keyup", function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll("#bookTable tbody tr");

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
            });
        });

        /* ===== Lọc thể loại ===== */
        document.querySelector(".book-toolbar select").addEventListener("change", function() {
            const value = this.value;
            const rows = document.querySelectorAll("#bookTable tbody tr");

            rows.forEach(row => {
                if (value === "all") {
                    row.style.display = "";
                } else {
                    row.style.display = row.cells[1].innerText === value ? "" : "none";
                }
            });
        });
    </script>

    <script src="assets\js\book-modal.js"></script>
    <script src="assets\js\sidebar-toggle.js"></script>
    <script src="assets\js\menu-active.js"></script>
</body>

</html>