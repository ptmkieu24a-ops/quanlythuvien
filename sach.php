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
<div id="bookModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:#fff; padding:25px; border-radius:12px; width:350px;">
        <h3 id="modalTitle">Thêm sách</h3>
        <input type="text" id="bookName" placeholder="Tên sách" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="bookCategory" placeholder="Thể loại" style="width:100%; margin:10px 0; padding:8px;">
        <input type="number" id="bookQuantity" placeholder="Số lượng" style="width:100%; margin:10px 0; padding:8px;">
        <div style="text-align:right; margin-top:10px;">
            <button onclick="closeModal()">Huỷ</button>
            <button onclick="saveBook()" style="background:#1a3a8a; color:#fff;">Lưu</button>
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
                Quản Lý Sách
            </div>
            <!-- STATS -->
            <div class="book-stats-grid">
                <div class="stat-card">
                    <div class="label">Tổng đầu sách</div>
                    <div class="value">12,480</div>
                </div>
                <div class="stat-card" style="border-left-color:var(--warning)">
                    <div class="label">Sách đang mượn</div>
                    <div class="value">3,105</div>
                </div>
                <div class="stat-card" style="border-left-color:var(--success)">
                    <div class="label">Nhập kho tháng này</div>
                    <div class="value">+128</div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="book-toolbar">
                <select>
                    <option>Tất cả thể loại</option>
                    <option>Công nghệ</option>
                    <option>Văn học</option>
                </select>

                <button class="btn-add">
                    <i class="fa fa-plus"></i> Thêm sách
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
                        <tr>
                            <td>Lập trình C cơ bản</td>
                            <td>Công nghệ</td>
                            <td>15</td>
                            <td><span class="status available">Còn sách</span></td>
                            <td class="action-cell">
                                <button class="action-btn"><i class="fa fa-edit"></i></button>
                                <button class="action-btn"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>Clean Code</td>
                            <td>Kỹ thuật phần mềm</td>
                            <td>0</td>
                            <td><span class="status out">Đã hết</span></td>
                            <td class="action-cell">
                                <button class="action-btn"><i class="fa fa-edit"></i></button>
                                <button class="action-btn"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </div>


    <script>
        let editingRow = null;

        /* ===== Modal ===== */
        function openModal(edit = false, row = null) {
            document.getElementById("bookModal").style.display = "flex";
            document.getElementById("modalTitle").innerText = edit ? "Sửa sách" : "Thêm sách";

            if (edit && row) {
                editingRow = row;
                document.getElementById("bookName").value = row.cells[0].innerText;
                document.getElementById("bookCategory").value = row.cells[1].innerText;
                document.getElementById("bookQuantity").value = row.cells[2].innerText;
            }
        }

        function closeModal() {
            document.getElementById("bookModal").style.display = "none";
            document.getElementById("bookName").value = "";
            document.getElementById("bookCategory").value = "";
            document.getElementById("bookQuantity").value = "";
            editingRow = null;
        }

        function saveBook() {
            const name = document.getElementById("bookName").value.trim();
            const category = document.getElementById("bookCategory").value.trim();
            const quantity = parseInt(document.getElementById("bookQuantity").value);

            if (!name || !category || isNaN(quantity)) {
                alert("Vui lòng nhập đầy đủ thông tin");
                return;
            }

            const statusClass = quantity > 0 ? "available" : "out";
            const statusText = quantity > 0 ? "Còn sách" : "Đã hết";

            if (editingRow) {
                editingRow.cells[0].innerText = name;
                editingRow.cells[1].innerText = category;
                editingRow.cells[2].innerText = quantity;
                editingRow.cells[3].innerHTML =
                    `<span class="status ${statusClass}">${statusText}</span>`;
            } else {
                const tbody = document.querySelector("#bookTable tbody");
                const newRow = document.createElement("tr");

                newRow.innerHTML = `
            <td>${name}</td>
            <td>${category}</td>
            <td>${quantity}</td>
            <td><span class="status ${statusClass}">${statusText}</span></td>
            <td style="text-align:right">
                <button class="action-btn edit-btn"><i class="fa fa-edit"></i></button>
                <button class="action-btn delete-btn"><i class="fa fa-trash"></i></button>
            </td>
        `;

                tbody.appendChild(newRow);
            }

            updateStats();
            closeModal();
        }

        /* ===== Xoá & Sửa (Event Delegation) ===== */
        document.querySelector("#bookTable tbody").addEventListener("click", function(e) {
            const row = e.target.closest("tr");

            if (e.target.closest(".delete-btn")) {
                if (confirm("Xoá sách này?")) {
                    row.remove();
                    updateStats();
                }
            }

            if (e.target.closest(".edit-btn")) {
                openModal(true, row);
            }
        });

        /* ===== Thêm sách ===== */
        document.querySelector(".btn-add").addEventListener("click", function() {
            openModal();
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
                if (value === "Tất cả thể loại") {
                    row.style.display = "";
                } else {
                    row.style.display = row.cells[1].innerText === value ? "" : "none";
                }
            });
        });

        /* ===== Cập nhật thống kê ===== */
        function updateStats() {
            const rows = document.querySelectorAll("#bookTable tbody tr");

            let total = rows.length;
            let out = 0;

            rows.forEach(row => {
                if (parseInt(row.cells[2].innerText) === 0) out++;
            });

            document.querySelectorAll(".stat-card .value")[0].innerText = total;
            document.querySelectorAll(".stat-card .value")[1].innerText = out;
        }

        updateStats();
    </script>

    <script data-scope="sidebar-toggle" id="isukb5">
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
    </script>

    <script>
        const links = document.querySelectorAll(".menu-item");
        const currentPage = window.location.pathname.split("/").pop();

        links.forEach(link => {
            const href = link.getAttribute("href");
            if (href && href.includes(currentPage)) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        });
    </script>


</body>

</html>