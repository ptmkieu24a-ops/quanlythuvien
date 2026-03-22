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
        padding: 30px;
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
        padding: 12px;
        text-align: left;
        font-size: 13px;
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

        <body>

            <div class="content">

                <div class="page-title">
                    Báo Cáo Thống Kê
                </div>


                <!-- thống kê -->

                <div class="report-stats">

                    <div class="stat-box">
                        <i class="fa fa-book"></i>
                        <div>
                            <div class="stat-value">120</div>
                            <div class="stat-label">Tổng số sách</div>
                        </div>
                    </div>

                    <div class="stat-box">
                        <i class="fa fa-users"></i>
                        <div>
                            <div class="stat-value">45</div>
                            <div class="stat-label">Tổng độc giả</div>
                        </div>
                    </div>

                    <div class="stat-box">
                        <i class="fa fa-clock"></i>
                        <div>
                            <div class="stat-value">18</div>
                            <div class="stat-label">Đang mượn</div>
                        </div>
                    </div>

                    <div class="stat-box">
                        <i class="fa fa-exclamation-triangle"></i>
                        <div>
                            <div class="stat-value">3</div>
                            <div class="stat-label">Trễ hạn</div>
                        </div>
                    </div>

                </div>


                <!-- bảng sách mượn nhiều -->

                <div class="table-card">

                    <div class="table-title">
                        Sách được mượn nhiều
                    </div>

                    <table>

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên sách</th>
                                <th>Thể loại</th>
                                <th>Số lượt mượn</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>Dế Mèn Phiêu Lưu Ký</td>
                                <td>Thiếu nhi</td>
                                <td>15</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Harry Potter</td>
                                <td>Tiểu thuyết</td>
                                <td>12</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Đắc Nhân Tâm</td>
                                <td>Kỹ năng</td>
                                <td>10</td>
                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- bảng độc giả mượn nhiều -->

                <div class="table-card">

                    <div class="table-title">
                        Độc giả mượn nhiều
                    </div>

                    <table>

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên độc giả</th>
                                <th>Số sách đã mượn</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>Nguyễn Văn A</td>
                                <td>8</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Trần Thị B</td>
                                <td>6</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Lê Văn C</td>
                                <td>5</td>
                            </tr>

                        </tbody>

                    </table>

                </div>


            </div>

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