<?php
// Kiểm tra đăng nhập trước tiên
include("includes/auth_check.php");
include("config/db_config.php");

/* ===== TỰ ĐỘNG QUÁ HẠN ===== */

// Hoàn tác bản ghi bị đánh sai "Quá hạn" (hạn trả vẫn còn trong tương lai hoặc hôm nay)
$conn->query("
    UPDATE muon_tra
    SET TrangThai = 'Đang mượn'
    WHERE TrangThai = 'Quá hạn'
    AND HanTra >= DATE(NOW())
");

// Đánh dấu quá hạn đúng: chỉ những bản ghi hạn trả đã qua ngày hôm nay
$conn->query("
    UPDATE muon_tra
    SET TrangThai = 'Quá hạn'
    WHERE TrangThai = 'Đang mượn'
    AND HanTra < DATE(NOW())
");

/* ===== LẤY DANH SÁCH MƯỢN TRẢ ===== */

$sql = "SELECT mt.*, dg.HoTen, s.TenSach
        FROM muon_tra mt
        JOIN doc_gia dg ON mt.MaDocGia = dg.ID
        JOIN sach s ON mt.MaSach = s.ID
        ORDER BY mt.NgayMuon DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Lỗi SQL: " . $conn->error);
}

/* ===== THỐNG KÊ TỪ CSDL ===== */

// tổng số giao dịch
$tongGiaoDich = $conn->query("
    SELECT COUNT(*) as total FROM muon_tra
")->fetch_assoc()['total'];

// đang mượn (bao gồm quá hạn)
$soDangMuon = $conn->query("
    SELECT COUNT(*) as total FROM muon_tra
    WHERE TrangThai = 'Đang mượn' OR TrangThai = 'Quá hạn'
")->fetch_assoc()['total'];

// đã trả
$soDaTra = $conn->query("
    SELECT COUNT(*) as total FROM muon_tra
    WHERE TrangThai = 'Đã trả'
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

    <!-- Tom Select cho tính năng tìm kiếm trong dropdown -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <link rel="stylesheet" href="assets\css\style.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <title>Trang chủ - Quản lý Thư viện</title>
    <link rel="icon" type="images/png" href="assets/images/LOGO.png">
</head>


<style>
    /* ===== CONTENT ===== */

    .content {
        flex: 1;
        padding: 25px;
    }

    /* ===== PAGE TITLE ===== */

    .page-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 25px;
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

    .borrow-toolbar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        background: #fff;
        padding: 15px;
        border-radius: 14px;
        flex-wrap: wrap;
        gap: 10px;
    }


    .btn-add {
        background: #1e3a8a;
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

    /* ===== STATUS ===== */

    .status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .borrowing {
        background: #fef3c7;
        color: #92400e;
    }

    .returned {
        background: #dcfce7;
        color: #166534;
    }

    .overdue {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ===== ACTION ===== */

    .action-cell {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 6px;
        background: #f1f5f9;
        cursor: pointer;
    }

    .action-btn:hover {
        background: #1e3a8a;
        color: #fff;
    }

    #borrowTable th:last-child {
        /* tên cột thao tác */
        text-align: center;
    }

    /* ===== TOM SELECT ===== */
    #borrowModal .ts-wrapper {
        margin: 10px 0;
    }
</style>


<!-- ===== MODAL THÊM GIAO DỊCH ===== -->
<div id="borrowModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4);
        justify-content:center; align-items:center; z-index:1000;">

    <div style="background:#fff; padding:25px; border-radius:12px; width:350px;">

        <h3 id="modalTitle">Thêm giao dịch</h3>

        <!-- tên độc giả -->
        <select id="readerId" placeholder="-- Chọn hoặc tìm kiếm độc giả --" autocomplete="off">

            <option value="">-- Chọn độc giả --</option>

            <?php
            $docgia = $conn->query("SELECT * FROM doc_gia");

            // Hiển thị thêm số điện thoại
            // thêm chú thích nếu độc giả đang bị tạm ngưng để người dùng dễ nhận biết khi chọn
            while ($dg = $docgia->fetch_assoc()) {
                $trangThaiDG = ($dg['TrangThai'] == 'Tạm ngưng') ? 'disabled' : '';
                $chuThich = ($dg['TrangThai'] == 'Tạm ngưng') ? ' (Tạm ngưng)' : '';
                echo "<option value='{$dg['ID']}' $trangThaiDG>
                            {$dg['HoTen']} - {$dg['DienThoai']} $chuThich
                        </option>";
            }
            ?>

        </select>

        <!-- tên sách -->
        <select id="bookId" placeholder="-- Chọn hoặc tìm kiếm sách --" autocomplete="off">

            <option value="">-- Chọn sách --</option>

            <?php
            $sach = $conn->query("SELECT * FROM sach");

            while ($s = $sach->fetch_assoc()) {
                $trangThaiS = ($s['ConLai'] <= 0) ? 'disabled' : '';
                echo "<option value='{$s['ID']}' $trangThaiS>
                            {$s['TenSach']} (Còn: {$s['ConLai']})
                        </option>";
            }
            ?>

        </select>


        <!-- ngày mượn -->
        <label>Ngày mượn (Kèm giờ)</label>
        <input type="datetime-local"
            id="borrowDate"
            style="width:100%; margin:10px 0; padding:8px;">

        <!-- hạn trả -->
        <label>Hạn trả</label>
        <input type="date"
            id="returnDate"
            style="width:100%; margin:10px 0; padding:8px;">


        <!-- trạng thái -->
        <select id="borrowStatus"
            style="width:100%; margin:10px 0; padding:8px;">

            <option value="Đang mượn">Đang mượn</option>
            <option value="Đã trả">Đã trả</option>
            <option value="Quá hạn">Quá hạn</option>

        </select>

        <div style="text-align:right; margin-top:10px;">

            <button onclick="closeModal()">Huỷ</button>

            <button onclick="saveBorrow()"
                style="background:#1a3a8a;
                    color:#fff;
                    border:none;
                    padding:10px 15px;
                    border-radius:8px;">

                Lưu
            </button>

        </div>

    </div>
</div>

<body id="ipo76" class="gjs-t-body layout-root">
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <?php include("./includes/sidebar.php"); ?>

        <div class="content">
            <div class="page-title">
                Quản lý Mượn / Trả
            </div>

            <!-- STATS -->
            <div class="book-stats-grid">
                <div class="stat-card">
                    <div class="label">Tổng giao dịch</div>
                    <div class="value" id="totalBorrow"><?php echo $tongGiaoDich; ?></div>
                </div>

                <div class="stat-card" style="border-left-color:var(--warning)">
                    <div class="label">Đang mượn</div>
                    <div class="value" id="borrowingCount"><?php echo $soDangMuon; ?></div>
                </div>

                <div class="stat-card" style="border-left-color:var(--success)">
                    <div class="label">Đã trả</div>
                    <div class="value" id="returnedCount"><?php echo $soDaTra; ?></div>
                </div>
            </div>

            <!-- ===== TOOLBAR ===== -->

            <div class="borrow-toolbar">

                <button class="btn-add">
                    <i class="fa fa-plus"></i> Thêm giao dịch
                </button>

            </div>


            <!-- ===== TABLE ===== -->

            <div class="table-card">

                <table id="borrowTable">

                    <thead>
                        <tr>
                            <th>Mã GD</th>
                            <th>Họ tên</th>
                            <th>Tên sách</th>
                            <th>Ngày mượn</th>
                            <th>Hạn trả</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr data-id="<?php echo $row['ID']; ?>"
                                data-reader-id="<?php echo $row['MaDocGia']; ?>"
                                data-book-id="<?php echo $row['MaSach']; ?>"
                                data-borrow-date="<?php echo date("Y-m-d\TH:i", strtotime($row['NgayMuon'])); ?>">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['HoTen']; ?></td>
                                <td><?php echo $row['TenSach']; ?></td>
                                <td><?php echo date("H:i d/m/Y", strtotime($row['NgayMuon'])); ?></td>
                                <td><?php echo date("d/m/Y", strtotime($row['HanTra'])); ?></td>
                                <td>
                                    <span class="status 
                                        <?php
                                        if ($row['TrangThai'] == "Đang mượn") echo "borrowing";
                                        elseif ($row['TrangThai'] == "Đã trả") echo "returned";
                                        else echo "overdue";
                                        ?>">
                                        <?php echo $row['TrangThai']; ?>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button class="action-btn edit-btn"
                                        data-id="<?php echo $row['ID']; ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <button class="action-btn return-btn"
                                        data-id="<?php echo $row['ID']; ?>">
                                        <i class="fa-solid fa-check"></i>
                                    </button>

                                    <button class="action-btn delete-btn"
                                        data-id="<?php echo $row['ID']; ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php include("./includes/footer.php"); ?>

            </div>

        </div>



        <script>
            let editingRow = null;
            let luaChonDocGia = null;
            let luaChonSach = null;

            document.addEventListener("DOMContentLoaded", function() {
                luaChonDocGia = new TomSelect("#readerId", {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
                luaChonSach = new TomSelect("#bookId", {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            });

            /* ===== MỞ MODAL ===== */

            function openModal(edit = false, row = null) {
                document.getElementById("borrowModal").style.display = "flex";
                document.getElementById("modalTitle").innerText =
                    edit ? "Sửa giao dịch" : "Thêm giao dịch";

                if (edit && row) {

                    editingRow = row;

                    if (luaChonDocGia) {
                        luaChonDocGia.setValue(row.dataset.readerId);
                    } else {
                        document.getElementById("readerId").value = row.dataset.readerId;
                    }

                    if (luaChonSach) {
                        luaChonSach.setValue(row.dataset.bookId);
                    } else {
                        document.getElementById("bookId").value = row.dataset.bookId;
                    }

                    // đổi dd/mm/yyyy -> yyyy-mm-dd cho hạn trả
                    const returnDate =
                        row.cells[4].innerText.split("/").reverse().join("-");

                    document.getElementById("borrowDate").value = row.dataset.borrowDate;
                    document.getElementById("returnDate").value = returnDate;

                    document.getElementById("borrowStatus").value =
                        row.cells[5].innerText.trim();
                }
            }

            /* ===== ĐÓNG MODAL ===== */

            function closeModal() {

                document.getElementById("borrowModal").style.display = "none";

                if (luaChonDocGia) {
                    luaChonDocGia.clear();
                } else {
                    document.getElementById("readerId").value = "";
                }

                if (luaChonSach) {
                    luaChonSach.clear();
                } else {
                    document.getElementById("bookId").value = "";
                }
                document.getElementById("borrowDate").value = "";
                document.getElementById("returnDate").value = "";
                document.getElementById("borrowStatus").value = "Đang mượn";

                editingRow = null;
            }

            /* ===== LƯU GIAO DỊCH ===== */

            function saveBorrow() {

                const readerId =
                    document.getElementById("readerId").value;

                const bookId =
                    document.getElementById("bookId").value;

                const borrowDate =
                    document.getElementById("borrowDate").value;

                const returnDate =
                    document.getElementById("returnDate").value;

                const status =
                    document.getElementById("borrowStatus").value;

                if (!readerId || !bookId || !borrowDate || !returnDate) {

                    alert("Vui lòng nhập đầy đủ thông tin");
                    return;
                }

                /* ===== SỬA ===== */

                if (editingRow) {

                    const id = editingRow.dataset.id;

                    fetch("modules/borrow/edit.php", {

                            method: "POST",

                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },

                            body: `id=${id}` +
                                `&readerId=${readerId}` +
                                `&bookId=${bookId}` +
                                `&borrowDate=${borrowDate}` +
                                `&returnDate=${returnDate}` +
                                `&status=${encodeURIComponent(status)}`
                        })

                        .then(res => res.text())

                        .then(data => {

                            if (data.trim() === "success") {
                                closeModal();
                                location.reload();
                            } else {

                                alert("Sửa thất bại");
                            }
                        });
                }

                /* ===== THÊM ===== */
                else {

                    fetch("modules/borrow/add.php", {

                            method: "POST",

                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },

                            body: `readerId=${readerId}` +
                                `&bookId=${bookId}` +
                                `&borrowDate=${borrowDate}` +
                                `&returnDate=${returnDate}` +
                                `&status=${encodeURIComponent(status)}`
                        })

                        .then(res => res.text())

                        .then(data => {
                            const phanHoi = data.trim();
                            if (phanHoi === "success") {
                                closeModal();
                                location.reload();
                            } else if (phanHoi === "suspended") {
                                alert("Thêm thất bại: Độc giả này đang bị khóa/tạm ngưng, không thể mượn sách.");
                            } else {
                                alert("Thêm thất bại");
                            }
                        });
                }

                // closeModal();
            }

            /* ===== NÚT THÊM ===== */

            document.querySelector(".btn-add")
                .addEventListener("click", function() {

                    openModal();
                });

            /* ===== SEARCH ===== */

            document.getElementById("globalSearch")
                .addEventListener("keyup", function() {

                    const filter = this.value.toLowerCase();

                    const rows =
                        document.querySelectorAll("#borrowTable tbody tr");

                    rows.forEach(row => {

                        row.style.display =
                            row.innerText.toLowerCase().includes(filter) ?
                            "" :
                            "none";
                    });

                });

            /* ===== ACTION BUTTON ===== */

            document.querySelector("#borrowTable tbody")
                .addEventListener("click", function(e) {

                    const row = e.target.closest("tr");

                    if (!row) return;

                    const id = row.dataset.id;

                    /* ===== XOÁ ===== */

                    if (e.target.closest(".delete-btn")) {

                        if (confirm("Xoá giao dịch này?")) {

                            fetch("modules/borrow/delete.php", {

                                    method: "POST",

                                    headers: {
                                        "Content-Type": "application/x-www-form-urlencoded"
                                    },

                                    body: "id=" + id

                                })

                                .then(res => res.text())

                                .then(data => {

                                    console.log(data);

                                    if (data.trim() === "success") {

                                        row.remove();

                                        updateStats();

                                    } else {

                                        alert("Xoá thất bại");

                                    }

                                });

                        }
                    }

                    /* ===== TRẢ SÁCH ===== */

                    if (e.target.closest(".return-btn")) {

                        if (confirm("Xác nhận trả sách?")) {

                            fetch("modules/borrow/return.php", {

                                    method: "POST",

                                    headers: {
                                        "Content-Type": "application/x-www-form-urlencoded"
                                    },

                                    body: "id=" + id

                                })

                                .then(res => res.text())

                                .then(data => {

                                    console.log(data);

                                    if (data.trim() === "success") {

                                        const status = row.querySelector(".status");

                                        status.classList.remove(
                                            "borrowing",
                                            "overdue"
                                        );

                                        status.classList.add("returned");

                                        status.innerText = "Đã trả";

                                        updateStats();

                                    } else {

                                        alert("Trả sách thất bại" + data);

                                    }

                                });

                        }
                    }

                    /* ===== SỬA ===== */

                    if (e.target.closest(".edit-btn")) {

                        openModal(true, row);

                    }

                });


            /* ===== THỐNG KÊ ===== */

            function updateStats() {

                const rows =
                    document.querySelectorAll("#borrowTable tbody tr");

                let total = 0;
                let borrowing = 0;
                let returned = 0;

                rows.forEach(row => {

                    total++;

                    const status =
                        row.querySelector(".status");

                    if (status.classList.contains("borrowing") || status.classList.contains("overdue")) {
                        borrowing++;
                    }

                    if (status.classList.contains("returned")) {
                        returned++;
                    }

                });

                document.getElementById("totalBorrow").innerText =
                    total;

                document.getElementById("borrowingCount").innerText =
                    borrowing;

                document.getElementById("returnedCount").innerText =
                    returned;
            }

            // Không gọi updateStats() khi load vì đã có PHP điền sẵn
        </script>

        <!-- chuyển động của menu -->
        <script src="assets\js\sidebar-toggle.js"></script>
        <script src="assets\js\menu-active.js"></script>


</html>