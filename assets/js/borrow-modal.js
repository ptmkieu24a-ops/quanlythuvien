function openBorrowModal() {
    // === MODAL MƯỢN TRẢ ===
    document.getElementById("borrowModal").style.display = "flex";

    // Đặt ngày mượn mặc định là thời gian hiện tại
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');

    document.getElementById("borrowDate").value = `${year}-${month}-${day}T${hours}:${minutes}`;

    // Đặt hạn trả mặc định là 14 ngày sau
    now.setDate(now.getDate() + 14);
    const returnYear = now.getFullYear();
    const returnMonth = String(now.getMonth() + 1).padStart(2, '0');
    const returnDay = String(now.getDate()).padStart(2, '0');

    document.getElementById("returnDate").value = `${returnYear}-${returnMonth}-${returnDay}`;
}

function closeBorrowModal() {
    document.getElementById("borrowModal").style.display = "none";
    document.getElementById("borrowReader").value = "";
    document.getElementById("borrowBook").value = "";
    document.getElementById("borrowDate").value = "";
    document.getElementById("returnDate").value = "";
}

function saveBorrow() {
    const readerId = document.getElementById("borrowReader").value;
    const bookId = document.getElementById("borrowBook").value;
    // Thay thế chữ T trong datetime-local thành khoảng trắng để đúng định dạng MySQL (YYYY-MM-DD HH:MM)
    const borrowDate = document.getElementById("borrowDate").value.replace('T', ' ');
    const returnDate = document.getElementById("returnDate").value;
    const status = 'Đang mượn';

    if (!readerId || !bookId || !borrowDate || !returnDate) {
        alert("Vui lòng điền đầy đủ thông tin");
        return;
    }

    const bodyData = `readerId=${readerId}&bookId=${bookId}&borrowDate=${encodeURIComponent(borrowDate)}&returnDate=${encodeURIComponent(returnDate)}&status=${encodeURIComponent(status)}`;

    fetch("modules/borrow/add.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: bodyData
    })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Thêm giao dịch mượn/trả thành công!");
                location.reload();
            } else if (data.trim() === "suspended") {
                alert("Độc giả này đang bị tạm ngưng, không thể mượn sách!");
            } else {
                alert("Thao tác thất bại: " + data);
            }
        });
}