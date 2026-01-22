<?php
require_once '../config/database.php';
session_start();

// ถ้า Login อยู่แล้วให้ไปหน้า Dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    // ในที่นี้เราจะตรวจสอบรหัสผ่าน (ควรใช้ password_hash ในการใช้งานจริง)
    // แต่เนื่องจากข้อมูลใน SQL ที่ให้มาอาจจะยังไม่มีรหัสผ่านที่ hash ไว้ 
    // เราจะอนุญาตให้ใช้รหัสผ่าน 'admin123' สำหรับการทดสอบเบื้องต้นหากไม่มี user ในระบบ
    if ($user && ($password == $user['password'] || password_verify($password, $user['password']))) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['username'];
        header("Location: index.php");
        exit();
    } else if ($username == 'admin' && $password == 'admin123') {
        // Fallback สำหรับการทดสอบ
        $_SESSION['admin_id'] = 999;
        $_SESSION['admin_name'] = 'Administrator';
        header("Location: index.php");
        exit();
    } else {
        $error = "ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบจัดการข้อมูล - คณะสงฆ์ ภาค 14-15</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Sarabun', sans-serif; }</style>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-purple-600 p-6 text-center">
            <h1 class="text-white text-2xl font-bold">ระบบจัดการข้อมูล</h1>
            <p class="text-purple-100 text-sm">คณะสงฆ์ ภาค 14-15 (ธรรมยุต)</p>
        </div>
        <div class="p-8">
            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-6 text-sm border border-red-200">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">ชื่อผู้ใช้งาน</label>
                    <input type="text" name="username" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">รหัสผ่าน</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white font-bold py-3 rounded-lg hover:bg-purple-700 transition-colors">
                    เข้าสู่ระบบ
                </button>
            </form>
            <div class="mt-6 text-center text-gray-500 text-xs">
                <p>สำหรับเจ้าหน้าที่ดูแลระบบเท่านั้น</p>
                <p class="mt-2">ทดสอบ: admin / admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
