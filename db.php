<?php
$servername = "localhost";
$username = "root"; // ชื่อผู้ใช้เริ่มต้นของ XAMPP
$password = "";     // รหัสผ่านเริ่มต้นของ XAMPP คือค่าว่าง
$dbname = "fittrack_db"; // ชื่อฐานข้อมูลที่เราเพิ่งสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}
?>