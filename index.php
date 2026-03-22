<!-- CHỨC NĂNG FILE: Frontend - Trang chủ của ứng dụng quản lý thư viện -->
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
    <!-- <header class="topbar" id="i8e0t">
        <div class="topbar-inner" id="ivep6">
            <button type="button" aria-label="Toggle sidebar" data-js="sidebar-toggle" class="collapse-btn" id="icq2w">
                <img alt="Toggle" width="20" height="20"
                    src="https://api.iconify.design/lucide-panel-left.svg?color=%23334155" class="menu-icon"
                    id="i27kx" />
                <span class="collapse-text" id="i9t6k">Menu</span>
            </button>
            <div class="brand gjs-t-h2" id="i11ts">Quản lý Thư viện</div>
            <div class="search-wrap" id="iohd4">
                <label for="globalSearch" class="sr-only" id="ipcsh">Tìm kiếm</label>
                <input type="search" id="globalSearch" placeholder="Tìm sách, độc giả, giao dịch..."
                    aria-label="Tìm kiếm" class="search-input" />
            </div>
            <div class="topbar-actions" id="iygkr">
                <a href="#" aria-label="Thông báo" class="icon-btn" id="igy74">
                    <img alt="Bell icon" width="22" height="22"
                        src="https://api.iconify.design/lucide-bell.svg?color=%23334155" id="iwb9a" />
                </a>
                <div class="admin-box" id="izgza">
                    <img alt="Admin avatar"
                        src="https://app.grapesjs.com/api/assets/random-image?query=%22person%20avatar%22&amp;w=64&amp;h=64"
                        class="avatar" id="i6pdk" />
                    <span class="admin-name" id="ix55j">Admin Nguyễn</span>
                </div>
            </div>
        </div>
    </header> -->
    <?php include("./includes/header.php"); ?>
    <div class="content-shell" id="ifotz">
        <!-- <aside data-js="sidebar" class="sidebar" id="ilnhm">
            <div class="sidebar-inner" id="i6ahe">
                <nav role="navigation" aria-label="Main" class="menu" id="ic3rg">
                    <a href="index.php" id="i6sve" class="menu-item active">
                        <img alt="Dashboard"
                            src="https://api.iconify.design/lucide-layout-dashboard.svg?color=%23334155"
                            class="menu-icon" id="i3fxej" />
                        <span class="menu-text" id="ip7vkf">Bảng điều khiển</span>
                    </a>
                    <a href="sach.html" class="menu-item" id="i2ssnm">
                        <img alt="Books" src="https://api.iconify.design/lucide-book.svg?color=%23334155"
                            class="menu-icon" id="im5k0m" />
                        <span class="menu-text" id="in2adl">Sách</span>
                    </a>
                    <a href="docgia.html" class="menu-item" id="ihwd5f">
                        <img alt="Readers" src="https://api.iconify.design/lucide-users.svg?color=%23334155"
                            class="menu-icon" id="ivqn5p" />
                        <span class="menu-text" id="i9cdeq">Độc giả</span>
                    </a>
                    <a href="#" class="menu-item" id="ip7o4i">
                        <img alt="Borrow" src="https://api.iconify.design/lucide-handshake.svg?color=%23334155"
                            class="menu-icon" id="isn5uy" />
                        <span class="menu-text" id="iqxgp5">Mượn/Trả</span>
                    </a>
                    <a href="#" class="menu-item" id="iefv3s">
                        <img alt="Reports" src="https://api.iconify.design/lucide-file-chart-column.svg?color=%23334155"
                            class="menu-icon" id="id7ckf" />
                        <span class="menu-text" id="iwy1do">Báo cáo</span>
                    </a>
                    <a href="./index.html" class="menu-item" id="ihpcqx">
                        <img alt="Login" src="https://api.iconify.design/lucide-log-out.svg?color=%23334155"
                            class="menu-icon" id="ih06v4" />
                        <span class="menu-text" id="iws6yn">Đăng xuất</span>
                    </a>
                </nav>
            </div>
        </aside> -->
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
                    <div class="card-value" id="ipitem">12,480</div>
                </div>
                <div class="card gjs-t-border" id="in3yx5">
                    <div class="card-top" id="is9hjh">
                        <div class="card-icon" id="isecww">
                            <img alt="Readers icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-user-square.svg?color=%23334155" id="i9u3aa" />
                        </div>
                        <div class="card-title" id="iwnqx9">Độc giả hoạt động</div>
                    </div>
                    <div class="card-value" id="i5euch">3,205</div>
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
                    <div class="card-value" id="i1uk4r">148</div>
                </div>
                <div class="card gjs-t-border" id="il95by">
                    <div class="card-top" id="iqg2eg">
                        <div class="card-icon" id="iufgv7">
                            <img alt="Overdue icon" width="22" height="22"
                                src="https://api.iconify.design/lucide-alarm-clock.svg?color=%23334155" id="iwf4s2" />
                        </div>
                        <div class="card-title" id="i2am8t">Quá hạn</div>
                    </div>
                    <div class="card-value" id="irxqg4">27</div>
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
                        <tbody id="i0pa3i">
                            <tr id="iarzq8">
                                <td id="iy5hp4" class="cell">13:25</td>
                                <td id="i482za" class="cell">Mượn sách</td>
                                <td id="iv67pp" class="cell">Trần Minh</td>
                                <td id="ia5xtg" class="cell">1984 - George Orwell</td>
                                <td id="i2vdzg" class="cell">
                                    <span id="i6i1zf" class="badge text-bg-primary cell">Thành công</span>
                                </td>
                            </tr>
                            <tr id="i6r031">
                                <td id="iilp3o" class="cell">12:40</td>
                                <td id="imqrwj" class="cell">Trả sách</td>
                                <td id="i3a0kb" class="cell">Ngô Phương</td>
                                <td id="iczj7l" class="cell">Lập trình C cơ bản</td>
                                <td id="iolm9k" class="cell">
                                    <span id="ihe9rj" class="badge text-bg-primary cell">Đã trả</span>
                                </td>
                            </tr>
                            <tr id="iu7uvi">
                                <td id="ijm9wg" class="cell">11:05</td>
                                <td id="i62hpf" class="cell">Quá hạn</td>
                                <td id="i203ws" class="cell">Đỗ Văn A</td>
                                <td id="iko0rj" class="cell">Clean Code</td>
                                <td id="i5qkq7" class="cell">
                                    <span id="iu6549" class="badge text-bg-primary cell">Cảnh báo</span>
                                </td>
                            </tr>
                            <tr id="iyzx1d">
                                <td id="ib69cr" class="cell">09:50</td>
                                <td id="idoekx" class="cell">Thêm sách</td>
                                <td id="i1v3ac" class="cell">Admin Nguyễn</td>
                                <td id="igzf8n" class="cell">Thiết kế UI/UX hiện đại</td>
                                <td id="i1orik" class="cell">
                                    <span id="irsie6" class="badge text-bg-primary cell">Cập nhật</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <!-- <footer id="icch5i" class="footer">
                <div id="iqpv7z" class="footer-inner">
                    © 2026 Quản lý Thư viện. Dữ liệu của bạn được bảo vệ.
                </div>
            </footer> -->
            <?php include("./includes/footer.php"); ?>
        </main>
    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" id="irscdl"></script>
</body>

</html>