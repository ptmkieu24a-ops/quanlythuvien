<!-- ===== MODAL THÊM / SỬA SÁCH ===== -->
<div id="bookModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:#fff; padding:25px; border-radius:12px; width:350px;">
        <h3 id="modalTitle">Thêm sách</h3>
        <input type="text" id="bookName" placeholder="Tên sách" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="bookAuthor" placeholder="Tác giả" style="width:100%; margin:10px 0; padding:8px;">
        <select id="bookCategory" style="width:100%; margin:10px 0; padding:8px; color:#64748b;">
            <option value="">-- Chọn thể loại --</option>
            <?php
            global $conn; // Lấy biến $conn từ db_config.php đã được include ở file gọi nó
            $tl = $conn->query("SELECT * FROM the_loai");
            while ($row_tl = $tl->fetch_assoc()) {
                echo "<option value='{$row_tl['ID']}'>{$row_tl['TenTheLoai']}</option>";
            }
            ?>
        </select>
        <input type="text" id="bookPublisher" placeholder="Nhà xuất bản" style="width:100%; margin:10px 0; padding:8px;">
        <input type="number" id="bookYear" placeholder="Năm xuất bản" min="1900" max="2100" step="1" style="width:100%; margin:10px 0; padding:8px;">
        <input type="number" id="bookQuantity" placeholder="Số lượng" style="width:100%; margin:10px 0; padding:8px;">
        <div style="text-align:right; margin-top:10px;">
            <button onclick="closeModal()">Huỷ</button>
            <button onclick="saveBook()" style="background:#1a3a8a; color:#fff; border:none; padding:10px 15px; margin-left:10px; border-radius:8px; cursor:pointer;">Lưu</button>
        </div>
    </div>
</div>