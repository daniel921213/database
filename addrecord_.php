<?php
// 建立資料庫連線
$host = 'localhost';
$user = 'shih';
$password = '7111029005';
$account = 'user';

$conn = new mysqli($host,$user,$password,$account);

// 檢查連線是否成功
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 在 record 表中插入隨機資料
for ($i = 1; $i <= 100; $i++) {
    // 從 order 表中取得隨機的 A_id 和 NO
    $sqlSelectOrderData = "SELECT A_id, NO FROM `order` ORDER BY RAND() LIMIT 1";
    $resultOrderData = $conn->query($sqlSelectOrderData);

    // 從 stock 表中隨機取得數個資料
    $sqlSelectStock = "SELECT NO, type, category FROM stock ORDER BY RAND() LIMIT 1";
    $resultStock = $conn->query($sqlSelectStock);

    if ($resultOrderData->num_rows > 0 && $resultStock->num_rows > 0) {
        $orderData = $resultOrderData->fetch_assoc();
        $A_id = $orderData['A_id'];
        $o_No = $orderData['NO'];

        $stockData = $resultStock->fetch_assoc();
        $NO = $stockData['NO'];
        $type = $stockData['type'];
        $category = $stockData['category'];

        // 隨機生成 quantity
        $quantity = rand(1, 10);

        // 插入資料的 SQL 語句
        $sqlInsertRecord = "INSERT INTO record (A_id, quantity, NO, type, category) VALUES ('$A_id', '$quantity', '$NO', '$type', '$category')";

        // 執行 SQL 語句
        if ($conn->query($sqlInsertRecord) !== TRUE) {
            echo "Error inserting record: " . $conn->error;
        }
    } else {
        echo "No records found in order or stock table";
    }
}

// 關閉資料庫連線
$conn->close();
?>
