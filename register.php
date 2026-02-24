<?php
session_start();
require_once 'db.php'; // ไฟล์เชื่อมต่อฐานข้อมูลของคุณ

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if (empty($user) || empty($email) || empty($pass)) {
        $error_msg = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    } elseif ($pass != $confirm_pass) {
        $error_msg = "รหัสผ่านไม่ตรงกัน";
    } else {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $check_email = "SELECT id FROM users WHERE email = '$email'";
        $result = $conn->query($check_email);

        if ($result->num_rows > 0) {
            $error_msg = "อีเมลนี้ถูกใช้งานแล้ว!";
        } else {
            $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashed_password')";
            if ($conn->query($sql) === TRUE) {
                $success_msg = "สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ";
            } else {
                $error_msg = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - FitTrack</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f8f9fa; padding-top: 80px; }
        
        /* --- Navbar Styles --- */
        .navbar-custom { background-color: #243B53 !important; min-height: 70px; padding: 10px 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .logo-custom { height: 90px; width: auto; position: absolute; top: 50%; transform: translateY(-50%); filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3)); transition: all 0.3s ease; z-index: 1000; }
        .logo-custom:hover { transform: translateY(-50%) scale(1.1); }
        .navbar-nav.main-menu { margin-left: 130px; }
        .navbar-nav .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; padding: 10px 20px !important; border-radius: 50px; transition: all 0.3s ease; margin: 0 5px; }
        .navbar-nav .nav-link:hover, .navbar-nav .nav-item.active .nav-link { background-color: #ffc107; color: #243B53 !important; transform: translateY(-5px); box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4); }
        .dropdown-menu { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); margin-top: 15px !important; padding: 10px; }
        .dropdown-item { border-radius: 10px; padding: 10px 15px; transition: all 0.2s; color: #555; }
        .dropdown-item:hover { background-color: #e3f2fd; color: #243B53; padding-left: 20px; }

        /* --- Auth Box Styles --- */
        .auth-box { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 500px; margin: 60px auto; border: 1px solid #f0f0f0; }
        .btn-custom { background-color: #243B53; color: #ffc107; font-weight: 600; border-radius: 50px; transition: 0.3s; }
        .btn-custom:hover { background-color: #ffc107; color: #243B53; transform: translateY(-2px); }

        /* --- Footer Styles --- */
        .footer-custom { background-color: #243B53; color: #ffffff; margin-top: 50px; border-top: 5px solid #ffc107; padding-top: 40px; }
        .footer-title { font-weight: 600; color: #ffc107; margin-bottom: 20px; }
        .footer-icon-img { width: 24px; height: 24px; object-fit: contain; margin-right: 10px; vertical-align: middle; }
        .footer-social li, .footer-contact li { margin-bottom: 12px; display: flex; align-items: center; }
        .footer-logo { max-height: 80px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.2)); }
        .footer-social a { color: rgba(255,255,255,0.8); text-decoration: none; transition: 0.3s; }
        .footer-social a:hover { color: #ffc107; padding-left: 5px; }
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
        
        @media (max-width: 991px) { .logo-custom { height: 70px; position: static; transform: none; } .navbar-nav.main-menu { margin-left: 0; } }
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
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> หน้าแรก</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" data-toggle="dropdown"><i class="fas fa-dumbbell"></i> โปรแกรมออกกำลังกาย</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="easy.php">Easy (ระดับเริ่มต้น)</a></li>
                            <li><a class="dropdown-item" href="medium.php">Medium (ระดับกลาง)</a></li>
                            <li><a class="dropdown-item" href="hard.php">Hard (ระดับสูง)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="Menu.php"><i class="fas fa-utensils"></i> เมนูอาหาร</a></li>
                    <li class="nav-item"><a class="nav-link" href="Contact.php"><i class="fas fa-address-book"></i> ติดต่อเรา</a></li>
                </ul>

                <ul class="navbar-nav ml-auto align-items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item mr-3">
                            <span class="text-white" style="font-weight: 500;"><i class="fas fa-user-circle text-warning mr-1"></i> สวัสดี, <?php echo $_SESSION['username']; ?></span>
                        </li>
                        <li class="nav-item">
                            <a href="logout.php" class="btn btn-outline-light rounded-pill px-4 btn-sm" style="font-weight: 600;">ออกจากระบบ</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="login.php" class="nav-link text-white mr-2" style="font-weight: 500;">เข้าสู่ระบบ</a>
                        </li>
                        <li class="nav-item">
                            <a href="register.php" class="btn rounded-pill px-4" style="background-color: #ffc107; color: #243B53; font-weight: 600; box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);">สมัครสมาชิก</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="auth-box" data-aos="zoom-in">
            <div class="text-center mb-4">
                <h2 style="color: #243B53; font-weight: 700;">สร้างบัญชี FitTrack</h2>
                <p class="text-muted">เริ่มต้นดูแลสุขภาพกับเราตั้งแต่วันนี้</p>
            </div>

            <?php if($error_msg != "") { echo "<div class='alert alert-danger'>$error_msg</div>"; } ?>
            <?php if($success_msg != "") { echo "<div class='alert alert-success'>$success_msg <a href='login.php' class='alert-link'>เข้าสู่ระบบที่นี่</a></div>"; } ?>

            <form action="register.php" method="POST">
                <div class="form-group">
                    <label>ชื่อผู้ใช้ (Username)</label>
                    <input type="text" name="username" class="form-control rounded-pill px-3" required>
                </div>
                <div class="form-group">
                    <label>อีเมล (Email)</label>
                    <input type="email" name="email" class="form-control rounded-pill px-3" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน (Password)</label>
                    <input type="password" name="password" class="form-control rounded-pill px-3" required>
                </div>
                <div class="form-group">
                    <label>ยืนยันรหัสผ่าน</label>
                    <input type="password" name="confirm_password" class="form-control rounded-pill px-3" required>
                </div>
                <button type="submit" class="btn btn-custom btn-block mt-4 py-2">สมัครสมาชิก</button>
            </form>
            <div class="text-center mt-3">
                <span class="text-muted">มีบัญชีอยู่แล้ว?</span> <a href="login.php" style="color: #243B53; font-weight: 600;">เข้าสู่ระบบ</a>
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
                    <a href="#" class="back-to-top"><i class="fas fa-chevron-up"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 800, once: true }); </script>
</body>
</html>