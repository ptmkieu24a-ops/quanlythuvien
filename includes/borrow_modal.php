<!-- ===== MODAL THÊM GIAO DỊCH MƯỢN / TRẢ ===== -->
<div id="borrowModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:#fff; padding:25px; border-radius:12px; width:400px;">
        <h3 id="borrowModalTitle">Thêm giao dịch</h3>

        <select id="borrowReader" style="width:100%; margin:10px 0; padding:8px; color:#64748b;">
            <option value="">-- Chọn độc giả --</option>
            <?php
            global $conn;
            $dg = $conn->query("SELECT * FROM doc_gia WHERE TrangThai='Hoạt động'");
            while ($row_dg = $dg->fetch_assoc()) {
                echo "<option value='{$row_dg['ID']}'>{$row_dg['HoTen']} - {$row_dg['DienThoai']}</option>";
            }
            ?>
        </select>

        <select id="borrowBook" style="width:100%; margin:10px 0; padding:8px; color:#64748b;">
            <option value="">-- Chọn sách --</option>
            <?php
            $s = $conn->query("SELECT * FROM sach WHERE ConLai > 0");
            while ($row_s = $s->fetch_assoc()) {
                echo "<option value='{$row_s['ID']}'>{$row_s['TenSach']} (Còn: {$row_s['ConLai']})</option>";
            }
            ?>
        </select>

        <label style="font-size: 13px; color: #64748b;">Ngày mượn</label>
        <input type="datetime-local" id="borrowDate" style="width:100%; margin-bottom:10px; padding:8px;">

        <label style="font-size: 13px; color: #64748b;">Hạn trả</label>
        <input type="date" id="returnDate" style="width:100%; margin-bottom:10px; padding:8px;">

        <div style="text-align:right; margin-top:10px;">
            <button onclick="closeBorrowModal()">Huỷ</button>
            <button onclick="saveBorrow()" style="background:#1a3a8a; color:#fff; border:none; padding:10px 15px; margin-left:10px; border-radius:8px; cursor:pointer;">Lưu</button>
        </div>
    </div>
</div>