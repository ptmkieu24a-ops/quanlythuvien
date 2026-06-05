let editingRow = null;

/* ===== Modal thêm và sửa sách ===== */
function openModal(edit = false, row = null) {
    document.getElementById("bookModal").style.display = "flex";
    document.getElementById("modalTitle").innerText = edit ? "Sửa sách" : "Thêm sách";

    if (edit && row) {
        editingRow = row;
        document.getElementById("bookName").value = row.cells[0].innerText;
        document.getElementById("bookAuthor").value = row.dataset.tacgia || '';
        // Đối với select thể loại: so khớp theo tên thể loại
        const selectedCategory = row.cells[1].innerText.trim();
        const select = document.getElementById("bookCategory");
        for (let opt of select.options) {
            if (opt.text.trim() === selectedCategory) {
                opt.selected = true;
                break;
            }
        }
        document.getElementById("bookPublisher").value = row.dataset.nhaxuatban || '';

        // Xử lý năm xuất bản
        const yearVal = row.dataset.namxb || '';
        document.getElementById("bookYear").value = (yearVal === '0000' || yearVal === '0') ? '' : yearVal;
        document.getElementById("bookQuantity").value = row.cells[2].innerText;
    }
}

function closeModal() {
    document.getElementById("bookModal").style.display = "none";

    document.getElementById("bookName").value = "";
    document.getElementById("bookAuthor").value = "";
    document.getElementById("bookCategory").value = "";
    document.getElementById("bookPublisher").value = "";
    document.getElementById("bookYear").value = "";
    document.getElementById("bookQuantity").value = "";

    editingRow = null;
}

function saveBook(confirmAdd = 0) {
    const name = document.getElementById("bookName").value.trim();
    const author = document.getElementById("bookAuthor").value.trim();
    const categoryId = document.getElementById("bookCategory").value;
    const publisher = document.getElementById("bookPublisher").value.trim();
    const year = document.getElementById("bookYear").value.trim();
    const quantity = parseInt(document.getElementById("bookQuantity").value);

    if (!name || !categoryId || isNaN(quantity) || quantity < 1) {
        alert("Vui lòng nhập đầy đủ các trường bắt buộc (tên, thể loại, số lượng >= 1)");
        return;
    }

    const isEdit = editingRow !== null;
    const url = isEdit ? "modules/books/edit.php" : "modules/books/add.php";
    let bodyData = `name=${encodeURIComponent(name)}&author=${encodeURIComponent(author)}&category=${categoryId}&publisher=${encodeURIComponent(publisher)}&year=${encodeURIComponent(year)}&quantity=${quantity}`;

    if (isEdit) {
        bodyData = `id=${editingRow.dataset.id}&` + bodyData;
    } else {
        // Nếu là thao tác thêm mới, gửi kèm cờ confirm_add (mặc định là 0, nếu đồng ý cộng dồn sẽ là 1)
        bodyData += `&confirm_add=${confirmAdd}`;
    }

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: bodyData
    })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "exists") {
                // Server báo sách bị trùng, hiển thị hộp thoại hỏi người dùng
                if (confirm("Sách đã tồn tại. Bạn có muốn cộng thêm số lượng không?")) {
                    // Nếu chọn "Có", gọi lại hàm saveBook với tham số confirmAdd = 1 để gửi xác nhận lên server
                    saveBook(1); // Gọi lại hàm với cờ xác nhận
                }
            } else if (data.trim() === "success") {
                // Sử dụng toán tử ba ngôi để kiểm tra biến isEdit, nếu true thì báo "Cập nhật...", ngược lại báo "Thêm..."
                alert(isEdit ? "Cập nhật sách thành công!" : "Thêm sách thành công!");
                location.reload();
            } else {
                alert("Thao tác thất bại: " + data);
            }
        });
}