<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

include('connectDB.php');

$name             = trim($_POST['name'] ?? '');
$username         = trim($_POST['username'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// บังคับสิทธิ์เป็นสมาชิกเท่านั้น
$level = 'member';

// ตรวจสอบความครบถ้วนและรูปแบบข้อมูล
if ($name === '' || $username === '' || $password === '') {
    echo "<script>
            alert('กรุณากรอกข้อมูลให้ครบถ้วน');
            window.history.back();
          </script>";
    exit();
}

if (!preg_match('/^[a-zA-Z0-9_]{4,50}$/', $username)) {
    echo "<script>
            alert('ชื่อผู้ใช้ต้องเป็นภาษาอังกฤษ ตัวเลข หรือ _ ความยาว 4-50 ตัวอักษร');
            window.history.back();
          </script>";
    exit();
}

if (strlen($password) < 6) {
    echo "<script>
            alert('รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร');
            window.history.back();
          </script>";
    exit();
}

if ($password !== $confirm_password) {
    echo "<script>
            alert('รหัสผ่านไม่ตรงกัน');
            window.history.back();
          </script>";
    exit();
}

// ตรวจสอบว่ามีชื่อผู้ใช้นี้ในระบบแล้วหรือยัง
$stmtCheck = mysqli_prepare($conn, "SELECT ID FROM user WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmtCheck, "s", $username);
mysqli_stmt_execute($stmtCheck);
mysqli_stmt_store_result($stmtCheck);

if (mysqli_stmt_num_rows($stmtCheck) > 0) {
    mysqli_stmt_close($stmtCheck);
    mysqli_close($conn);
    echo "<script>
            alert('ชื่อผู้ใช้นี้ถูกใช้งานแล้ว กรุณาใช้ชื่ออื่น');
            window.history.back();
          </script>";
    exit();
}
mysqli_stmt_close($stmtCheck);

// เข้ารหัสรหัสผ่านด้วย password_hash (Bcrypt)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// บันทึกข้อมูลสมาชิกใหม่ด้วย Prepared Statement
$stmtInsert = mysqli_prepare($conn, "INSERT INTO user (username, password, name, level) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmtInsert, "ssss", $username, $hashedPassword, $name, $level);
$result = mysqli_stmt_execute($stmtInsert);

mysqli_stmt_close($stmtInsert);
mysqli_close($conn);

if ($result) {
    echo "<script>
            alert('สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ');
            window.location = 'login.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการสมัครสมาชิก กรุณาลองใหม่อีกครั้ง');
            window.history.back();
          </script>";
}
exit();
?>