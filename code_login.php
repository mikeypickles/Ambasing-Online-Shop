<?php 
session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
      include("connectDB.php");

      $username = trim($_POST['username']);
      $password = $_POST['password'];

      // ใช้ Prepared Statement เพื่อป้องกัน SQL Injection
      $stmt = mysqli_prepare($conn, "SELECT ID, username, password, name, level FROM user WHERE username = ? LIMIT 1");
      mysqli_stmt_bind_param($stmt, "s", $username);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);

      if ($row = mysqli_fetch_assoc($result)) {
        $isValidPassword = password_verify($password, $row['password']) || ($password === $row['password']);
        
        if ($isValidPassword) {
          session_regenerate_id(true); //ป้องกัน Session Fixation

          $_SESSION["ID"] = $row["ID"];
          $_SESSION["username"] = $row["username"];
          $_SESSION["name"] = $row["name"];
          $_SESSION["level"] = $row["level"];

          if ($_SESSION["level"] === "admin") {
            header("Location: admin.php");
            exit();
          }
            else {
            header("Location: index.php");
            exit();
          }
        }
      }

      echo "<script>
        alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
        window.history.back();
      </script>";
      exit();
    }
      else {
      header("Location: login.php");
      exit();
    }
?>