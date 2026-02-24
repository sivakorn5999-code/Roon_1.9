<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - Easy Workout Program</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* --- 1. Global Settings --- */
        :root {
            --primary-dark: #243B53;
            --primary-light: #486581;
            --accent: #ffc107;
            --text-dark: #102a43;
            --bg-color: #f0f4f8;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: var(--bg-color);
            padding-top: 70px;
            color: var(--text-dark);
            overflow-x: hidden;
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

        .btn-search-go {
            border-radius: 50px;
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 5px 15px;
            margin-left: 5px;
        }

        .btn-search-go:hover {
            background-color: var(--accent);
            color: var(--primary-dark);
        }

        /* --- 3. Hero Section --- */
        .hero-section {
            background-color: var(--primary-light);
            color: white;
            padding: 60px 0 50px;
            text-align: center;
            border-radius: 0 0 50px 50px;
            margin-bottom: 50px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .hero-badge {
            background-color: #00e676;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 5px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-title {
            font-weight: 700;
            font-size: 2.8rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-weight: 300;
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* --- 4. Exercise Card Design (Layout 3 ส่วน) --- */
        .exercise-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
            border: 1px solid #eee;
            transition: 0.3s;
            min-height: 320px;
            /* ความสูงขั้นต่ำของการ์ด */
        }

        .exercise-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        /* ส่วนที่ 1: วิดีโอ */
        .video-wrapper {
            background: #000;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100%;
        }

        .video-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ส่วนที่ 2: เนื้อหาตรงกลาง */
        .content-section {
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .card-title {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .stats-badges {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .badge-pill-custom {
            background-color: #e3f2fd;
            color: var(--primary-dark);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .desc-text {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* ส่วนที่ 3: กล่องโฟกัสกล้ามเนื้อ (ขวาสุด) */
        .muscle-section {
            background-color: #fcfcfc;
            /* สีพื้นหลังอ่อนๆ */
            border-left: 1px solid #eee;
            /* เส้นแบ่ง */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            height: 100%;
            text-align: center;
        }

        .muscle-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 10px;
            background: var(--accent);
            padding: 2px 10px;
            border-radius: 20px;
        }

        .muscle-img {
            width: 170px;
            height: 200px;
            object-fit: contain;
            margin-bottom: 10px;
            background: #fff;
            padding: 5px;
            border-radius: 10%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .muscle-list {
            font-size: 0.9rem;
            color: #666;
            font-weight: 400;
            line-height: 1.4;
        }

        /* ปุ่มเริ่มต้น */
        .btn-start {
            background-color: var(--accent);
            color: var(--primary-dark);
            border: none;
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 700;
            font-size: 1rem;
            width: fit-content;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);
            margin-top: auto;
            /* ดันปุ่มไปล่างสุด */
        }

        .btn-start:hover {
            background-color: #e0a800;
            color: var(--primary-dark);
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Section Header */
        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 40px 0 30px;
        }

        .section-header h3 {
            font-weight: 700;
            color: var(--primary-dark);
            margin: 0;
            font-size: 1.8rem;
        }

        .section-line {
            flex-grow: 1;
            height: 2px;
            background: #e0e0e0;
        }

        /* Responsive มือถือ */
        @media (max-width: 991px) {
            .video-wrapper {
                height: 250px;
            }

            .muscle-section {
                border-left: none;
                border-top: 1px solid #eee;
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
            }

            .muscle-img {
                margin-right: 15px;
                margin-bottom: 0;
            }

            .muscle-label {
                display: none;
            }

            /* ซ่อนป้ายบนมือถือเพื่อประหยัดที่ */
        }

        /* Footer & Back to Top */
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
                    <li class="nav-item dropdown active"> <a class="nav-link dropdown-toggle" href="Program.php"
                            id="navbarDropdown" data-toggle="dropdown"><i class="fas fa-dumbbell"></i>
                            โปรแกรมออกกำลังกาย</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">Easy (ง่าย)</a></li>
                            <li><a class="dropdown-item" href="medium.php">Medium (ปานกลาง)</a></li>
                            <li><a class="dropdown-item" href="hard.php">Hard (ยาก)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="Menu.php"><i class="fas fa-utensils"></i>
                            เมนูอาหาร</a></li>
                    <li class="nav-item"><a class="nav-link" href="Contact.php"><i class="fas fa-address-book"></i>
                            ติดต่อ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section" data-aos="fade-down" data-aos-duration="1000">
        <div class="container">
            <span class="hero-badge">BEGINNER LEVEL</span>
            <h1 class="hero-title">Easy Workout Program</h1>
            <p class="hero-subtitle">เริ่มต้นสร้างสุขภาพที่ดีง่ายๆ ด้วยท่าออกกำลังกายพื้นฐาน<br>ที่ไม่ต้องใช้อุปกรณ์
                ลดแรงกระแทก เหมาะสำหรับทุกคน</p>
        </div>
    </header>

    <div class="container">

        <div class="section-header" data-aos="fade-right">
            <h3><i class="fas fa-child-reaching" style="color: #243B53;"></i> ท่าส่วนบน (Upper Body)</h3>
            <div class="section-line"></div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/1.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>

                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">1. วิดพื้นพิงกำแพง (Wall Push-Up)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 2-3 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 10-15 ครั้ง</span>
                        </div>
                        <p class="desc-text">
                            ท่าเริ่มต้นที่ดีที่สุดสำหรับคนหัดวิดพื้น <br>ช่วยเสริมสร้างกล้ามเนื้อแขน หน้าอก <br>และหัวไหล่ในระดับพื้นฐาน โดยลดแรงกดที่ข้อมือ
                        </p>
                        <a href="Video/1.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy1.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">อก, ไหล่<br>หลังแขน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/2.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">2. หมุนแขนเป็นวง (Arm Circle)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 2-3 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-clock"></i> 30 วินาที</span>
                        </div>
                        <p class="desc-text">เพิ่มความยืดหยุ่นของกล้ามเนื้อหัวไหล่และ<br>กระตุ้นการไหลเวียนโลหิต
                            สามารถทำได้ทุกที่ <br>ช่วยลดอาการไหล่ติด</p>
                        <a href="Video/2.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy2.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">หัวไหล่<br>ข้อต่อ</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/3.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">3. ดันไหล่นั่ง (Seated Press)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-4 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 15-20 ครั้ง</span>
                        </div>
                        <p class="desc-text">ฝึกกล้ามเนื้อหัวไหล่โดยเน้นการควบคุมท่าทางและการทรงตัว (ไม่ต้องใช้น้ำหนัก)
                            ช่วยให้ไหล่แข็งแรง</p>
                        <a href="Video/3.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy3.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">หัวไหล่<br>แกนกลาง</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-header" data-aos="fade-right">
            <h3><i class="fas fa-running" style="color: #243B53;"></i> ท่าส่วนล่าง (Lower Body)</h3>
            <div class="section-line"></div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/4.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">4. ย่อตัว (Squat)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-4 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 10-15 ครั้ง</span>
                        </div>
                        <p class="desc-text">เสริมสร้างกล้ามเนื้อต้นขา สะโพก และแกนกลาง<br>ลำตัว
                            เพิ่มความแข็งแรงของช่วงล่าง และระบบ<br>เผาผลาญไขมัน</p>
                        <a href="Video/4.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy4.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">ต้นขา<br>สะโพก</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/5.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">5. ยกขาด้านข้าง (Side Leg Raise)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-4 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 12-15
                                ครั้ง/ข้าง</span>
                        </div>
                        <p class="desc-text">กระชับกล้ามเนื้อต้นขาด้านข้าง และสะโพก <br>ช่วยปรับรูปทรงช่วงขาให้ดูเรียวกระชับ
                        </p>
                        <a href="Video/5.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy5.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">สะโพกด้านข้าง<br>ต้นขา</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/6.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">6. เขย่งปลายเท้า (Calf Raise)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-4 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 15-20 ครั้ง</span>
                        </div>
                        <p class="desc-text">เสริมสร้างกล้ามเนื้อน่องให้แข็งแรง และรูปทรงสวยงาม ช่วยการทรงตัวให้ดีขึ้น
                            ลดความเสี่ยงตะคริว</p>
                        <a href="Video/6.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy6.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">น่อง</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-header" data-aos="fade-right">
            <h3><i class="fas fa-heartbeat" style="color: #243B53;"></i> ท่าทั้งตัว (Full Body)</h3>
            <div class="section-line"></div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/7.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">7. เดินย่ำอยู่กับที่ (Marching)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-clock"></i> 45-60 วินาที</span>
                            <span class="badge-pill-custom"><i class="fas fa-fire"></i> เผาผลาญต่อเนื่อง</span>
                        </div>
                        <p class="desc-text">ช่วยกระตุ้นระบบไหลเวียนโลหิต และหัวใจ เป็นการ Cardio
                            แบบแรงกระแทกต่ำที่ทำได้ง่ายๆ <br>ในห้องนอน</p>
                        <a href="Video/7.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy7.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">หัวใจ, ขา</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/8.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">8. เบอร์พีแบบง่าย (Modified Burpee)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-5 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-sort-numeric-up"></i> 8-10 ครั้ง</span>
                        </div>
                        <p class="desc-text">ฝึกการเคลื่อนไหวของร่างกายทุกส่วนพร้อมกัน <br>ลดแรงกระแทกจากการกระโดด
                            แต่ยังคงได้<br>เผาผลาญไขมันอย่างเต็มที่</p>
                        <a href="Video/8.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy8.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">ทั้งตัว<br>(อก, แขน, ขา)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="exercise-card" data-aos="fade-up">
            <div class="row no-gutters h-100">
                <div class="col-lg-6 col-md-12">
                    <div class="video-wrapper">
                        <video controls muted loop>
                            <source src="Video/9.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="content-section">
                        <h4 class="card-title">9. ยกแขนสลับขา (Bird Dog)</h4>
                        <div class="stats-badges">
                            <span class="badge-pill-custom"><i class="fas fa-redo"></i> 3-4 เซต</span>
                            <span class="badge-pill-custom"><i class="fas fa-clock"></i> ค้าง 5-10 วินาที</span>
                        </div>
                        <p class="desc-text">สุดยอดท่าแก้ปวดหลัง เสริมสร้างกล้ามเนื้อแกนกลางลำตัว (Core) และการทรงตัว
                            ช่วยให้บุคลิกภาพดี และหลังแข็งแรง</p>
                        <a href="Video/9.mp4" class="btn-start"><i class="fas fa-play"></i> เริ่มต้นฝึก</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="muscle-section">
                        <span class="muscle-label">โฟกัสกล้ามเนื้อ</span>
                        <img src="image/easy9.png" alt="Muscle" class="muscle-img">
                        <span class="muscle-list">หลัง, ท้อง, ก้น</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <footer class="footer-custom">
        <div class="container">
            <div class="row py-5">
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">ติดตาม FitTrack ได้ที่</h5>
                    <ul class="list-unstyled footer-social mt-3">
                        <li>
                            <a href="#"><img src="icon/facebook.png" class="footer-icon-img" alt="Facebook"> FitTrack
                                Official</a>
                        </li>
                        <li>
                            <a href="#"><img src="icon/instagram.png" class="footer-icon-img" alt="Instagram">
                                fittrack_official</a>
                        </li>
                        <li>
                            <a href="#"><img src="icon/tiktok.png" class="footer-icon-img" alt="TikTok"> FitTrack
                                TikTok</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">ติดต่อเรา</h5>
                    <ul class="list-unstyled footer-contact mt-3">
                        <li><img src="icon/google-maps.png" class="footer-icon-img"> กรุงเทพมหานคร, ประเทศไทย</li>
                        <li><img src="icon/telephone-call.png" class="footer-icon-img"> 08-1234-5678</li>
                        <li><img src="icon/envelope.png" class="footer-icon-img"> contact@fittrack</li>
                        <li><img src="icon/line.png" class="footer-icon-img"> @fittrack</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <img src="image/New logo.png" alt="FitTrack Logo" class="footer-logo">
                    <p class="copyright-text">© 2026 FitTrack</p>
                    <a href="#" class="back-to-top"><i class="fas fa-chevron-up"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init AOS Animation
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Back to Top Script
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