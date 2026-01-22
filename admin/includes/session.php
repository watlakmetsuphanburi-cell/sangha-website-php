<?php
/**
 * Admin Session Management
 */
session_start();

// ตรวจสอบว่ามีการ Login หรือไม่
function checkLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}

// ฟังก์ชันสำหรับแจ้งเตือน
function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] == 'success' ? 'bg-green-100 text-green-800 border-green-500' : 'bg-red-100 text-red-800 border-red-500';
        echo '<div class="p-4 mb-4 border-l-4 ' . $type . '">' . $_SESSION['flash_message'] . '</div>';
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
    }
}
?>
