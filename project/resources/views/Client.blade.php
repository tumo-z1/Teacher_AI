<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEACHER AI EDU - AI trong Giáo dục Mầm non</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        /* --- DESIGN SYSTEM CONFIGURATION --- */
        :root {
            --primary: #0EA5E9;
            --secondary: #06B6D4;
            --accent: #14B8A6;
            --background: #F8FAFC;
            --border: #E5E7EB;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --radius-custom: 20px;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Utility Elements */
        .rounded-custom { border-radius: var(--radius-custom) !important; }
        .shadow-custom { box-shadow: var(--shadow-sm) !important; }
        .bg-gradient-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        /* --- HEADER SECTION --- */
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }
        .navbar-brand .slogan {
            font-size: 0.75rem;
            color: var(--text-muted);
            display: block;
        }
        .nav-link {
            font-weight: 500;
            color: var(--text-dark);
            transition: var(--transition-smooth);
            font-size: 0.9rem;
        }
        .nav-link:hover {
            color: var(--primary);
        }

        /* --- CARD INTERACTION --- */
        .saas-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: var(--radius-custom);
            box-shadow: var(--shadow-sm);
            transition: var(--transition-smooth);
        }
        .saas-card:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: var(--shadow-md) !important;
        }

        /* --- HERO SECTION --- */
        .hero-banner-card {
            position: relative;
            overflow: hidden;
        }
        .hero-ai-illustration {
            position: absolute;
            right: -20px;
            bottom: -20px;
            opacity: 0.15;
            font-size: 15rem;
            pointer-events: none;
        }

        /* --- BADGES & TAGS --- */
        .tag-ai {
            background-color: rgba(14, 165, 233, 0.1);
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
        }

        /* Footer Customization */
        footer {
            background-color: #0F172A;
            color: #94A3B8;
        }
        footer a {
            color: #94A3B8;
            text-decoration: none;
            transition: var(--transition-smooth);
        }
        footer a:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- ================================================================= -->
    <!-- HEADER SECTION                                                    -->
    <!-- ================================================================= -->
    <header class="sticky-header py-2">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between">
                <!-- Left: Brand / Logo -->
                <a href="#" class="navbar-brand d-flex align-items-center decoration-none">
                    <div class="bg-gradient-custom text-white p-2 rounded-3 me-2">
                        <i class="fa-solid fa-graduation-cap fa-lg"></i>
                    </div>
                    <div>
                        <span class="fw-bold text-dark fs-5 tracking-tight mb-0">TEACHER AI EDU</span>
                        <span class="slogan fw-medium">AI trong Giáo dục Mầm non</span>
                    </div>
                </a>

                <!-- Center: Navigation Menu -->
                <nav class="d-none d-xl-flex gap-3">
                    <a href="#" class="nav-link">Trang chủ</a>
                    <a href="#" class="nav-link">Kho Giáo án</a>
                    <a href="#" class="nav-link">Kho Sáng kiến</a>
                    <a href="#" class="nav-link">Kho App AI</a>
                    <a href="#" class="nav-link">Kho Tài liệu</a>
                    <a href="#" class="nav-link">Video</a>
                    <a href="#" class="nav-link">Hình ảnh</a>
                    <a href="#" class="nav-link">Blog</a>
                    <a href="#" class="nav-link">Liên hệ</a>
                </nav>

                <!-- Right: Actions & Mobile Menu Toggle -->
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-link text-dark shadow-none p-2" id="darkModeToggle">
                        <i class="fa-regular fa-moon fs-5"></i>
                    </button>
                    <a href="#" class="btn btn-light rounded-pill px-3 fw-medium btn-sm d-none d-sm-inline-block">Đăng nhập</a>
                    <a href="#" class="btn btn-primary rounded-pill px-3 fw-medium btn-sm bg-gradient-custom border-0">Đăng ký</a>
                    
                    <!-- Mobile Hamburger Button -->
                    <button class="btn btn-light d-xl-none rounded-3 p-2 ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Container -->
            <div class="collapse d-xl-none mt-3" id="mobileMenu">
                <div class="d-flex flex-column gap-2 pb-2">
                    <a href="#" class="nav-link py-2">Trang chủ</a>
                    <a href="#" class="nav-link py-2">Kho Giáo án</a>
                    <a href="#" class="nav-link py-2">Kho Sáng kiến</a>
                    <a href="#" class="nav-link py-2">Kho App AI</a>
                    <a href="#" class="nav-link py-2">Kho Tài liệu</a>
                    <a href="#" class="nav-link py-2">Video</a>
                    <a href="#" class="nav-link py-2">Hình ảnh</a>
                    <a href="#" class="nav-link py-2">Blog</a>
                    <a href="#" class="nav-link py-2">Liên hệ</a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================================================================= -->
    <!-- HERO SECTION                                                      -->
    <!-- ================================================================= -->
    <main class="container py-5">
        <section class="row g-4 align-items-stretch" data-aos="fade-in">
            <div class="col-lg">
                <div class="hero-banner-card bg-gradient-custom text-white p-5 h-100 rounded-custom d-flex flex-column justify-content-center shadow-custom">
                    <i class="fa-solid fa-brain hero-ai-illustration"></i>
                    <div style="max-width: 550px; z-index: 2;">
                        <h1 class="display-6 fw-bold mb-3">Ứng dụng AI trong Giáo dục Mầm non</h1>
                        <p class="opacity-90 mb-4 lead fs-6">Hệ thống lưu trữ giáo án, sáng kiến và các công cụ trợ lý AI tối tân giúp các cô tối ưu hóa thời gian và nâng cao chất lượng bài giảng tương tác.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#" class="btn btn-white text-primary bg-white rounded-pill px-4 fw-medium"><i class="fa-solid fa-folder-open me-2"></i>Kho Giáo án</a>
                            <a href="#" class="btn btn-outline-white text-white border-white rounded-pill px-4 fw-medium"><i class="fa-solid fa-wand-magic-sparkles me-2"></i>App AI Trợ lý</a>
                            <a href="#" class="btn btn-link text-white text-decoration-none fw-medium px-2">Liên hệ <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- GIỚI THIỆU SECTION                                                -->
        <!-- ================================================================= -->
        <section class="my-5 py-4" data-aos="fade-up">
            <div class="saas-card p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="badge bg-pastel-blue text-primary px-3 py-2 rounded-pill fw-bold mb-2" style="background-color: rgba(14,165,233,0.1);">VỀ CHÚNG TÔI</div>
                        <h2 class="fw-bold mb-3 text-dark">Giới thiệu về TEACHER AI EDU</h2>
                        <p class="text-muted mb-4">TEACHER AI EDU ra đời với sứ mệnh tiên phong chuyển đổi số toàn diện cho bậc giáo dục sớm. Chúng tôi cung cấp giải pháp tích hợp trí tuệ nhân tạo thế hệ mới, hỗ trợ giáo viên tự động hóa việc lên ý tưởng tuần học, tạo truyện tranh hoạt hình 3D, thiết kế học liệu cát sáng tạo và phân tích sự phát triển toàn diện của trẻ em một cách khoa học nhất.</p>
                        <div class="row g-3">
                            <div class="col-sm-6 d-flex align-items-center">
                                <i class="fa-solid fa-circle-check text-success me-2 fs-5"></i>
                                <span class="fw-medium text-secondary-dark">Tiết kiệm 70% thời gian soạn bài</span>
                            </div>
                            <div class="col-sm-6 d-flex align-items-center">
                                <i class="fa-solid fa-circle-check text-success me-2 fs-5"></i>
                                <span class="fw-medium text-secondary-dark">Chuẩn khung đào tạo kỹ năng</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&q=80&w=600" alt="Kindergarten Classroom" class="img-fluid rounded-custom shadow-sm w-100" style="object-fit: cover; max-height: 320px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- DANH MỤC NỔI BẬT                                                  -->
        <!-- ================================================================= -->
        <section class="my-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Danh Mục Hệ Thống Nổi Bật</h3>
                <p class="text-muted small">Cơ sở dữ liệu đám mây toàn diện dành riêng cho nhà sư phạm mầm non</p>
            </div>
            <div class="row g-3">
                <!-- Card 1: Kho Giáo án -->
                <div class="col-sm-6 col-lg-3">
                    <div class="saas-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-primary fs-3 mb-3"><i class="fa-solid fa-book-bookmark"></i></div>
                            <h5 class="fw-bold text-dark mb-2">Kho Giáo án</h5>
                            <p class="text-muted small mb-0">Hàng ngàn giáo án mẫu tích hợp kỹ năng, mỹ thuật, trò chơi tương tác đa dạng lứa tuổi.</p>
                        </div>
                        <a href="#" class="btn btn-link text-primary text-decoration-none p-0 mt-3 fw-semibold small">Xem thêm <i class="fa-solid fa-angle-right ms-1"></i></a>
                    </div>
                </div>
                <!-- Card 2: Kho Sáng kiến -->
                <div class="col-sm-6 col-lg-3">
                    <div class="saas-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-success fs-3 mb-3"><i class="fa-regular fa-lightbulb"></i></div>
                            <h5 class="fw-bold text-dark mb-2">Kho Sáng kiến</h5>
                            <p class="text-muted small mb-0">Các đề tài nghiên cứu sư phạm, mẹo quản lý lớp học và phương pháp STEM thực chiến.</p>
                        </div>
                        <a href="#" class="btn btn-link text-success text-decoration-none p-0 mt-3 fw-semibold small">Xem thêm <i class="fa-solid fa-angle-right ms-1"></i></a>
                    </div>
                </div>
                <!-- Card 3: Kho App AI -->
                <div class="col-sm-6 col-lg-3">
                    <div class="saas-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-info fs-3 mb-3"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                            <h5 class="fw-bold text-dark mb-2">Kho App AI</h5>
                            <p class="text-muted small mb-0">Hệ sinh thái bot AI hỗ trợ tạo bài hát mầm non, tranh tô màu và chuyển văn bản thành giọng nói chuẩn.</p>
                        </div>
                        <a href="#" class="btn btn-link text-info text-decoration-none p-0 mt-3 fw-semibold small">Xem thêm <i class="fa-solid fa-angle-right ms-1"></i></a>
                    </div>
                </div>
                <!-- Card 4: Kho Tài liệu -->
                <div class="col-sm-6 col-lg-3">
                    <div class="saas-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-warning fs-3 mb-3"><i class="fa-regular fa-file-pdf"></i></div>
                            <h5 class="fw-bold text-dark mb-2">Kho Tài liệu</h5>
                            <p class="text-muted small mb-0">Các văn bản quy chuẩn pháp lý, biểu mẫu đánh giá khảo sát bé cuối năm học chuẩn Bộ GD.</p>
                        </div>
                        <a href="#" class="btn btn-link text-warning text-decoration-none p-0 mt-3 fw-semibold small">Xem thêm <i class="fa-solid fa-angle-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- APP AI NỔI BẬT SECTION                                            -->
        <!-- ================================================================= -->
        <section class="my-5" data-aos="fade-up">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Ứng Dụng Trợ Lý AI Nổi Bật</h3>
                    <p class="text-muted small mb-0">Tăng tốc xử lý học liệu bằng hệ thống Generative AI chuyên biệt</p>
                </div>
                <a href="#" class="btn btn-outline-primary rounded-pill btn-sm px-3 fw-medium">Tất cả ứng dụng</a>
            </div>
            <div class="row g-4">
                <!-- App 1 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=400" class="w-100 object-cover" style="height: 160px; object-fit: cover;" alt="AI Story Generator">
                        <div class="p-4">
                            <div class="mb-2"><span class="tag-ai">AI Storytelling</span></div>
                            <h5 class="fw-bold text-dark mb-2">Trợ lý Thiết Kế Truyện Cổ Tích 3D</h5>
                            <p class="text-muted small mb-3">Tự động chuyển đổi các kịch bản giáo dục khô khan thành các cốt truyện hoạt hình 3D sinh động cho bé từ 3-5 tuổi.</p>
                            <a href="#" class="btn btn-light w-100 rounded-pill text-primary fw-medium btn-sm">Dùng thử cấu hình <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <!-- App 2 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=400" class="w-100 object-cover" style="height: 160px; object-fit: cover;" alt="AI Lesson Planner">
                        <div class="p-4">
                            <div class="mb-2"><span class="tag-ai">AI Assistant</span></div>
                            <h5 class="fw-bold text-dark mb-2">Bot Phân Tích Giáo Án Tự Động</h5>
                            <p class="text-muted small mb-3">Chỉ cần gõ ý tưởng thô, hệ thống tự động bóc tách Mục tiêu, Chuẩn bị và Tiến trình hoạt động theo chuẩn ma trận sư phạm.</p>
                            <a href="#" class="btn btn-light w-100 rounded-pill text-primary fw-medium btn-sm">Dùng thử cấu hình <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <!-- App 3 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&q=80&w=400" class="w-100 object-cover" style="height: 160px; object-fit: cover;" alt="Sand Art Animation">
                        <div class="p-4">
                            <div class="mb-2"><span class="tag-ai">Sand Art Image AI</span></div>
                            <h5 class="fw-bold text-dark mb-2">Máy Tạo Đồ Họa Tranh Cát Trực Quan</h5>
                            <p class="text-muted small mb-3">Chuyển văn bản miêu tả thành các file tranh cát nghệ thuật độ phân giải cao phục vụ cho trình chiếu bài giảng.</p>
                            <a href="#" class="btn btn-light w-100 rounded-pill text-primary fw-medium btn-sm">Dùng thử cấu hình <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- GIÁO ÁN MỚI SECTION                                               -->
        <!-- ================================================================= -->
        <section class="my-5" data-aos="fade-up">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Cập Nhật Giáo Án Mới Nhất</h3>
                    <p class="text-muted small mb-0">Hệ thống giáo án được đóng góp và kiểm duyệt gắt gao bởi hội đồng khoa học</p>
                </div>
                <a href="#" class="btn btn-outline-primary rounded-pill btn-sm px-3 fw-medium">Xem kho tài nguyên</a>
            </div>
            <div class="row g-3">
                <!-- Giáo án 1 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="saas-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&q=80&w=350" class="w-100 rounded-3 mb-3" style="height: 150px; object-fit: cover;" alt="Lesson Plan 1">
                            <span class="badge bg-pastel-pink text-danger mb-2 px-2 py-1" style="background-color: rgba(214,51,132,0.1); font-size: 0.75rem;">Phát triển Nhận thức</span>
                            <h6 class="fw-bold text-dark mb-2 line-clamp-2">Khám Phá Cấu Tạo Và Sự Phát Triển Của Quả Cam</h6>
                            <div class="d-flex flex-wrap gap-2 text-muted mb-3" style="font-size: 0.75rem;">
                                <span><i class="fa-solid fa-children me-1"></i>Lớp Chồi (4-5T)</span>
                                <span><i class="fa-regular fa-user me-1"></i>Cô Hoài An</span>
                                <span><i class="fa-regular fa-calendar me-1"></i>05/2026</span>
                            </div>
                        </div>
                        <button class="btn btn-light rounded-3 btn-sm text-dark fw-medium w-100">Xem chi tiết</button>
                    </div>
                </div>
                <!-- Giáo án 2 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="saas-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&q=80&w=350" class="w-100 rounded-3 mb-3" style="height: 150px; object-fit: cover;" alt="Lesson Plan 2">
                            <span class="badge bg-pastel-green text-success mb-2 px-2 py-1" style="background-color: rgba(25,135,84,0.1); font-size: 0.75rem;">Phát triển Thể chất</span>
                            <h6 class="fw-bold text-dark mb-2 line-clamp-2">Bài tập vận động liên hoàn: Bật nhảy qua vòng - Gieo hạt xanh</h6>
                            <div class="d-flex flex-wrap gap-2 text-muted mb-3" style="font-size: 0.75rem;">
                                <span><i class="fa-solid fa-children me-1"></i>Lớp Mầm (3-4T)</span>
                                <span><i class="fa-regular fa-user me-1"></i>Cô Minh Vy</span>
                                <span><i class="fa-regular fa-calendar me-1"></i>04/2026</span>
                            </div>
                        </div>
                        <button class="btn btn-light rounded-3 btn-sm text-dark fw-medium w-100">Xem chi tiết</button>
                    </div>
                </div>
                <!-- Giáo án 3 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="saas-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&q=80&w=350" class="w-100 rounded-3 mb-3" style="height: 150px; object-fit: cover;" alt="Lesson Plan 3">
                            <span class="badge bg-pastel-blue text-primary mb-2 px-2 py-1" style="background-color: rgba(14,165,233,0.1); font-size: 0.75rem;">Phát triển Thẩm mỹ</span>
                            <h6 class="fw-bold text-dark mb-2 line-clamp-2">Hoạt động tạo hình nghệ thuật: Xé dán và tô màu lá phong non</h6>
                            <div class="d-flex flex-wrap gap-2 text-muted mb-3" style="font-size: 0.75rem;">
                                <span><i class="fa-solid fa-children me-1"></i>Lớp Lá (5-6T)</span>
                                <span><i class="fa-regular fa-user me-1"></i>Cô Ngọc Hân</span>
                                <span><i class="fa-regular fa-calendar me-1"></i>06/2026</span>
                            </div>
                        </div>
                        <button class="btn btn-light rounded-3 btn-sm text-dark fw-medium w-100">Xem chi tiết</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIDEO & HÌNH ẢNH SECTION                                          -->
        <!-- ================================================================= -->
        <section class="my-5" data-aos="fade-up">
            <div class="row g-4">
                <!-- Video Mới Area -->
                <div class="col-lg-6">
                    <h4 class="fw-bold text-dark mb-3"><i class="fa-regular fa-circle-play text-primary me-2"></i>Học liệu Video mới nhất</h4>
                    <div class="saas-card p-3">
                        <div class="position-relative bg-dark rounded-custom overflow-hidden d-flex justify-content-center align-items-center" style="height: 250px;">
                            <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&q=80&w=500" class="w-100 h-100 opacity-50 position-absolute object-cover" style="object-fit: cover;" alt="Video Thumbnail">
                            <button class="btn btn-white bg-white text-primary rounded-circle shadow-lg p-3 position-relative" style="z-index: 2; width: 60px; height: 60px;"><i class="fa-solid fa-play fa-xl"></i></button>
                        </div>
                        <h6 class="fw-bold text-dark mt-3 mb-1">Video hướng dẫn cách tạo mô hình rối bóng bằng AI nhanh gọn</h6>
                        <p class="text-muted small mb-0">Thời lượng: 12 phút | Người đăng: Ban Công Nghệ</p>
                    </div>
                </div>
                <!-- Bộ Sưu Tập Hình Ảnh Area -->
                <div class="col-lg-6">
                    <h4 class="fw-bold text-dark mb-3"><i class="fa-regular fa-images text-success me-2"></i>Bộ sưu tập hình ảnh</h4>
                    <div class="row g-2">
                        <div class="col-6"><img src="https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&q=80&w=300" class="w-100 rounded-3 object-cover" style="height: 145px; object-fit: cover;" alt="Gallery 1"></div>
                        <div class="col-6"><img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&q=80&w=300" class="w-100 rounded-3 object-cover" style="height: 145px; object-fit: cover;" alt="Gallery 2"></div>
                        <div class="col-6"><img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=300" class="w-100 rounded-3 object-cover" style="height: 145px; object-fit: cover;" alt="Gallery 3"></div>
                        <div class="col-6 position-relative">
                            <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&q=80&w=300" class="w-100 rounded-3 object-cover" style="height: 145px; object-fit: cover;" alt="Gallery 4">
                            <div class="position-absolute inset-0 bg-dark opacity-60 rounded-3 d-flex justify-content-center align-items-center text-white fw-bold" style="top:0; left:0; right:0; bottom:0; cursor:pointer;">+ 15 Ảnh</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- BLOG SECTION                                                      -->
        <!-- ================================================================= -->
        <section class="my-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Blog - Chia Sẻ Sư Phạm</h3>
                <p class="text-muted small">Cập nhật xu hướng tích hợp AI và phương pháp giáo dục hiện đại</p>
            </div>
            <div class="row g-4">
                <!-- Blog 1 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&q=80&w=400" class="w-100" style="height: 180px; object-fit: cover;" alt="Blog 1">
                            <div class="p-4">
                                <h6 class="fw-bold text-dark mb-2">Lộ trình 5 bước ứng dụng ChatGPT soạn giáo án tuần siêu tốc cho các cô</h6>
                                <p class="text-muted small mb-0 text-truncate-3">Việc soạn bài mỗi tối chủ nhật sẽ không còn là ác mộng nếu bạn biết cách áp dụng bộ prompt ma trận chuẩn hóa này...</p>
                            </div>
                        </div>
                        <div class="px-4 pb-4"><a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-semibold small">Đọc tiếp <i class="fa-solid fa-arrow-right ms-1"></i></a></div>
                    </div>
                </div>
                <!-- Blog 2 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=400" class="w-100" style="height: 180px; object-fit: cover;" alt="Blog 2">
                            <div class="p-4">
                                <h6 class="fw-bold text-dark mb-2">Đánh giá các mô hình tạo ảnh AI tốt nhất để làm tranh tô màu cho trẻ nhỏ</h6>
                                <p class="text-muted small mb-0 text-truncate-3">Phân tích chuyên sâu về độ sắc nét nét vẽ đơn giữa Midjourney, Leonardo và Bing Creator trong việc xuất bản học liệu đen trắng...</p>
                            </div>
                        </div>
                        <div class="px-4 pb-4"><a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-semibold small">Đọc tiếp <i class="fa-solid fa-arrow-right ms-1"></i></a></div>
                    </div>
                </div>
                <!-- Blog 3 -->
                <div class="col-md-4">
                    <div class="saas-card overflow-hidden h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=400" class="w-100" style="height: 180px; object-fit: cover;" alt="Blog 3">
                            <div class="p-4">
                                <h6 class="fw-bold text-dark mb-2">Phương pháp kết hợp công nghệ STEM và Nghệ thuật chuyển động trong lớp Chồi</h6>
                                <p class="text-muted small mb-0 text-truncate-3">Làm thế nào để trẻ tiếp thu các kiến thức vật lý cơ bản thông qua hoạt động tương tác với mô hình đồ chơi tái chế thông minh...</p>
                            </div>
                        </div>
                        <div class="px-4 pb-4"><a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-semibold small">Đọc tiếp <i class="fa-solid fa-arrow-right ms-1"></i></a></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================================================================= -->
    <!-- FOOTER SECTION                                                    -->
    <!-- ================================================================= -->
    <footer class="pt-5 pb-3">
        <div class="container">
            <div class="row g-4 border-bottom border-secondary border-opacity-20 pb-4 mb-3">
                <!-- Col 1: Brand Info -->
                <div class="col-lg-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-custom text-white p-2 rounded-3 me-2">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-0">TEACHER AI EDU</h5>
                    </div>
                    <p class="small opacity-75">Nền tảng tri thức đám mây và hệ sinh thái Trí tuệ nhân tạo chuyên sâu hàng đầu dành riêng cho khối giáo dục mầm non, nâng tầm chất lượng dạy học số.</p>
                </div>
                <!-- Col 2: Quick Links -->
                <div class="col-sm-6 col-lg-3 offset-lg-1">
                    <h6 class="fw-bold text-white mb-3">Liên kết nhanh</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="#"><i class="fa-solid fa-angle-right me-1 text-primary"></i>Kho Giáo án điện tử</a></li>
                        <li><a href="#"><i class="fa-solid fa-angle-right me-1 text-primary"></i>Hệ thống Bot Trợ lý AI</a></li>
                        <li><a href="#"><i class="fa-solid fa-angle-right me-1 text-primary"></i>Sáng kiến kinh nghiệm</a></li>
                        <li><a href="#"><i class="fa-solid fa-angle-right me-1 text-primary"></i>Chính sách bảo mật tài khoản</a></li>
                    </ul>
                </div>
                <!-- Col 3: Contact Info & Socials -->
                <div class="col-sm-6 col-lg-4">
                    <h6 class="fw-bold text-white mb-3">Thông tin liên hệ</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-3">
                        <li><i class="fa-regular fa-envelope text-primary me-2"></i>support@teacherai.edu.vn</li>
                        <li><i class="fa-solid fa-phone text-primary me-2"></i>+84 123 456 789</li>
                        <li><i class="fa-solid fa-location-dot text-primary me-2"></i>Mạo Khê, Đông Triều, Quảng Ninh</li>
                    </ul>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle text-center" style="width:36px; height:36px; line-height:22px;" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle text-center" style="width:36px; height:36px; line-height:22px;" title="Zalo">Z</a>
                    </div>
                </div>
            </div>
            <!-- Copyright Box -->
            <div class="text-center text-muted small">
                <p class="mb-0 text-white">&copy; 2026 TEACHER AI EDU. Toàn bộ bản quyền được bảo lưu. Thiết kế giao diện bởi Senior Frontend Team.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        // Khởi tạo thư viện Animation AOS
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-in-out'
        });

        // Thiết lập cơ chế tương tác nút Dark Mode giả lập
        document.getElementById('darkModeToggle').addEventListener('click', function() {
            const icon = this.querySelector('i');
            if(icon.classList.contains('fa-regular')) {
                icon.className = 'fa-solid fa-sun text-warning fs-5';
                alert('Hệ thống nhận diện chuyển đổi: Đang thiết lập giao diện tối (Dark Mode)...');
            } else {
                icon.className = 'fa-regular fa-moon fs-5';
            }
        });
    </script>
</body>
</html>