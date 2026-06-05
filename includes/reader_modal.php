<!-- ===== MODAL THÊM ĐỘC GIẢ ===== -->
<div id="readerModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:#fff; padding:25px; border-radius:12px; width:350px;">
        <h3 id="readerModalTitle">Thêm độc giả</h3>
        <input type="text" id="readerName" placeholder="Họ tên" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="readerPhone" placeholder="Số điện thoại" maxlength="10" style="width:100%; margin:10px 0; padding:8px;">
        <input type="email" id="readerEmail" placeholder="Email" style="width:100%; margin:10px 0; padding:8px;">
        <input type="text" id="readerAddress" placeholder="Địa chỉ" style="width:100%; margin:10px 0; padding:8px;">
        <div style="text-align:right; margin-top:10px;">
            <button onclick="closeReaderModal()">Huỷ</button>
            <button onclick="saveReader()" style="background:#1a3a8a; color:#fff; border:none; padding:10px 15px; margin-left:10px; border-radius:8px; cursor:pointer;">Lưu</button>
        </div>
    </div>
</div>