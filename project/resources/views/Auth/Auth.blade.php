<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEACHER AI EDU - Đăng Nhập & Đăng Ký</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0EA5E9;
            --secondary: #06B6D4;
            --background: #F8FAFC;
            --border: #E5E7EB;
            --text-dark: #1E293B;
            --radius-custom: 24px;
            --shadow-custom: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            max-width: 1000px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: var(--radius-custom);
            box-shadow: var(--shadow-custom);
            overflow: hidden;
        }

        .auth-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-column: column;
            justify-content: center;
        }

        .auth-banner::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .nav-pills-auth .nav-link {
            color: #64748B;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .nav-pills-auth .nav-link.active {
            background-color: var(--primary);
            color: white;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border-color: var(--border);
            background-color: #F8FAFC;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
            background-color: #FFFFFF;
        }

        .input-group-text {
            background-color: #F8FAFC;
            border-color: var(--border);
            border-radius: 12px;
            color: #64748B;
        }

        .btn-auth {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .btn-auth:hover {
            opacity: 0.9;
        }

        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container p-3 d-flex justify-content-center">
    <div class="auth-container">
        <div class="row g-0">
            
            <!-- BÊN TRÁI: BANNER BRAND TRUYỀN CẢM HỨNG -->
            <div class="col-lg-5 auth-banner text-white p-5 d-none d-lg-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white text-primary p-2 rounded-3 me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-graduation-cap fa-lg"></i>
                        </div>
                        <span class="fw-bold fs-5 tracking-tight">TEACHER AI</span>
                    </div>
                    <h2 class="fw-bold lh-base">Kỷ Nguyên Mới Trong Giáo Dục Mầm Non</h2>
                    <p class="opacity-80 small mt-3">Trợ lý Trí tuệ nhân tạo đồng hành cùng các cô thiết kế kịch bản lên lớp, trò chơi tương tác và học liệu sáng tạo chỉ trong vài cú click.</p>
                </div>
                <div class="opacity-50 small">
                    <i class="fa-regular fa-copyright me-1"></i> 2026 TEACHER AI EDU.
                </div>
            </div>

            <!-- BÊN PHẢI: KHỐI FORM ĐĂNG NHẬP / ĐĂNG KÝ -->
            <div class="col-lg-7 p-4 p-sm-5">
                
                <!-- Bộ điều hướng Tab giữa Đăng nhập & Đăng ký -->
                <ul class="nav nav-pills nav-pills-auth g-2 p-1 bg-light rounded-3 mb-4 justify-content-center" id="authTab" role="tablist">
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100 active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-pane" type="button" role="tab">Đăng Nhập</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-pane" type="button" role="tab">Đăng Ký</button>
                    </li>
                </ul>

                <div class="tab-content" id="authTabContent">
                    
                    <!-- ========================================== -->
                    <!-- FORM ĐĂNG NHẬP                             -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade show active" id="login-pane" role="tabpanel">
                        <div class="mb-4">
                            <h4 class="fw-bold text-dark mb-1">Chào mừng bạn trở lại!</h4>
                            <p class="text-muted small">Vui lòng nhập thông tin tài khoản của bạn để tiếp tục.</p>
                        </div>
                        
                        <form id="form-login" onsubmit="handleLogin(event)">
                            <!-- Username / Email -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Tên đăng nhập hoặc Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" id="loginUser" class="form-control" placeholder="example_teacher hoặc email@domain.com" required>
                                </div>
                            </div>
                            <!-- Mật khẩu -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
                                    <span class="input-group-text password-toggle" onclick="togglePassword('loginPassword', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4 small">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label text-muted" for="rememberMe">Ghi nhớ tài khoản</label>
                                </div>
                                <a href="#" class="text-primary text-decoration-none fw-medium">Quên mật khẩu?</a>
                            </div>
                            <button type="submit" class="btn btn-primary btn-auth w-100 text-white shadow-sm mb-3">Đăng Nhập</button>
                        </form>
                    </div>

                    <!-- ========================================== -->
                    <!-- FORM ĐĂNG KÝ                               -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="register-pane" role="tabpanel">
                        <div class="mb-4">
                            <h4 class="fw-bold text-dark mb-1">Tạo tài khoản mới</h4>
                            <p class="text-muted small">Tham gia cộng đồng giáo viên mầm non thời đại AI.</p>
                        </div>
                        
                        <form id="form-register" onsubmit="handleRegister(event)">
                            <!-- Tên người dùng -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Tên người dùng</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-id-badge"></i></span>
                                    <input type="text" id="regUser" class="form-control" placeholder="nhap_ten_user" required>
                                </div>
                            </div>
                            <!-- Số điện thoại -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Số điện thoại</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-phone-flip"></i></span>
                                    <input type="tel" id="regPhone" class="form-control" placeholder="0912345678" pattern="[0-9]{10}" title="Vui lòng nhập đúng 10 chữ số điện thoại" required>
                                </div>
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Địa chỉ Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                    <input type="email" id="regEmail" class="form-control" placeholder="co_giao@example.com" required>
                                </div>
                            </div>
                            <!-- Mật khẩu -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" id="regPassword" class="form-control" placeholder="Tối thiểu 6 ký tự" minlength="6" oninput="checkPasswordMatch()" required>
                                    <span class="input-group-text password-toggle" onclick="togglePassword('regPassword', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            <!-- Nhập lại mật khẩu -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Nhập lại mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                                    <input type="password" id="regConfirmPassword" class="form-control" placeholder="Trùng khớp mật khẩu trên" oninput="checkPasswordMatch()" required>
                                </div>
                                <div id="password-error" class="text-danger small mt-1 d-none"><i class="fa-solid fa-circle-exclamation me-1"></i>Mật khẩu nhập lại chưa trùng khớp!</div>
                            </div>
                            
                            <button type="submit" id="btn-submit-reg" class="btn btn-primary btn-auth w-100 text-white shadow-sm mt-2">Đăng Ký Tài Khoản</button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Hàm ẩn/hiện mật khẩu bằng icon mắt công nghệ
    function togglePassword(inputId, iconEl) {
        const passwordInput = document.getElementById(inputId);
        const icon = iconEl.querySelector('i');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.className = 'fa-regular fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            icon.className = 'fa-regular fa-eye';
        }
    }

    // Hàm kiểm tra trùng khớp mật khẩu thời gian thực khi đăng ký
    function checkPasswordMatch() {
        const password = document.getElementById('regPassword').value;
        const confirmPassword = document.getElementById('regConfirmPassword').value;
        const errorDiv = document.getElementById('password-error');
        const btnSubmit = document.getElementById('btn-submit-reg');

        if (confirmPassword && password !== confirmPassword) {
            errorDiv.classList.remove('d-none');
            btnSubmit.disabled = true;
        } else {
            errorDiv.classList.add('d-none');
            btnSubmit.disabled = false;
        }
    }

    // Xử lý gửi sự kiện Đăng nhập (Giả lập Client-side)
    function handleLogin(e) {
        e.preventDefault();
        const userInput = document.getElementById('loginUser').value;
        alert(`Giả lập xử lý Front-end:\nYêu cầu đăng nhập tài khoản "${userInput}" đã được gửi lên hệ thống Server!`);
    }

    // Xử lý gửi sự kiện Đăng ký (Giả lập Client-side)
    function handleRegister(e) {
        e.preventDefault();
        const userReg = document.getElementById('regUser').value;
        alert(`Giả lập xử lý Front-end:\nTài khoản "${userReg}" đã được đăng ký thành công! Hãy kiểm tra mã xác thực SMS/Email.`);
    }
</script>
</body>
</html>