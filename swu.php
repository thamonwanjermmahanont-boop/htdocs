<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
<h3>ระบบตรวจสอบสิทธิ์</h3>
<form method="POST">
ชื่อ: <input type="text" name="u" required><br>
ปีเกิด (พ.ศ.): <input type="number" name="y" required><br>
ประเภทกิจกรรม: <input type="select" name="z" required><br>
<input type="submit" value="ตรวจสอบ">
</form>
<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$username = $_POST['u']; // ชื่อผู้ใช้
$birthYear = (int)$_POST['y']; // ปีเกิด (พ.ศ.)
$currentYear = 2569; // ปีปัจจุบัน
$activities = $_POST['z']; // ประเภทกิจกรรม

// ================================
// คำนวณอายุ
// ================================

$age = $currentYear - $birthYear;

// ================================
// แสดงข้อมูลผู้ใช้
// ================================

echo "<h2>ระบบตรวจสอบสิทธิ์เข้าใช้งานเว็บไซต์</h2>";
echo "ชื่อผู้ใช้: " . $username . "<br>";
echo "ปีเกิด: " . $birthYear . "<br>";
echo "ประเภทกิจกรรม: " . $activities . "<br>";
echo "<hr>";

// ================================
// ตรวจสอบความถูกต้องของข้อมูล
// ================================

// TODO:
// 1) ถ้าอายุขั้นต่ำ 20 ปี → Research Conference
// 2) ถ้าอายุขั้นต่ำ 18 ปี → Hackathon
// 3) ถ้าอายุขั้นต่ำ 15 ปี → Workshop Programming
// 4) ถ้าอายุไม่ถึง 15 ปี → ไม่อนุญาตให้เข้าร่วมกิจกรรม

if ($birthYear > $currentYear) {

echo "ตรวจสอบข้อมูลปีเกิดใหม่";

} else if ($age >= 20) {

echo "สถานะ: เข้าร่วมกิจกรรมได้";

} else if ($age >= 18) {

echo "อายุของคุณคือ " . $age . " ปี<br>";
echo "สถานะ: เข้าร่วมกิจกรรมได้";

} else if ($age >= 15) {

echo "อายุของคุณคือ " . $age . " ปี<br>";
echo "สถานะ: เข้าร่วมกิจกรรมได้";

} else if ($age < 15) {

echo "อายุของคุณคือ " . $age . " ปี<br>";
echo "สถานะ: ไม่อนุญาตให้เข้าร่วมกิจกรรม";

} else {

echo "อายุของคุณคือ " . $age . " ปี<br>";
echo "สถานะ: ไม่อนุญาตให้เข้าร่วมกิจกรรม";

}
}
?>
</body>
</html>
?>