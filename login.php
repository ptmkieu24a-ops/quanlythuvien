<?php
// CHỨC NĂNG FILE: Frontend - Trang đăng nhập

// Khởi động phiên làm việc
session_start();

// Nếu đã đăng nhập rồi → chuyển thẳng vào trang chủ
if (isset($_SESSION['da_dang_nhap']) && $_SESSION['da_dang_nhap'] === true) {
    header('Location: index.php');
    exit;
}

// Lấy thông báo lỗi từ session
$thongBaoLoi = '';
if (isset($_SESSION['loi_dang_nhap'])) {
    $thongBaoLoi = $_SESSION['loi_dang_nhap'];
    unset($_SESSION['loi_dang_nhap']); // Xóa ngay sau khi đọc để tránh hiển thị lại
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Đăng nhập - Quản lý Thư viện</title>
    <link rel="icon" type="images/png" href="assets/images/LOGO.png">

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="index,follow">
    <meta name="description" content="Trang đăng nhập dành cho quản trị viên hệ thống Quản lý Thư viện">

    <link rel="stylesheet" href="assets/css/style.css" />

    <style>
        /* ============================================================
           CSS Trang đăng nhập
           ============================================================ */

        html {
            scroll-behavior: smooth;
        }

        *,
        ::before,
        ::after {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb;
        }

        html,
        :host {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            font-feature-settings: normal;
            font-variation-settings: normal;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            margin: 0;
            line-height: inherit;
        }

        hr {
            height: 0;
            color: inherit;
            border-top-width: 1px;
        }

        abbr:where([title]) {
            text-decoration: underline dotted;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-size: inherit;
            font-weight: inherit;
        }

        a {
            color: inherit;
            text-decoration: inherit;
        }

        b,
        strong {
            font-weight: bolder;
        }

        code,
        kbd,
        samp,
        pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-feature-settings: normal;
            font-variation-settings: normal;
            font-size: 1em;
        }

        small {
            font-size: 80%;
        }

        sub,
        sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline;
        }

        sub {
            bottom: -0.25em;
        }

        sup {
            top: -0.5em;
        }

        table {
            text-indent: 0;
            border-color: inherit;
            border-collapse: collapse;
        }

        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: inherit;
            font-feature-settings: inherit;
            font-variation-settings: inherit;
            font-size: 100%;
            font-weight: inherit;
            line-height: inherit;
            letter-spacing: inherit;
            color: inherit;
            margin: 0;
            padding: 0;
        }

        button,
        select {
            text-transform: none;
        }

        button,
        input:where([type='button']),
        input:where([type='reset']),
        input:where([type='submit']) {
            -webkit-appearance: button;
            background-color: transparent;
            background-image: none;
        }

        :-moz-focusring {
            outline: auto;
        }

        :-moz-ui-invalid {
            box-shadow: none;
        }

        progress {
            vertical-align: baseline;
        }

        ::-webkit-inner-spin-button,
        ::-webkit-outer-spin-button {
            height: auto;
        }

        [type='search'] {
            -webkit-appearance: textfield;
            outline-offset: -2px;
        }

        ::-webkit-search-decoration {
            -webkit-appearance: none;
        }

        ::-webkit-file-upload-button {
            -webkit-appearance: button;
            font: inherit;
        }

        summary {
            display: list-item;
        }

        blockquote,
        dl,
        dd,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        hr,
        figure,
        p,
        pre {
            margin: 0;
        }

        fieldset {
            margin: 0;
            padding: 0;
        }

        legend {
            padding: 0;
        }

        ol,
        ul,
        menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        dialog {
            padding: 0;
        }

        textarea {
            resize: vertical;
        }

        input::placeholder,
        textarea::placeholder {
            opacity: 1;
            color: #9ca3af;
        }

        button,
        [role="button"] {
            cursor: pointer;
        }

        :disabled {
            cursor: default;
        }

        img,
        svg,
        video,
        canvas,
        audio,
        iframe,
        embed,
        object {
            display: block;
            vertical-align: middle;
        }

        img,
        video {
            max-width: 100%;
            height: auto;
        }

        [hidden] {
            display: none;
        }

        /* Nền trang */
        .gjs-t-body {
            background-color: #f1f5f9;
        }

        /* Viền 1px xám nhạt */
        .gjs-t-border {
            border-width: 1px;
            border-style: solid;
            border-color: #e5e7eb;
        }

        /* Nút bấm chính - nền navy, chữ trắng */
        .gjs-t-button {
            background-color: #1e3a8a;
            color: #ffffff;
            border-radius: 0.375rem;
            border-width: 0;
        }

        /* Liên kết */
        .gjs-t-link {
            color: #4338ca;
        }

        /* ============================================================
           LAYOUT TRANG LOGIN 
           ============================================================ */

        .page-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 2rem;
            padding-right: 2rem;
            padding-top: 4rem;
            padding-bottom: 4rem;
        }

        .auth-card {
            max-width: 64rem;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0px;
            background-color: rgb(255 255 255 / 1);
            box-shadow: 0 0 #0000, 0 0 #0000, 0 1px 2px 0 rgb(0 0 0 / 0.05);
        }

        .visual-panel {
            position: relative;
            overflow: hidden;
            border-top-left-radius: 16px;
            border-bottom-left-radius: 16px;
        }

        .visual-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .visual-overlay {
            position: absolute;
            inset: 0px;
            background-image: linear-gradient(to top right, rgb(255 255 255 / 0.6), rgb(255 255 255 / 0.3), rgb(255 255 255 / 0));
        }

        .visual-caption {
            position: absolute;
            bottom: 1rem;
            left: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .icon-brand {
            width: 1.5rem;
            height: 1.5rem;
        }

        .caption-text {
            font-size: 0.875rem;
            line-height: 1.25rem;
            color: rgb(51 65 85 / 1);
        }

        .form-panel {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-name {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-weight: 600;
            font-size: 1.25rem;
            line-height: 1.75rem;
            letter-spacing: -0.025em;
        }

        .brand-subtitle {
            color: rgb(100 116 139 / 1);
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .label-email {
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 500;
            color: rgb(30 41 59 / 1);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background-color: rgb(255 255 255 / 1);
            box-shadow: 0 0 #0000, 0 0 #0000, 0 1px 2px 0 rgb(0 0 0 / 0.05);
            border-radius: 0.25rem;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .input-wrapper:focus-within {
            border-color: rgb(79 70 229 / 1);
            box-shadow: 0 0 0 0px #fff, 0 0 0 calc(2px + 0px) rgb(59 130 246 / 0.5), 0 1px 2px 0 rgb(0 0 0 / 0.05);
        }

        .icon-email {
            width: 1.25rem;
            height: 1.25rem;
            margin-right: 0.5rem;
        }

        .input-email {
            width: 100%;
            outline: 2px solid transparent;
            outline-offset: 2px;
            color: rgb(15 23 42 / 1);
            background: transparent;
            border: none;
        }

        .helper-email {
            font-size: 0.75rem;
            line-height: 1rem;
            color: rgb(100 116 139 / 1);
        }

        .label-password {
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 500;
            color: rgb(30 41 59 / 1);
        }

        .icon-key {
            width: 1.25rem;
            height: 1.25rem;
            margin-right: 0.5rem;
        }

        .input-password {
            width: 100%;
            outline: 2px solid transparent;
            outline-offset: 2px;
            color: rgb(15 23 42 / 1);
            padding-right: 2.5rem;
            background: transparent;
            border: none;
        }

        .toggle-password {
            position: absolute;
            right: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.25rem;
            outline: 2px solid transparent;
            outline-offset: 2px;
        }

        .toggle-password:hover {
            background-color: rgb(241 245 249 / 1);
        }

        .toggle-password:focus-visible {
            outline-style: solid;
            outline-width: 2px;
            outline-color: #4f46e5;
        }

        .icon-eye {
            width: 1.25rem;
            height: 1.25rem;
        }

        .helper-password {
            font-size: 0.75rem;
            line-height: 1rem;
            color: rgb(100 116 139 / 1);
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-box {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 0.375rem;
            background-color: rgb(255 255 255 / 1);
            box-shadow: 0 0 #0000, 0 0 #0000, 0 1px 2px 0 rgb(0 0 0 / 0.05);
            outline: 2px solid transparent;
            outline-offset: 2px;
        }

        .checkbox-input {
            position: absolute;
            inset: 0px;
            opacity: 0;
            cursor: pointer;
        }

        .checkbox-icon {
            width: 1rem;
            height: 1rem;
            display: none;
        }

        .checkbox-text {
            font-size: 0.875rem;
            line-height: 1.25rem;
            color: rgb(51 65 85 / 1);
        }

        .forgot-link {
            font-size: 0.875rem;
            line-height: 1.25rem;
            outline: 2px solid transparent;
            outline-offset: 2px;
            border-radius: 0.25rem;
        }

        .forgot-link:hover {
            text-decoration-line: underline;
            color: rgb(67 56 202 / 1);
        }

        .forgot-link:focus-visible {
            outline-style: solid;
            outline-width: 2px;
            outline-color: #4f46e5;
        }

        .login-button {
            width: 100%;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            font-weight: 500;
            box-shadow: 0 0 #0000, 0 0 #0000, 0 1px 2px 0 rgb(0 0 0 / 0.05);
            outline: 2px solid transparent;
            outline-offset: 2px;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .login-button:hover {
            background-color: rgb(55 48 163 / 1);
        }

        .login-button:focus-visible {
            outline-style: solid;
            outline-width: 2px;
            outline-color: #4f46e5;
        }

        .divider-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .signup-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .security-note {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .icon-shield {
            width: 1rem;
            height: 1rem;
        }

        .security-text {
            font-size: 0.75rem;
            line-height: 1rem;
            color: rgb(100 116 139 / 1);
        }

        /* ID-specific overrides từ GrapesJS */
        #it2zp {
            align-self: center;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 700;
            font-size: 28px;
            line-height: 2rem;
        }

        #ilk0w {
            padding-top: 5px;
        }

        #i16q8 {
            justify-content: center;
        }

        /* ============================================================
           THÔNG BÁO LỖI ĐĂNG NHẬP 
           ============================================================ */
        .thong-bao-loi {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            border-left: 4px solid #ef4444;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: hienThi 0.3s ease;
        }

        .thong-bao-loi svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        @keyframes hienThi {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================================
           RESPONSIVE  
           ============================================================ */
        @media (max-width: 992px) {
            .page-container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
                padding-top: 3rem;
                padding-bottom: 3rem;
            }

            .auth-card {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }

            .visual-panel {
                border-top-left-radius: 16px;
                border-top-right-radius: 16px;
                border-bottom-left-radius: 16px;
                height: 12rem;
            }

            .visual-caption {
                display: none;
            }

            .form-panel {
                padding: 2rem;
            }

            #ivrkn {
                justify-content: center;
            }

            #i16q8 {
                align-self: center;
            }

            .gjs-t-button {
                font-weight: 400;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .page-container {
                padding-left: 1rem;
                padding-right: 1rem;
                padding-top: 2.5rem;
                padding-bottom: 2.5rem;
            }

            .visual-panel {
                height: 10rem;
            }

            .form-panel {
                padding: 1.5rem;
            }

            #irbdo {
                align-self: center;
                flex: 1 1 0%;
            }

            #ilk0w {
                align-self: auto;
                text-align: center;
            }

            #ihz2x {
                align-self: flex-end;
            }

            #i2b1j {
                flex-direction: column;
                justify-content: center;
                align-items: stretch;
            }
        }
    </style>
</head>

<body class="gjs-t-body body">
    <div id="invva" class="page-container">
        <div class="gjs-t-border auth-card" id="iio39">
            <div class="visual-panel" id="i7w6x">
                <img alt="Workspace ambience" src="assets/images/library_1280x852.jpg" class="visual-image"
                    id="icqml" />
                <div id="id1ki" class="visual-overlay"></div>
                <div class="visual-caption" id="i6p8r">
                    <svg class="icon-brand" id="inscj" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                    <span id="ijz7c" class="caption-text">Truy cập an toàn &amp; đơn giản</span>
                </div>
            </div>
            <div id="iutsl" class="form-panel">
                <div id="i16q8" class="header-row">
                    <div id="irbdo" class="brand-row">
                        <div id="iu6tl" class="brand-name">
                            <span id="it2zp" class="brand-title">ĐĂNG NHẬP</span>
                            <span id="ilk0w" class="brand-subtitle">Sử dụng tài khoản quản trị nội bộ để truy cập hệ
                                thống</span>
                        </div>
                    </div>
                </div>

                <?php if (!empty($thongBaoLoi)): ?>
                    <!-- Hiển thị thông báo lỗi khi đăng nhập thất bại -->
                    <div class="thong-bao-loi" role="alert" id="khoi-thong-bao-loi">
                        <!-- lucide:alert-triangle (SVG inline) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="#b91c1c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                        </svg>
                        <?php echo htmlspecialchars($thongBaoLoi); ?>
                    </div>
                <?php endif; ?>

                <!-- action trỏ đến file xử lý đăng nhập -->
                <form method="post" action="modules/process_login.php" novalidate="" id="iwzql" class="login-form">
                    <div class="field-group" id="ic3u8">
                        <label for="tenDangNhap" id="i2fm6" class="label-email">Tên đăng nhập quản trị</label>
                        <div id="ikfro" class="gjs-t-border input-wrapper">
                            <!-- lucide:mail (SVG inline) -->
                            <svg class="icon-email" id="ifquc" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input type="text"
                                id="tenDangNhap"
                                name="ten_dang_nhap"
                                autocomplete="username"
                                required
                                placeholder="Nhập tên đăng nhập"
                                aria-describedby="huong-dan-ten"
                                class="input-email"
                                value="<?php echo htmlspecialchars($_POST['ten_dang_nhap'] ?? ''); ?>" />
                        </div>
                        <span id="huong-dan-ten" class="helper-email">Sử dụng tên đăng nhập quản trị nội bộ của bạn.</span>
                    </div>
                    <div class="field-group" id="irvt7">
                        <label for="matKhau" id="imwgm" class="label-password">Mật khẩu</label>
                        <div class="gjs-t-border input-wrapper" id="ipaev">
                            <!-- lucide:key (SVG inline) -->
                            <svg class="icon-key" id="iliai" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="7.5" cy="15.5" r="5.5" />
                                <path d="m21 2-9.6 9.6" />
                                <path d="m15.5 7.5 3 3L22 7l-3-3" />
                            </svg>
                            <input type="password"
                                id="matKhau"
                                name="mat_khau"
                                autocomplete="current-password"
                                required
                                placeholder="••••••••"
                                aria-describedby="huong-dan-mat-khau"
                                class="input-password" />
                            <button type="button" aria-label="Hiện/ẩn mật khẩu" class="toggle-password" id="ia6yv">
                                <!-- icon-eye: hiển thị khi mật khẩu đang bị ẩn -->
                                <svg id="svg-eye" class="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <!-- icon-eye-off: hiển thị khi mật khẩu đang được xem -->
                                <svg id="svg-eye-off" class="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    style="display:none">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                        <span id="huong-dan-mat-khau" class="helper-password">Ít nhất 8 ký tự</span>
                    </div>
                    <!-- <div id="i2b1j" class="options-row">
                        <label id="igfqi" class="checkbox-label">
                            <span id="igzzi" class="gjs-t-border checkbox-box">
                                <input type="checkbox"
                                    aria-label="Nhớ đăng nhập"
                                    name="nho_dang_nhap"
                                    autocomplete="off"
                                    class="checkbox-input"
                                    id="iam7h" />
                                <svg id="ifwse" class="checkbox-icon" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="#1e3a8a" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                            </span>
                            <span id="ipmba" class="checkbox-text">Nhớ mật khẩu</span>
                        </label> -->
                    <a href="mailto:ptmkieu24a@gmail.com?subject=Quên mật khẩu hệ thống thư viện"
                        id="ihz2x"
                        title="Liên hệ bộ phận hỗ trợ để đặt lại mật khẩu"
                        class="gjs-t-link forgot-link">Quên mật khẩu?</a>
                    <!-- </div> -->
                    <button type="submit" id="ins6r-2" class="gjs-t-button login-button">Đăng nhập</button>
                    <div id="iptm8" class="divider-row"></div>
                    <div id="ivrkn" class="signup-row">
                        <div id="ierbj" class="security-note">
                            <svg class="icon-shield" id="in8gy" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span id="is2nk" class="security-text">Dữ liệu của bạn được bảo vệ</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ===== HIỆN / ẨN MẬT KHẨU =====
        // Dùng 2 SVG riêng biệt, toggle display thay vì đổi innerHTML
        // (tránh bug render 2 icon do CSS reset display:block ảnh hưởng SVG con)
        (function() {
            var nutToggle    = document.getElementById('ia6yv');
            var oNhapMatKhau = document.getElementById('matKhau');
            var svgEye       = document.getElementById('svg-eye');
            var svgEyeOff    = document.getElementById('svg-eye-off');

            if (nutToggle && oNhapMatKhau && svgEye && svgEyeOff) {
                nutToggle.addEventListener('click', function() {
                    var dangAn = oNhapMatKhau.getAttribute('type') === 'password';
                    // Đổi kiểu input
                    oNhapMatKhau.setAttribute('type', dangAn ? 'text' : 'password');
                    // Đổi icon: ẩn cái này, hiện cái kia
                    svgEye.style.display    = dangAn ? 'none'  : 'block';
                    svgEyeOff.style.display = dangAn ? 'block' : 'none';
                });
            }

            // ===== Ô CHECKBOX NHỚ MẬT KHẨU =====
            var hopCheckbox = document.getElementById('igzzi');
            var oCheckbox = document.getElementById('iam7h');
            var svgCheck = document.getElementById('ifwse');

            if (oCheckbox && hopCheckbox && svgCheck) {
                var capNhatCheckbox = function() {
                    var daChon = oCheckbox.checked;
                    svgCheck.style.display = daChon ? 'block' : 'none';
                    hopCheckbox.style.borderColor = daChon ? '#1e3a8a' : '';
                };
                oCheckbox.addEventListener('change', capNhatCheckbox);
                capNhatCheckbox(); // Chạy lần đầu để đặt trạng thái ban đầu
            }

            // ===== TỰ ẨN THÔNG BÁO LỖI SAU 5 GIÂY =====
            var khoiThongBao = document.getElementById('khoi-thong-bao-loi');
            if (khoiThongBao) {
                setTimeout(function() {
                    khoiThongBao.style.transition = 'opacity 0.5s ease';
                    khoiThongBao.style.opacity = '0';
                    setTimeout(function() {
                        khoiThongBao.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        })();
    </script>
</body>

</html>