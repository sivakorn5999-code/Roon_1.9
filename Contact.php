<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - ติดต่อเรา</title>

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
            padding-top: 90px;
            overflow-x: hidden;
            /* ป้องกันสกรอลแนวนอนตอนอนิเมชั่น */
        }

        /* --- 2. Navbar Design --- */
        .navbar-custom {
            background-color: #243B53 !important;
            min-height: 70px;
            padding: 10px 20px;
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
            margin-left: 110px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 10px 20px !important;
            border-radius: 50px;
            transition: all 0.3s ease;
            margin: 0 5px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-item.active .nav-link {
            background-color: #ffc107;
            color: #243B53 !important;
            transform: translateY(-5px);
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

        .btn-search-go {
            border-radius: 50px;
            border: 2px solid #ffc107;
            color: #ffc107;
            transition: all 0.3s;
        }

        .btn-search-go:hover {
            background-color: #ffc107;
            color: #243B53;
            transform: scale(1.1);
        }

        /* --- 3. เนื้อหาติดต่อเรา --- */
        .contact-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .contact-header h2 {
            font-weight: 600;
            color: #243B53;
            font-size: 2.5rem;
        }

        .contact-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .info-item {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background-color: #e3f2fd;
            color: #486581;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }

        .btn-submit {
            background-color: #243B53;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background-color: #ffc107;
            color: #243B53;
            transform: translateY(-3px);
        }

        /* --- 4. Footer Design --- */
        .footer-custom {
            background-color: #243B53;
            color: #ffffff;
            margin-top: 80px;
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

        @media (max-width: 991px) {
            .logo-custom {
                height: 70px;
                position: static;
                transform: none;
            }

            .navbar-nav {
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
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i>
                            หน้าแรก</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" data-toggle="dropdown"><i
                                class="fas fa-dumbbell"></i> โปรแกรมออกกำลังกาย</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">Easy (ง่าย)</a></li>
                            <li><a class="dropdown-item" href="medium.php">Medium (ปานกลาง)</a></li>
                            <li><a class="dropdown-item" href="hard.php">Hard (ยาก)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="Menu.php"><i class="fas fa-utensils"></i>
                            เมนูอาหาร</a></li>
                    <li class="nav-item active"><a class="nav-link" href="Contact.php"><i
                                class="fas fa-address-book"></i> ติดต่อเรา</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="contact-header" data-aos="fade-down" data-aos-duration="1000">
            <h2>ติดต่อเรา</h2>
            <p class="text-muted">หากมีข้อสงสัยหรือต้องการคำแนะนำ สามารถติดต่อเราได้ผ่านช่องทางด้านล่าง</p>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4" data-aos="fade-right" data-aos-delay="100">
                <div class="contact-box">
                    <h4 class="mb-4" style="color:#243B53; font-weight:600;">ข้อมูลการติดต่อ</h4>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-text">
                            <h5>ที่อยู่</h5>
                            <p>กรุงเทพมหานคร, ประเทศไทย</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="info-text">
                            <h5>เบอร์โทรศัพท์</h5>
                            <p>08-1234-5678</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="info-text">
                            <h5>อีเมล</h5>
                            <p>contact@fittrack</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fab fa-line"></i></div>
                        <div class="info-text">
                            <h5>ไลน์ไอดี</h5>
                            <p>@fittrack</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4" data-aos="fade-left" data-aos-delay="200">
                <div class="contact-box">
                    <h4 class="mb-4" style="color:#243B53; font-weight:600;">ส่งข้อความหาเรา</h4>
                    <form action="https://formspree.io/f/mbdadpne" method="POST">
                        <div class="form-group">
                            <label>ชื่อ-นามสกุล <span style="color: red;">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="ชื่อของคุณ" required>
                        </div>
                        <div class="form-group">
                            <label>อีเมล <span style="color: red;">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="name@email.com" required>
                        </div>
                        <div class="form-group">
                            <label>ข้อความ <span style="color: red;">*</span></label>
                            <textarea class="form-control" name="message" rows="4" placeholder="รายละเอียด..."
                                required></textarea>
                        </div>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane mr-2"></i> ส่งข้อความ
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
                        <li><img src="icon/envelope.png" class="footer-icon-img" alt="Email"> contact@fittrack
                        </li>
                        <li><img src="icon/line.png" class="footer-icon-img" alt="Line ID"> Line ID: @fittrack</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <img src="image/New logo.png" alt="FitTrack Logo" class="footer-logo mb-3">
                    <p class="copyright-text">© 2026 FitTrack</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init AOS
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
    </script>
</body>

</html>