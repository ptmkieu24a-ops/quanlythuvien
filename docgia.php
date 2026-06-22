<?php
// Kiểm tra đăng nhập trước tiên
include("includes/auth_check.php");
include("config/db_config.php");

// lấy danh sách độc giả
$sql = "SELECT * FROM doc_gia";
$result = $conn->query($sql);

// tổng độc giả
$tongDocGia = 0;
$soHoatDong = 0;
$soTamNgung = 0;

// đếm tổng
$sqlTongDocGia = "SELECT COUNT(*) as total FROM doc_gia";
$dongTongDocGia = $conn->query($sqlTongDocGia)->fetch_assoc();
$tongDocGia = $dongTongDocGia['total'];

// hoạt động (không bị tạm ngưng)
$sqlHoatDong = "SELECT COUNT(*) as total FROM doc_gia WHERE TrangThai='Hoạt động'";
$dongHoatDong = $conn->query($sqlHoatDong)->fetch_assoc();
$soHoatDong = $dongHoatDong['total'];

// bị khóa (tạm ngưng)
$sqlTamNgung = "SELECT COUNT(*) as total FROM doc_gia WHERE TrangThai='Tạm ngưng'";
$dongTamNgung = $conn->query($sqlTamNgung)->fetch_assoc();
$soTamNgung = $dongTamNgung['total'];
?>

<!DOCTYPE html>
<html lang="vi">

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

    #readerTable th:last-child,
    #readerTable td:last-child {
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
<div id="readerModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:#fff; padding:25px; border-radius:12px; width:350px;">
        <h3 id="modalTitle">Thêm độc giả</h3>
        <input type="hidden" id="readerId">
        <input type="text" id="readerName" placeholder="Họ tên" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="readerPhone" placeholder="Số điện thoại" style="width:100%; margin:10px 0; padding:8px;">
        <input type="email" id="readerEmail" placeholder="Email" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="readerAddress" placeholder="Địa chỉ" style="width:100%; margin:10px 0; padding:8px;">
        <select id="readerStatus" style="width:100%; margin:10px 0; padding:8px;">
            <option value="Hoạt động">Hoạt động</option>
            <option value="Tạm ngưng">Tạm ngưng</option>
        </select>

        <div style="text-align:right; margin-top:10px;">
            <button onclick="closeModal()">Huỷ</button>
            <button onclick="saveReader()"
                style="background:#1a3a8a; color:#fff; border:none; padding:10px 15px; border-radius:8px;">
                Lưu
            </button>
        </div>

    </div>
</div>

<body id="ipo76" class="gjs-t-body layout-root">
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <?php include("./includes/sidebar.php"); ?>

        <!-- ===== CONTENT ===== -->
        <div class="content">
            <div class="page-title">
                Quản Lý Độc Giả
            </div>
            <!-- STATS -->
            <div class="book-stats-grid">
                <div class="stat-card">
                    <div class="label">Tổng độc giả</div>
                    <div class="value" id="totalReaders"><?php echo $tongDocGia; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--warning)">
                    <div class="label">Hoạt động</div>
                    <div class="value" id="activeReaders"><?php echo $soHoatDong; ?></div>
                </div>
                <div class="stat-card" style="border-left-color:var(--success)">
                    <div class="label">Bị khóa</div>
                    <div class="value" id="blockedReaders"><?php echo $soTamNgung; ?></div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="book-toolbar">
                <button class="btn-add">
                    <i class="fa fa-plus"></i> Thêm độc giả
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <table id="readerTable" class="data-table">
                    <thead>
                        <tr>
                            <th>Mã độc giả</th>
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Địa chỉ</th>
                            <th>Trạng thái</th>
                            <th style="text-align:right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr data-id="<?php echo $row['ID']; ?>">
                                <td>DG<?php echo str_pad($row['ID'], 3, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo $row['HoTen']; ?></td>
                                <td><?php echo $row['DienThoai']; ?></td>
                                <td><?php echo $row['Email']; ?></td>
                                <td><?php echo $row['DiaChi']; ?></td>
                                <td>
                                    <?php
                                    if ($row['TrangThai'] == 'Hoạt động') {
                                        echo '<span class="status available">Hoạt động</span>';
                                    } else {
                                        echo '<span class="status out">Tạm ngưng</span>';
                                    }
                                    ?>
                                </td>
                                <td class="action-cell">
                                    <button class="action-btn edit-btn">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button class="action-btn delete-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>
            <?php include("./includes/footer.php"); ?>
        </div>
    </div>

    <!-- thêm độc giả -->
    <script>
        let editingRow = null;

        /* ===== Modal ===== */
        function openModal(edit = false, row = null) {
            document.getElementById("readerModal").style.display = "flex";
            document.getElementById("modalTitle").innerText = edit ? "Sửa độc giả" : "Thêm độc giả";

            if (edit && row) {
                editingRow = row;
                document.getElementById("readerId").value = row.cells[0].innerText;
                document.getElementById("readerName").value = row.cells[1].innerText;
                document.getElementById("readerPhone").value = row.cells[2].innerText;
                document.getElementById("readerEmail").value = row.cells[3].innerText;
                document.getElementById("readerAddress").value = row.cells[4].innerText;

                const statusText = row.cells[5].querySelector(".status").innerText.trim();
                document.getElementById("readerStatus").value = statusText;
            }
        }

        function closeModal() {
            document.getElementById("readerModal").style.display = "none";

            document.getElementById("readerId").value = "";
            document.getElementById("readerName").value = "";
            document.getElementById("readerPhone").value = "";
            document.getElementById("readerEmail").value = "";
            document.getElementById("readerAddress").value = "";
            document.getElementById("readerStatus").value = "Ho\u1ea1t \u0111\u1ed9ng";

            editingRow = null;
        }

        /* ===== Lưu độc giả sau khi chỉnh sửa ===== */
        function saveReader() {

            console.log(editingRow);
            console.log(editingRow?.dataset?.id);

            const formData = new FormData();


            formData.append("id", editingRow ? editingRow.dataset.id : 0);

            formData.append("name", document.getElementById("readerName").value.trim());
            formData.append("phone", document.getElementById("readerPhone").value.trim());
            formData.append("email", document.getElementById("readerEmail").value.trim());
            formData.append("address", document.getElementById("readerAddress").value.trim());
            formData.append("status", document.getElementById("readerStatus").value);

            const url = editingRow ?
                "modules/readers/edit.php" :
                "modules/readers/add.php";

            fetch(url, {
                    method: "POST",
                    body: formData
                })
                .then(res => res.text())
                .then(data => {
                    console.log("SERVER RESPONSE:", data);

                    if (data.trim() === "success") {
                        closeModal();
                        location.reload();
                    } else if (data.trim() === "exists") {
                        alert("\u0110\u1ed9c gi\u1ea3 n\u00e0y \u0111\u00e3 t\u1ed3n t\u1ea1i!");
                    } else if (data.trim() === "invalid_phone") {
                        alert("S\u1ed1 \u0111i\u1ec7n tho\u1ea1i kh\u00f4ng h\u1ee3p l\u1ec7 (ph\u1ea3i l\u00e0 10 ch\u1eef s\u1ed1)!");
                    } else if (data.trim() === "invalid") {
                        alert("Vui l\u00f2ng nh\u1eadp \u0111\u1ee7 h\u1ecd t\u00ean v\u00e0 s\u1ed1 \u0111i\u1ec7n tho\u1ea1i!");
                    } else {
                        alert("Thao t\u00e1c th\u1ea5t b\u1ea1i: " + data);
                    }
                })
                .catch(err => {
                    console.error("L\u1ed7i k\u1ebft n\u1ed1i:", err);
                    alert("L\u1ed7i k\u1ebft n\u1ed1i m\u1ea1ng. Vui l\u00f2ng th\u1eed l\u1ea1i!");
                });
        }


        /* ===== Xoá & Sửa (Event Delegation) ===== */
        document.querySelector("#readerTable tbody")
            .addEventListener("click", function(e) {
                const row = e.target.closest("tr");
                const id = row.dataset.id;

                // XOÁ
                if (e.target.closest(".delete-btn")) {
                    if (confirm("Bạn có chắc muốn khóa độc giả này không?")) {

                        fetch("modules/readers/delete.php", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/x-www-form-urlencoded"
                                },
                                body: "id=" + id
                            })
                            .then(res => res.text())
                            .then(data => {
                                const response = data.trim();
                                if (response === "success") {
                                    // Thay vì xóa dòng, cập nhật trạng thái trên giao diện
                                    const statusCell = row.cells[5];
                                    if (statusCell) {
                                        statusCell.innerHTML = '<span class="status out">Tạm ngưng</span>';
                                    }
                                    updateStats();
                                } else if (response === "not_found") {
                                    alert("Không tìm thấy độc giả hoặc độc giả đã ở trạng thái 'Tạm ngưng'.");
                                } else {
                                    alert("Thao tác thất bại. Vui lòng xem console để biết chi tiết.");
                                    console.error("Lỗi từ server:", response);
                                }
                            });
                    }
                }

                // SỬA
                if (e.target.closest(".edit-btn")) {
                    openModal(true, row);
                }

            });


        /* ===== Thêm độc giả ===== */
        document.querySelector(".btn-add").addEventListener("click", function() {
            openModal();
        });

        /* ===== Tìm kiếm độc giả ===== */
        document.getElementById("globalSearch").addEventListener("keyup", function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll("#readerTable tbody tr");

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
            });
        });

        /* ===== Cập nhật thống kê ===== */
        function updateStats() {
            const rows = document.querySelectorAll("#readerTable tbody tr");
            let total = 0;
            let active = 0;
            let blocked = 0;

            rows.forEach(row => {
                total++;
                const status = row.querySelector(".status");
                if (!status) return;

                // Hoạt động
                if (status.classList.contains("available")) {
                    active++;
                }

                // Tạm ngưng
                if (status.classList.contains("out")) {
                    blocked++;
                }

            });

            document.getElementById("totalReaders").innerText = total;

            // card thứ 2
            document.getElementById("activeReaders").innerText = active;

            // card thứ 3
            document.getElementById("blockedReaders").innerText = blocked;
        }
    </script>

    <script src="assets\js\sidebar-toggle.js"></script>
    <script src="assets\js\menu-active.js"></script>
</body>

</html>