function openReaderModal() {
    document.getElementById("readerModal").style.display = "flex";
}

function closeReaderModal() {
    document.getElementById("readerModal").style.display = "none";
    document.getElementById("readerName").value = "";
    document.getElementById("readerPhone").value = "";
    document.getElementById("readerEmail").value = "";
    document.getElementById("readerAddress").value = "";
}

function saveReader() {
    const name = document.getElementById("readerName").value.trim();
    const phone = document.getElementById("readerPhone").value.trim();
    const email = document.getElementById("readerEmail").value.trim();
    const address = document.getElementById("readerAddress").value.trim();

    if (!name || !phone) {
        alert("Vui lòng nhập họ tên và số điện thoại");
        return;
    }

    const bodyData = `name=${encodeURIComponent(name)}&phone=${encodeURIComponent(phone)}&email=${encodeURIComponent(email)}&address=${encodeURIComponent(address)}`;

    fetch("modules/readers/add.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: bodyData
    })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Thêm độc giả thành công!");
                location.reload();
            } else {
                alert("Thao tác thất bại: " + data);
            }
        });
}