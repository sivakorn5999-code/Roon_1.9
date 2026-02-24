<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - เมนูอาหารเพื่อสุขภาพ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    /* --- 1. Global Settings --- */
    :root {
        --primary-dark: #243B53;
        --primary-light: #486581;
        --accent: #ffc107;
        --text-dark: #102a43;
        --bg-color: #f8f9fa;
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
        background-color: var(--primary-dark) !important;
        min-height: 70px;
        padding: 10px 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1030;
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
        transition: all 0.3s ease;
        margin: 0 5px;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-item.active .nav-link {
        background-color: var(--accent);
        color: var(--primary-dark) !important;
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
        color: var(--primary-dark);
        padding-left: 20px;
    }

    /* --- 3. Header Banner --- */
    .schedule-hero {
        background-color: #fff;
        padding: 60px 20px;
        text-align: center;
        border-bottom: 1px solid #eee;
        margin-bottom: 50px;
        border-radius: 0 0 50px 50px
        
    }

    .schedule-title {
        color: var(--primary-dark);
        font-weight: 700;
        font-size: 2.8rem;
        margin-bottom: 15px;
    }

    .schedule-title span {
        color: var(--accent);
    }

    .schedule-subtitle {
        color: #666;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* --- 4. ดีไซน์เนื้อหาแบบใหม่ --- */
    .food-row {
        background-color: #fff;
        border-radius: 25px; /* ขอบมนมากขึ้น */
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08); /* เพิ่มเงาให้ลึกและชัดขึ้น */
        margin-bottom: 30px; 
        border: 1px solid #eaeaea; 
        transition: 0.4s ease;
        display: flex; /* ช่วยให้ความสูงของคอลัมน์ด้านในยืดเท่ากัน */
        min-height: 350px; /* กำหนดให้ทุกการ์ดสูงเท่ากันอย่างน้อย 350px */
    }

    .food-row:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15); /* เงาเด่นขึ้นตอนโฮเวอร์ */
    }

    .food-img-col {
        padding: 0;
        position: relative;
        border-right: 1px solid #e0e0e0; /* เส้นกั้นรูปภาพกับตัวหนังสือ */
    }
    
    /* เส้นกรอบรูปภาพด้านในบางๆ */
    .food-img-col::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        border: 2px solid rgba(0,0,0,0.03); 
        pointer-events: none;
    }

    .food-img {
        width: 100%;
        height: 100%;
        min-height: 350px; /* ให้รูปภาพสูงเท่ากับการ์ดเสมอ */
        object-fit: cover;
    }

    .food-content-col {
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .food-badge {
        background-color: #e3f2fd;
        color: var(--primary-dark);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        width: fit-content;
        margin-bottom: 15px;
    }

    .food-badge-cal {
        background-color: var(--accent);
    }

    .food-title {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 1.6rem;
        margin-bottom: 10px;
    }

    .food-desc {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .nutrition-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 0;
    }

    .nutri-card {
        background-color: #f8f9fa;
        padding: 10px 5px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #eee;
    }

    .nutri-card span {
        display: block;
    }

    .nutri-value {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 1.1rem;
    }

    .nutri-label {
        font-size: 0.85rem;
        color: #777;
    }

    .time-section {
        text-align: center;
        margin: 60px 0 40px;
        position: relative;
    }

    .time-section h3 {
        display: inline-block;
        background-color: var(--bg-color);
        padding: 0 20px;
        color: var(--primary-dark);
        font-weight: 700;
        position: relative;
        z-index: 2;
    }

    .time-section::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #ddd;
        z-index: 1;
    }

    /* --- 5. Footer Design --- */
    .footer-custom {
        background-color: var(--primary-dark);
        color: #ffffff;
        margin-top: 50px;
        border-top: 5px solid var(--accent);
        padding-top: 40px;
    }

    .footer-title {
        font-weight: 600;
        color: var(--accent);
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
        color: var(--accent);
        padding-left: 5px;
    }

    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: var(--accent);
        color: var(--primary-dark);
        width: 50px;
        height: 50px;
        line-height: 50px;
        text-align: center;
        border-radius: 10px;
        transition: 0.3s;
        z-index: 2000;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        display: none;
    }

    .back-to-top:hover {
        transform: translateY(-5px);
        background-color: #fff;
    }

    /* Responsive ปรับแก้เส้นกรอบบนมือถือ */
    @media (max-width: 991px) {
        .logo-custom { height: 70px; position: static; transform: none; }
        .navbar-nav { margin-left: 0; }
        .food-row { flex-direction: column; min-height: auto; }
        .food-img-col { border-right: none; border-bottom: 1px solid #e0e0e0; }
        .food-img { min-height: 250px; }
        .food-content-col { padding: 30px; }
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
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="Program.php" id="navbarDropdown"
                            data-toggle="dropdown"><i class="fas fa-dumbbell"></i> โปรแกรมออกกำลังกาย</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">Easy (ง่าย)</a></li>
                            <li><a class="dropdown-item" href="medium.php">Medium (ปานกลาง)</a></li>
                            <li><a class="dropdown-item" href="hard.php">Hard (ยาก)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item active"><a class="nav-link" href="Schedule.php"><i class="fas fa-utensils"></i>
                            เมนูอาหาร</a></li>
                    <li class="nav-item"><a class="nav-link" href="Contact.php"><i class="fas fa-address-book"></i>
                            ติดต่อเรา</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="schedule-hero" data-aos="fade-down">
        <div class="container">
            <h1 class="schedule-title">Good <span>Quality</span> Food</h1>
            <p class="schedule-subtitle">เปลี่ยนหุ่นสวยด้วยการทานอาหารอย่างเป็นเวลา <br>
                คัดสรรเมนูคลีนแสนอร่อยที่ช่วยให้คุณบรรลุเป้าหมายได้อย่างไม่น่าเบื่อ</p>
        </div>
    </header>

    <div class="container">

        <div class="time-section" data-aos="zoom-in">
            <h3><i class="fas fa-sun text-warning mr-2"></i> มื้อหลัก (Main Course)</h3>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/ไข่เบเนดิกซ์กับอะโวคาโด.jpg" alt="ไข่เบเนดิกซ์กับอะโวคาโด" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge"style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า </span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 450 Kcal</span>
                </div>
                <h3 class="food-title">ไข่เบเนดิกซ์กับอะโวคาโด</h3>
                <p class="food-desc">มีโปรตีนจากไข่และไขมันดีจากอะโวคาโด ซึ่งช่วยให้ร่างกายได้รับพลังงานและสารอาหารที่จำเป็นสำหรับการเริ่มต้นวันอย่างมีประสิทธิภาพ</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">20 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">28 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">22 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/สลัดทูน่าธัญพืช.jpg" alt="สลัดทูน่า" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge"style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า / กลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 300 Kcal</span>
                </div>
                <h3 class="food-title">สลัดทูน่าธัญพืช</h3>
                <p class="food-desc">ทูน่าในน้ำแร่คลุกเคล้ากับธัญพืชหลากหลายชนิด ทั้งถั่วแดง ลูกเดือย และข้าวโพดหวาน ให้กากใยสูง ทำให้อิ่มนานและลดความอยากอาหารระหว่างวัน</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">28 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">30 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">8 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/ข้าวต้มไรซ์เบอร์รี่แซลมอน.jpg" alt="ข้าวต้มไรซ์เบอร์รี่แซลมอน" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge"style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า / มื้อเย็น </span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 300 Kcal</span>
                </div>
                <h3 class="food-title">ข้าวต้มไรซ์เบอร์รี่แซลมอน </h3>
                <p class="food-desc">เมนูนี้มีประโยชน์เพราะข้าวไรซ์เบอร์รี่มีสารต้านอนุมูลอิสระและใยอาหาร ช่วยส่งเสริมสุขภาพระบบย่อยอาหาร ส่วนปลาแซลมอนให้โปรตีนและไขมันดีที่ช่วยบำรุงสมองและระบบไหลเวียนโลหิต ช่วยให้ร่างกายได้รับสารอาหารโดยไม่ทำให้รู้สึกหนักท้อง </p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">22 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">38 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">9 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/ข้าวผัดบาร์เลย์ถั่วแดงและควีนัว.jpg" alt="อกไก่ย่าง" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge"style="background-color: #e8f5e9; color:#2e7d32;">มื้อกลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 350 Kcal</span>
                </div>
                <h3 class="food-title">ข้าวผัดบาร์เลย์ถั่วแดงและควีนัว </h3>
                <p class="food-desc">เมนูนี้มีคุณค่าทางโภชนาการสูง เนื่องจากบาร์เลย์และควีนัวเป็นธัญพืชที่ให้คาร์โบไฮเดรตเชิงซ้อนและใยอาหาร ส่วนถั่วแดงเป็นแหล่งโปรตีนจากพืช ช่วยเสริมสร้างกล้ามเนื้อและช่วยให้อิ่มนาน </p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">16 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">48 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">9 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/อกไก่ย่างสมุนไพร ข้าวไรซ์เบอร์รี่.jpg" alt="อกไก่ย่าง" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge"style="background-color: #e8f5e9; color:#2e7d32;">มื้อกลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 350 Kcal</span>
                </div>
                <h3 class="food-title">อกไก่ย่างสมุนไพร ข้าวไรซ์เบอร์รี่</h3>
                <p class="food-desc">อกไก่หมักสมุนไพรย่างจนหอมกรุ่น เสิร์ฟพร้อมผักลวกนานาชนิดและข้าวไรซ์เบอร์รี่ อิ่มอร่อยอยู่ท้อง ให้โปรตีนสูง เหมาะสำหรับการสร้างกล้ามเนื้อ</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">32 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">40 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">5 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/สลัดแซลมอนรมควัน น้ำสลัดงาญี่ปุ่น.jpeg" alt="สลัดแซลมอน" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;" >มื้อเย็น</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 350 Kcal</span>
                </div>
                <h3 class="food-title">สลัดแซลมอนรมควัน น้ำสลัดงาญี่ปุ่น</h3>
                <p class="food-desc">เมนูมื้อเย็นเบาๆ แต่ได้สารอาหารครบถ้วน ผักสลัดสดกรอบ ท็อปด้วยแซลมอนรมควัน อุดมไปด้วย Omega-3 ไขมันดีจากปลาที่ช่วยบำรุงสมองและหัวใจ</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">25 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">15 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">18 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>


        <div class="time-section" data-aos="zoom-in">
            <h3><i class="fas fa-coffee text-warning mr-2"></i> ของว่างและเครื่องดื่ม (Snacks & Drinks)</h3>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/กราโนลา.jpg" alt="กราโนลา ใส่โยเกิ์ตหรือนมสด" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 250 Kcal</span>
                </div>
                <h3 class="food-title">กราโนลา ใส่โยเกิ์ตหรือนมสด</h3>
                <p class="food-desc">ซีเรียลอบกรอบที่ทำจากข้าวโอ๊ต ถั่ว เมล็ดพืช และมักมีน้ำผึ้งหรือไซรัปผสม <br>ทำให้รสชาติหวาน กรอบ กินคู่กับนมหรือโยเกิร์ต</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">6 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">35 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">12 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/นมจืด.jpg" alt="นมจืด" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 160 Kcal</span>
                </div>
                <h3 class="food-title">นมจืด</h3>
                <p class="food-desc">นมวัวให้โปรตีน แคลเซียม และวิตามินหลายชนิด เหมาะกับทั้งเด็กและวัยรุ่นที่กำลังโต</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">7 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">11 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">7 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/โอนิกิริ.jpg" alt="โอนิกิริ" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อกลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 220 Kcal</span>
                </div>
                <h3 class="food-title">โอนิกิริ (ข้าวปั้นญี่ปุ่น) </h3>
                <p class="food-desc">จัดเป็นอาหารรองท้องได้ดี เพราะทั้งสะดวก พกพาง่าย และอยู่ท้อง <br>ลองเลือกเป็นไส้ปลาแซลมอน ก็จะได้สารอาหาร โอเมกาสาม และโปรตีนที่ดีจากปลาด้วย</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">7 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">35 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">1 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/ถั่วเปลือกแข็งอบแห้ง.jpg" alt="ถั่วเปลือกแข็งอบแห้ง" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">ช่วงบ่าย/ก่อนออกกำลังกาย</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 160 Kcal</span>
                </div>
                <h3 class="food-title">ถั่วเปลือกแข็งอบแห้ง</h3>
                <p class="food-desc">กลุ่มถั่วอย่างอัลมอนด์ เม็ดมะม่วงหิมพานต์ วอลนัท พิสตาชิโอ ฯลฯ <br>ที่นำมาอบโดยไม่ทอด ถือเป็นของว่างสุขภาพ แต่พลังงานค่อนข้างสูง</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">6 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">7 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">16 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/น้ำผึ้งมะนาว.jpg" alt="น้ำผึ้งมะนาว" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">ช่วงบ่าย/ก่อนออกกำลังกาย</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 70 Kcal</span>
                </div>
                <h3 class="food-title">น้ำผึ้งมะนาว</h3>
                <p class="food-desc"> เครื่องดื่มที่ผสมน้ำผึ้งกับน้ำมะนาวและน้ำเปล่า รสชาติหวานอมเปรี้ยว ดื่มสดชื่น <br>บางคนชอบดื่มตอนเช้าหรือก่อนนอน</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">0 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">18 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/น้ำเปล่า.jpg" alt="น้ำเปล่า/น้ำแร่ธรรมชาติ" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">ทุกเวลา</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 0 Kcal</span>
                </div>
                <h3 class="food-title">น้ำเปล่า/น้ำแร่ธรรมชาติ</h3>
                <p class="food-desc"> น้ำสะอาดที่ผ่านการกรองหรือฆ่าเชื้อ ไม่มีพลังงาน ไม่มีน้ำตาล ไม่มีไขมัน</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">0 g</span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="time-section" data-aos="zoom-in">
            <h3><i class="fas fa-apple-alt text-warning mr-2"></i> ผักและผลไม้ (Vegetables & fruit)</h3>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/อะโวคาโด.jpg" alt="อะโวคาโด" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า/กลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 300 Kcal</span>
                </div>
                <h3 class="food-title">อะโวคาโด </h3>
                <p class="food-desc"> เป็นผลไม้ที่ขึ้นชื่อเรื่อง “ไขมันดี” เนื้อเนียน มันธรรมชาติ นิยมกินสด ใส่สลัด ปั่นสมูทตี้<br> หรือทาบนขนมปังโฮลวีต</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">2 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">8 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">28 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/สตรอว์เบอรี่.jpg" alt="สตรอว์เบอรี่" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า/กลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 100 Kcal</span>
                </div>
                <h3 class="food-title">สตรอว์เบอร์รี</h3>
                <p class="food-desc"> ผลไม้ที่ได้รับความนิยมอย่างมากคือสตรอว์เบอร์รีรสหวาน และมีคุณค่าทางโภชนาการสูง<br>เช่นเดียวกับความอร่อย เพียงแค่สตรอว์เบอร์รีสีแดงสดหนึ่งถ้วยก็มีวิตามินซีเกือบครบตามที่ร่างกายต้องการต่อวัน 
                    จึงเป็นประโยชน์ต่อระบบภูมิคุ้มกันของคุณ</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">0.8 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">8 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0.3 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/แอปเปิ้ล.Jpg" alt="แอปเปิ้ล" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 90 Kcal</span>
                </div>
                <h3 class="food-title">แอปเปิ้ล </h3>
                <p class="food-desc"> แอปเปิลธรรมดาๆ  มีประโยชน์ต่อสุขภาพหลายอย่าง  บรรจุอยู่ในบรรจุภัณฑ์ที่สะดวก<br>และพกพาง่ายตามธรรมชาติ </p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">0.5 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">25 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0.3 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/บรอกโคลี่.Jpg" alt="บรอกโคลี" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 90 Kcal</span>
                </div>
                <h3 class="food-title">บรอกโคลี </h3>
                <p class="food-desc"> เป็นผักตระกูลกะหล่ำ สีเขียวเข้ม นิยมกินแบบลวก นึ่ง ผัด <br> หรือใส่สลัด ถือเป็นผักที่แคลต่ำแต่สารอาหารแน่นมาก</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">3 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">7 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0.3 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/แครอท.Jpg" alt="แครอท" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า/กลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 40 Kcal</span>
                </div>
                <h3 class="food-title">แครอท</h3>
                <p class="food-desc">แครอทเป็นผักที่ให้พลังงานต่ำ แต่มีสารอาหารสำคัญสูง โดยเฉพาะ เบต้าแคโรทีน <br>ซึ่งร่างกายจะเปลี่ยนเป็นวิตามินเอ ช่วยบำรุงสายตา ผิวพรรณ และเสริมภูมิคุ้มกัน</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">1 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">10 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0.2 g</span>
                        <span class="nutri-label">ไขมัน</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="food-row row mx-0" data-aos="fade-up">
            <div class="col-md-5 food-img-col">
                <img src="Menu/มันเทศ (1).Jpg" alt="มันเทศ" class="food-img">
            </div>
            <div class="col-md-7 food-content-col">
                <div>
                    <span class="food-badge" style="background-color: #e8f5e9; color:#2e7d32;">มื้อเช้า/กลางวัน</span>
                    <span class="food-badge food-badge-cal"><i class="fas fa-fire-alt"></i> 85 Kcal</span>
                </div>
                <h3 class="food-title">มันเทศ</h3>
                <p class="food-desc"> มันเทศเป็นแหล่งคาร์โบไฮเดรตเชิงซ้อน (ดีต่อร่างกายมากกว่าขนมหวาน) <br>ให้พลังงานแบบค่อย ๆ ปล่อย ไม่ทำให้น้ำตาลพุ่งเร็วเกินไป</p>
                <div class="nutrition-grid">
                    <div class="nutri-card">
                        <span class="nutri-value">2 g </span>
                        <span class="nutri-label">โปรตีน</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">20 g</span>
                        <span class="nutri-label">คาร์โบไฮเดรต</span>
                    </div>
                    <div class="nutri-card">
                        <span class="nutri-value">0.1 g</span>
                        <span class="nutri-label">ไขมัน</span>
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
                        <li><a href="#"><img src="icon/facebook.png" class="footer-icon-img" alt="Facebook"> FitTrack Official</a></li>
                        <li><a href="#"><img src="icon/instagram.png" class="footer-icon-img" alt="Instagram"> fittrack_official</a></li>
                        <li><a href="#"><img src="icon/tiktok.png" class="footer-icon-img" alt="TikTok"> FitTrack TikTok</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">ติดต่อเรา</h5>
                    <ul class="list-unstyled footer-contact mt-3">
                        <li><img src="icon/google-maps.png" class="footer-icon-img" alt="Address"> กรุงเทพมหานคร, ประเทศไทย</li>
                        <li><img src="icon/telephone-call.png" class="footer-icon-img" alt="Phone"> 08-1234-5678</li>
                        <li><img src="icon/envelope.png" class="footer-icon-img" alt="Email"> contact@fittrack</li>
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
    // Init Animation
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