/**
 * MENU ACTIVE HIGHLIGHT
 * ---------------------
 * Mục đích: Tự động thêm class "active" vào menu item tương ứng với URL hiện tại.
 * Các phần tử phụ thuộc: .menu-item (có thuộc tính href).
 * 
 * File này nên được include vào cuối body ở các trang có sidebar/menu.
 */
(function () {
    function highlightActiveMenu() {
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
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', highlightActiveMenu);
    } else {
        highlightActiveMenu();
    }
})();