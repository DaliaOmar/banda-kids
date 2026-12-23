<?php
header('Location: ../admin/admin-login.php');
exit;
session_start();


if(isset($_POST['username'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == "admin" && $pass == "123456"){
        $_SESSION['admin'] = "logged";
        header("Location: dashboard.php");
    } else {
        $error = "خطأ في اسم المستخدم أو كلمة المرور";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<style>
    body{background:#f5f5f5;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh;}
    .box{background:#fff;width:350px;padding:25px;border-radius:12px;box-shadow:0 0 10px #ccc;text-align:center;}
    input{width:100%;padding:12px;margin:10px 0;border:1px solid #ddd;border-radius:6px;}
    button{width:100%;padding:12px;background:#3498db;border:none;color:#fff;border-radius:6px;font-size:16px;cursor:pointer;}
    .error{color:red;margin-top:10px;}
</style>
</head>
<body>

<div class="box">
    <h2>تسجيل دخول المدير</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم">
        <input type="password" name="password" placeholder="كلمة المرور">
        <button>دخول</button>
    </form>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>
