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
    /* ===== CONTENT ===== */

    .content {
        flex: 1;
        padding: 30px;
    }

    /* ===== PAGE TITLE ===== */

    .page-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    /* ===== STATS ===== */

    .borrow-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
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

    /* ===== TOOLBAR ===== */

    .borrow-toolbar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    /* .search-input{
padding:10px;
border-radius:8px;
border:1px solid #ddd;
} */

    .btn-add {
        background: #1e3a8a;
        color: #fff;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    /* ===== TABLE ===== */

    .table-card {
        background: #fff;
        border-radius: 14px;
        padding: 10px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        overflow-x: auto;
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
</style>

<body id="ipo76" class="gjs-t-body layout-root">
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <?php include("./includes/sidebar.php"); ?>

        <body>

            <div class="content">

                <div class="page-title">
                    Quản lý Mượn / Trả
                </div>

                <!-- ===== STATS ===== -->

                <div class="borrow-stats">

                    <div class="stat-box">
                        <i class="fa fa-book"></i>
                        <div>
                            <div class="stat-value" id="totalBorrow">0</div>
                            <div class="stat-label">Tổng giao dịch</div>
                        </div>
                    </div>

                    <div class="stat-box">
                        <i class="fa fa-clock"></i>
                        <div>
                            <div class="stat-value" id="borrowingCount">0</div>
                            <div class="stat-label">Đang mượn</div>
                        </div>
                    </div>

                    <div class="stat-box">
                        <i class="fa fa-check-circle"></i>
                        <div>
                            <div class="stat-value" id="returnedCount">0</div>
                            <div class="stat-label">Đã trả</div>
                        </div>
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
                                <th>Độc giả</th>
                                <th>Sách</th>
                                <th>Ngày mượn</th>
                                <th>Hạn trả</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>GD001</td>
                                <td>Nguyễn Văn A</td>
                                <td>Dế Mèn Phiêu Lưu Ký</td>
                                <td>10/03/2026</td>
                                <td>20/03/2026</td>
                                <td><span class="status borrowing">Đang mượn</span></td>
                                <td class="action-cell">
                                    <button class="action-btn return-btn">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    <button class="action-btn delete-btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <tr>
                                <td>GD002</td>
                                <td>Trần Thị B</td>
                                <td>Harry Potter</td>
                                <td>01/03/2026</td>
                                <td>10/03/2026</td>
                                <td><span class="status returned">Đã trả</span></td>
                                <td class="action-cell">
                                    <button class="action-btn return-btn">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    <button class="action-btn delete-btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>

            </div>


            <script>
                /* ===== SEARCH ===== */

                document.getElementById("globalSearch").addEventListener("keyup", function() {

                    const filter = this.value.toLowerCase();
                    const rows = document.querySelectorAll("#borrowTable tbody tr");

                    rows.forEach(row => {
                        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
                    });

                });


                /* ===== ACTION BUTTON ===== */

                document.querySelector("#borrowTable tbody").addEventListener("click", function(e) {

                    const row = e.target.closest("tr");

                    if (e.target.closest(".delete-btn")) {

                        if (confirm("Xoá giao dịch này?")) {
                            row.remove();
                            updateStats();
                        }

                    }

                    if (e.target.closest(".return-btn")) {

                        const status = row.querySelector(".status");

                        status.classList.remove("borrowing", "overdue");
                        status.classList.add("returned");

                        status.innerText = "Đã trả";

                        updateStats();

                    }

                });


                /* ===== STATS ===== */

                function updateStats() {

                    const rows = document.querySelectorAll("#borrowTable tbody tr");

                    let total = 0;
                    let borrowing = 0;
                    let returned = 0;

                    rows.forEach(row => {

                        total++;

                        const status = row.querySelector(".status");

                        if (status.classList.contains("borrowing")) borrowing++;

                        if (status.classList.contains("returned")) returned++;

                    });

                    document.getElementById("totalBorrow").innerText = total;
                    document.getElementById("borrowingCount").innerText = borrowing;
                    document.getElementById("returnedCount").innerText = returned;

                }

                updateStats();
            </script>

            <!-- chuyển động của menu -->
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