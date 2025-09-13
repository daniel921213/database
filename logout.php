<?php
    session_start(); /** 在不同頁面之間保存變數值的機制 */
    unset($_SESSION['userid']); /** 刪除了名為 'userid' 的變數。這表示使用者的登入狀態被清除 */
?>

<script> /** 用於在客戶端執行 */
    sessionStorage.removeItem('userid'); 
    sessionStorage.removeItem('login');
    window.location.href = 'shirt.php'; /** 瀏覽器重定向到 'shirt.php' 頁面 */
</script>