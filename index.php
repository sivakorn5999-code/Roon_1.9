<?php 
    session_start(); 
    $current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - Homepage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    /* --- 1. ตั้งค่าพื้นฐาน --- */
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f8f9fa;
        padding-top: 70px;
    }

    /* --- 2. Navbar Design --- */
    .navbar-custom {
        background-color: #243B53 !important;
        min-height: 70px;
        padding: 10px 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .logo-custom {
        height: 90px;
        width: auto;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .logo-custom:hover {
        transform: translateY(-50%) scale(1.1);
    }

    .navbar-nav {
        margin-left: 130px;
    }

    .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        padding: 10px 20px !important;
        border-radius: 50px;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        margin: 0 5px;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-item.active .nav-link {
        background-color: #ffc107;
        color: #243B53 !important;
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
    }

    .dropdown-menu {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-top: 15px !important;
        padding: 10px;
    }

    .dropdown-item {
        border-radius: 10px;
        padding: 10px 15px;
        transition: all 0.2s;
        color: #555;
    }

    .dropdown-item:hover {
        background-color: #e3f2fd;
        color: #243B53;
        padding-left: 20px;
    }

    /* --- 3. Carousel --- */
    .carousel-item {
        height: 550px;
    }

    .carousel-item>img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.7);
    }

    .carousel-caption {
        bottom: 20%;
    }

    .carousel-caption h1 {
        font-size: 4rem;
        font-weight: 700;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
    }

    /* --- 4. Content Styles --- */
    .feature-box {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .feature-box:hover {
        transform: translateY(-5px);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: #e3f2fd;
        color: #243B53;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 20px;
    }

    .bmi-section {
        background-color: #243B53;
        color: white;
        border-radius: 15px;
        padding: 50px 20px;
        margin: 60px 0;
        box-shadow: 0 10px 30px rgba(36, 59, 83, 0.2);
    }

    .bmi-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 8px;
        height: 45px;
    }

    .bmi-input:focus {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-color: #ffc107;
        box-shadow: none;
    }

    .btn-bmi {
        background-color: #ffc107;
        color: #243B53;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        height: 45px;
        width: 100%;
    }

    .btn-bmi:hover {
        background-color: #e0a800;
        color: #243B53;
    }

    .bmi-input::placeholder {
        color: rgba(255, 255, 255, 0.7) !important;
        opacity: 1;
    }

    /* Article Cards */
    .article-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        height: 100%;
        transition: 0.3s;
        border: 1px solid #f0f0f0;
    }

    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .article-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .article-body {
        padding: 25px;
    }

    .article-title {
        color: #243B53;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }

    .article-text {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .article-badge {
        background: #ffc107;
        color: #243B53;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 15px;
        display: inline-block;
    }

    .highlight-box {
        background-color: #f8f9fa;
        border-left: 5px solid #ffc107;
        padding: 20px;
        border-radius: 10px;
    }

    /* --- 5. Footer Design --- */
    .footer-custom {
        background-color: #243B53;
        color: #ffffff;
        margin-top: 50px;
        border-top: 5px solid #ffc107;
    }

    .footer-title {
        font-weight: 600;
        color: #ffc107;
        margin-bottom: 20px;
    }

    .footer-icon-img {
        width: 24px;
        height: 24px;
        object-fit: contain;
        margin-right: 10px;
        vertical-align: middle;
    }

    .footer-social li,
    .footer-contact li {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .footer-logo {
        max-height: 80px;
        filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.2));
    }

    .copyright-text {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
    }

    .footer-social a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-social a:hover {
        color: #ffc107;
        padding-left: 5px;
    }

    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #ffc107;
        color: #243B53;
        width: 50px;
        height: 50px;
        line-height: 50px;
        text-align: center;
        border-radius: 5px;
        transition: 0.3s;
        z-index: 2000;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        display: none;
    }

    .back-to-top:hover {
        transform: translateY(-5px);
        background-color: #fff;
    }

    @media (max-width: 991px) {
        .logo-custom {
            height: 70px;
            position: static;
            transform: none;
        }

        .navbar-nav.main-menu {
            margin-left: 0;
        }
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
        <div class="container-fluid" style="position: relative;">
            <a class="navbar-brand" href="index.php">
                <img src="image/New logo.png" alt="FitTrack Logo" class="logo-custom">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">

                <ul class="navbar-nav main-menu mr-auto">
                    <li
                        class="nav-item <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
                    </li>

                    <li
                        class="nav-item dropdown <?php echo in_array($current_page, ['Program.php', 'easy.php', 'medium.php', 'hard.php']) ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="Program.php" id="navbarDropdown"
                            data-toggle="dropdown">
                            <i class="fas fa-dumbbell"></i> โปรแกรมการออกกำลังกาย
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">Easy (ง่าย)</a></li>
                            <li><a class="dropdown-item" href="medium.php">Medium (ปานกลาง)</a></li>
                            <li><a class="dropdown-item" href="hard.php">Hard (ยาก)</a></li>
                        </ul>
                    </li>

                    <li class="nav-item <?php echo ($current_page == 'Menu.php') ? 'active' : ''; ?>">
                        <a class="nav-link" href="Menu.php"><i class="fas fa-utensils"></i> เมนูอาหาร</a>
                    </li>

                    <li
                        class="nav-item dropdown <?php echo in_array($current_page, ['Program.php', 'easy.php', 'medium.php', 'hard.php']) ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="Program.php" id="navbarDropdown"
                            data-toggle="dropdown">
                            <i class="fas fa-map-marker-alt"></i> สถานที่ออกกำลังกาย
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">เหนือ</a></li>
                            <li><a class="dropdown-item" href="medium.php">กลาง</a></li>
                            <li><a class="dropdown-item" href="hard.php">ใต้</a></li>
                        </ul>
                    </li>

                    <li class="nav-item <?php echo ($current_page == 'Contact.php') ? 'active' : ''; ?>">
                        <a class="nav-link" href="Contact.php"><i class="fas fa-address-book"></i> ติดต่อเรา</a>
                    </li>
                </ul>

                <ul class="navbar-nav ml-auto align-items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a href="Favorite.php" class="nav-link nav-icon-btn rounded-circle" title="รายการโปรด">
                            <i class="fas fa-heart"></i>
                        </a>
                    </li>

                    <li class="nav-item mr-3">
                        <span class="text-white" style="font-weight: 500;">
                            <i class="fas fa-user-circle text-warning mr-1"
                                style="font-size: 1.2rem; vertical-align: middle;"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-light rounded-pill px-4 btn-sm"
                            style="font-weight: 600; border-width: 2px;">ออกจากระบบ</a>
                    </li>

                    <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link text-white mr-2" style="font-weight: 500;">เข้าสู่ระบบ</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn rounded-pill px-4"
                            style="background-color: #ffc107; color: #243B53; font-weight: 600; box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3); transition: 0.3s;"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">สมัครสมาชิก</a>
                    </li>
                    <?php endif; ?>
                </ul>

            </div>
        </div>
    </nav>

    <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#myCarousel" data-slide-to="1"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image/slide 2.avif" alt="Exercise">
                <div class="carousel-caption text-center">
                    <h1 data-aos="fade-up">Fit & Firm </h1>
                    <p data-aos="fade-up" data-aos-delay="200">เริ่มต้นเปลี่ยนตัวเองวันนี้
                        ด้วยโปรแกรมออกกำลังกายที่ออกแบบมาเพื่อคุณ</p>
                    <a class="btn btn-warning btn-lg rounded-pill text-white mt-3" href="easy.php" role="button"
                        data-aos="fade-up" data-aos-delay="400">เริ่มออกกำลังกายเลย!</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="image/slide 1.avif" alt="Healthy Food">
                <div class="carousel-caption text-right">
                    <h1>Healthy Menu</h1>
                    <p>โภชนาการที่ดีคือกุญแจสำคัญสู่ความสำเร็จ ค้นหาเมนูคลีนรสชาติเยี่ยม</p>
                    <a class="btn btn-warning btn-lg rounded-pill text-white" href="Menu.php"
                        role="button">ดูเมนูอาหาร</a>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev"><span
                class="carousel-control-prev-icon"></span></a>
        <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next"><span
                class="carousel-control-next-icon"></span></a>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-dumbbell"></i></div>
                    <h4 style="color:#243B53; font-weight:700;">โปรแกรมหลากหลาย</h4>
                    <p class="text-muted mt-3">มีระดับความยากให้เลือกทั้ง Easy, Medium และ Hard เหมาะกับทุกคน</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-carrot"></i></div>
                    <h4 style="color:#243B53; font-weight:700;">โภชนาการที่เหมาะสม</h4>
                    <p class="text-muted mt-3">แนะนำเมนูอาหารคลีนที่ทำง่าย และได้สารอาหารครบถ้วน</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-heartbeat"></i></div>
                    <h4 style="color:#243B53; font-weight:700;">ดูแลสุขภาพแบบองค์รวม</h4>
                    <p class="text-muted mt-3">ให้ความรู้ที่ถูกต้องเกี่ยวกับ การออกกำลังกายและการดูแลร่างกาย</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container" data-aos="zoom-in">
        <div class="bmi-section text-center">
            <h2 class="mb-4" style="font-weight: 700;">เช็กความฟิต! คำนวณค่า BMI ของคุณ</h2>
            <p class="mb-4 text-white-50">กรอกน้ำหนักและส่วนสูงเพื่อประเมินดัชนีมวลกายเบื้องต้น</p>
            <form onsubmit="return calculateBMI()">
                <div class="form-row justify-content-center">
                    <div class="col-md-3 mb-3">
                        <input type="number" id="weight" class="form-control bmi-input" placeholder="น้ำหนัก (กก.)"
                            required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <input type="number" id="height" class="form-control bmi-input" placeholder="ส่วนสูง (ซม.)"
                            required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-bmi">คำนวณ BMI</button>
                    </div>
                </div>
            </form>
            <div id="bmiResult" class="mt-3 font-weight-bold text-warning" style="font-size: 1.2rem;"></div>
        </div>
    </div>

    <section class="article-section">
        <div class="container">
            <h2 class="section-title">สาระน่ารู้เรื่องสุขภาพ</h2>
            <div class="row">
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <div class="article-card">
                        <img src="image/1..jpg" alt="Health" class="article-img">
                        <div class="article-body">
                            <span class="article-badge">สุขภาพ</span>
                            <h4 class="article-title">1. ประโยชน์ของการออกกำลังกาย</h4>
                            <p class="article-text">ช่วยให้ร่างกายแข็งแรง อดทน มีพละกำลัง อารมณ์แจ่มใส
                                และช่วยเสริมสร้างบุคลิกภาพให้ดูดีขึ้น</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-left">
                    <div class="article-card">
                        <img src="image/2.jpg" alt="Motivation" class="article-img">
                        <div class="article-body">
                            <span class="article-badge">แรงบันดาลใจ</span>
                            <h4 class="article-title">2. สร้างแรงจูงใจในการฝึก</h4>
                            <p class="article-text">เริ่มต้นด้วยเป้าหมายที่ชัดเจน หาเพื่อนออกกำลังกาย
                                และสร้างความสุขจากการเคลื่อนไหวร่างกาย</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 mb-4" data-aos="fade-up">
                    <div class="article-card d-md-flex">
                        <div class="col-md-6 p-0">
                            <img src="https://www.shutterstock.com/shutterstock/videos/3814843095/thumb/1.jpg?ip=x480"
                                alt="Testing" class="article-img" style="height: 100%;">
                        </div>
                        <div class="col-md-6 article-body">
                            <span class="article-badge">คำแนะนำ</span>
                            <h4 class="article-title">3. เช็คความพร้อมก่อนเริ่ม</h4>
                            <p class="article-text">การประเมินสมรรถภาพร่างกายเป็นสิ่งสำคัญ
                                ช่วยให้เรารู้ขีดจำกัดและวางแผนการฝึกได้อย่างปลอดภัยและมีประสิทธิภาพสูงสุด
                                ไม่ว่าจะเป็นการวัดชีพจร หรือการทดสอบความยืดหยุ่น</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4" data-aos="fade-up">
                    <div class="article-card h-100">
                        <div class="article-body">
                            <span class="article-badge">ความรู้</span>
                            <h4 class="article-title">4. สมรรถภาพร่างกายทั้ง 5 ด้าน</h4>
                            <p class="article-text mb-2">องค์ประกอบสำคัญของร่างกายที่แข็งแรงสมบูรณ์:</p>
                            <ul class="list-unstyled text-muted" style="font-size: 0.95rem; line-height: 1.8;">
                                <li><i class="fas fa-check-circle text-success mr-2"></i> ความทนทานของหัวใจและปอด</li>
                                <li><i class="fas fa-check-circle text-success mr-2"></i> ความแข็งแรงของกล้ามเนื้อ</li>
                                <li><i class="fas fa-check-circle text-success mr-2"></i> ความทนทานของกล้ามเนื้อ</li>
                                <li><i class="fas fa-check-circle text-success mr-2"></i> ความยืดหยุ่นของร่างกาย</li>
                                <li><i class="fas fa-check-circle text-success mr-2"></i> องค์ประกอบของร่างกาย (ไขมัน)
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="article-card h-100" style="background-color: #f4f8ff; border: 1px solid #e5edfa;">
                        <div class="article-body">
                            <span class="article-badge" style="background-color: #243B53; color: #fff;">Tips</span>
                            <h4 class="article-title"> ออกกำลังกายแค่ไหนดี?</h4>
                            <p class="article-text">ควรเริ่มแบบเบาๆ แล้วค่อยๆ เพิ่มความหนัก
                                โดยใช้ชีพจรเป็นตัวกำหนด<br><strong>สูตรคำนวณ:</strong> Max Heart Rate = 220 - อายุ
                                ช่วงที่เหมาะสมสำหรับการเผาผลาญไขมันคือ <strong>60-70%</strong>
                                ของอัตราการเต้นหัวใจสูงสุด</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12" data-aos="fade-up">
                    <div class="highlight-box d-flex align-items-center">
                        <i class="fas fa-lightbulb text-warning fa-3x mr-4 ml-3"></i>
                        <div>
                            <h5 style="color:#243B53; font-weight:700; margin-bottom: 5px;">รู้หรือไม่?</h5>
                            <p class="mb-0 text-muted">การออกกำลังกายแบบปานกลาง (Moderate Intensity)
                                ที่ทำให้หัวใจเต้นเร็วขึ้น เป็นจุดที่ร่างกายเผาผลาญไขมันได้ดีที่สุด</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-custom">
        <div class="container">
            <div class="row py-5">
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">ติดตาม FitTrack ได้ที่</h5>
                    <ul class="list-unstyled footer-social">
                        <li><a href="#"><img src="icon/facebook.png" class="footer-icon-img" alt="Facebook">
                                FitTrack</a></li>
                        <li><a href="#"><img src="icon/instagram.png" class="footer-icon-img" alt="Instagram">
                                fittrack_official</a></li>
                        <li><a href="#"><img src="icon/tiktok.png" class="footer-icon-img" alt="TikTok"> FitTrack
                                TikTok</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">Contact Us</h5>
                    <ul class="list-unstyled footer-contact">
                        <li><img src="icon/google-maps.png" class="footer-icon-img" alt="Address"> กรุงเทพมหานคร,
                            ประเทศไทย</li>
                        <li><img src="icon/telephone-call.png" class="footer-icon-img" alt="Phone"> 08-1234-5678</li>
                        <li><img src="icon/envelope.png" class="footer-icon-img" alt="Email"> contact@fittrack.in.th
                        </li>
                        <li><img src="icon/line.png" class="footer-icon-img" alt="Line ID"> Line ID: @fittrack</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <img src="image/New logo.png" alt="FitTrack Logo" class="footer-logo mb-3">
                    <p class="copyright-text">© 2026 FitTrack</p>
                    <a href="#" class="back-to-top"><i class="fas fa-chevron-up"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });

    $(document).ready(function() {
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('.back-to-top').fadeIn();
            } else {
                $('.back-to-top').fadeOut();
            }
        });
        $('.back-to-top').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 800);
            return false;
        });
    });

    function calculateBMI() {
        var weight = parseFloat(document.getElementById('weight').value);
        var height = parseFloat(document.getElementById('height').value);

        if (weight > 0 && height > 0) {
            var heightM = height / 100;
            var bmi = weight / (heightM * heightM);
            var resultText = "BMI ของคุณคือ: " + bmi.toFixed(2);

            if (bmi < 18.5) resultText += " (น้ำหนักน้อย)";
            else if (bmi < 22.9) resultText += " (สมส่วน)";
            else if (bmi < 24.9) resultText += " (น้ำหนักเกิน)";
            else resultText += " (โรคอ้วน)";

            $('#bmiResult').text(resultText).fadeIn();
        } else {
            $('#bmiResult').text("กรุณากรอกข้อมูลให้ครบถ้วน").fadeIn();
        }
        return false;
    }
    </script>
</body>

</html>