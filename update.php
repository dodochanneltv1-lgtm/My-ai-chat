<?php
// ตั้งรหัสผ่านของคุณเอง เพื่อป้องกันคนอื่นมาแอบเปลี่ยนลิงก์
$secret_pass = "1234"; 

if (isset($_GET['url']) && isset($_GET['pass'])) {
    if ($_GET['pass'] == $secret_pass) {
        // บันทึกลิงก์ใหม่ลงในไฟล์
        file_put_contents('current_link.txt', $_GET['url']);
        echo "อัปเดตลิงก์สำเร็จ!<br>";
        echo "ลิงก์บอทของคุณตอนนี้เชื่อมไปที่: " . $_GET['url'] . "/ai%20chat%20bot/index.php";
    } else {
        echo "รหัสผ่านไม่ถูกต้อง";
    }
} else {
    echo "ข้อมูลไม่ครบถ้วน";
}
?>