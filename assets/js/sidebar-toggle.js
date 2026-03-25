/**
 * SIDEBAR TOGGLE FUNCTIONALITY
 * ----------------------------
 * Mục đích: Xử lý thu gọn/mở rộng thanh sidebar khi nhấn nút toggle.
 * 
 * Các phần tử phụ thuộc (cần tồn tại trong DOM):
 *   - [data-js="sidebar"]        : thanh sidebar (được thêm class 'collapsed')
 *   - [data-js="sidebar-toggle"] : nút bấm (chứa icon)
 *   - [data-gjs-name="Content Shell"] : vùng bọc toàn bộ (được thêm class 'sidebar-collapsed')
 * 
 * Cách hoạt động:
 *   1. Khi DOM sẵn sàng, khởi tạo trạng thái collapsed = false.
 *   2. Gán sự kiện click cho nút toggle:
 *      - Đảo trạng thái collapsed.
 *      - Thêm/bỏ class 'collapsed' cho sidebar.
 *      - Thêm/bỏ class 'sidebar-collapsed' cho content shell.
 *      - Thay đổi icon và alt text tương ứng.
 * 
 * Lưu ý: Sử dụng IIFE và kiểm tra readyState để tránh lỗi khi DOM chưa load.
 * 
 * Tệp này nên được include vào cuối body của tất cả các trang có sử dụng sidebar.
 */
(function () {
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
        toggleBtn.addEventListener('click', function () {
            collapsed = !collapsed;
            sidebar.classList.toggle('collapsed', collapsed);
            updateLayoutState(collapsed);
        });
        updateLayoutState(collapsed);
    }
    // Đảm bảo DOM đã tải xong trước khi chạy
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();