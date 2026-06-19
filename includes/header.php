<header class="topbar" id="i8e0t">
    <div class="topbar-inner" id="ivep6">
        <button type="button" aria-label="Toggle sidebar" data-js="sidebar-toggle" class="collapse-btn" id="icq2w">
            <img alt="Toggle" width="20" height="20"
                src="https://api.iconify.design/lucide-panel-left.svg?color=%23334155" class="menu-icon" id="i27kx" />
            <span class="collapse-text" id="i9t6k">Menu</span>
        </button>
        <div class="brand gjs-t-h2" id="i11ts">Quản lý Thư viện</div>
        <div class="search-wrap" id="iohd4">
            <label for="globalSearch" class="sr-only" id="ipcsh">Tìm kiếm</label>
            <input type="search" id="globalSearch" placeholder="Tìm sách, độc giả, giao dịch..." aria-label="Tìm kiếm"
                class="search-input" />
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
                <span class="admin-name" id="ix55j">
                    <?php echo htmlspecialchars($_SESSION['ten_quan_tri'] ?? 'Quản trị viên'); ?>
                </span>
            </div>
        </div>
    </div>
</header>