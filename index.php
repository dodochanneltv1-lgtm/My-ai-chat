<?php
// อ่านไฟล์ที่เก็บลิงก์ของ Cloudflare
$base_url = trim(file_get_contents('current_link.txt'));

// กำหนดโฟลเดอร์ปลายทาง (เว้นวรรคใน URL ต้องถูกแปลงเป็น %20)
$path = "/ai%20chat%20bot/index.php"; 

if (!empty($base_url)) {
    // พาผู้ใช้วาร์ปไปที่ลิงก์ Cloudflare + Path
    header("Location: " . rtrim($base_url, '/') . $path);
    exit;
} else {
    echo "ขณะนี้ระบบ AI Chat Bot ปิดให้บริการอยู่";
}
?>