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

// 在 clothing 表中插入隨機資料
for ($i = 1; $i <= 100; $i++) {
    // 從 order 表中取得隨機的 A_id 和 NO
    $sqlSelectOrderData = "SELECT A_id, NO FROM `order` ORDER BY RAND() LIMIT 1";
    $resultOrderData = $conn->query($sqlSelectOrderData);

    // 從 stock 表中隨機取得數個資料
    $sqlSelectStock = "SELECT NO, price FROM stock ORDER BY RAND() LIMIT 3"; // 這裡假設取得 3 筆資料，你可以調整數量
    $resultStock = $conn->query($sqlSelectStock);

    if ($resultOrderData->num_rows > 0 && $resultStock->num_rows > 0) {
        $orderData = $resultOrderData->fetch_assoc();
        $A_id = $orderData['A_id'];
        $o_No = $orderData['NO'];

        // 存放 stock 表中的 NO 和對應的 price
        $stockData = array();

        while ($row = $resultStock->fetch_assoc()) {
            $stockData[] = $row;
        }

        // 計算選用的 stock 資料的 price 總和和數量
        $totalPrice = array_sum(array_column($stockData, 'price'));
        $quantity = count($stockData);

        // 使用 order 的 NO 作為 o_NO
        $randomO_NO = $o_No;

        // 插入資料的 SQL 語句
        $sqlInsertClothing = "INSERT INTO clothing (o_NO, NO, price, quantity, A_id) VALUES ('$randomO_NO', '$o_No', '$totalPrice', '$quantity', '$A_id')";

        // 執行 SQL 語句
        if ($conn->query($sqlInsertClothing) !== TRUE) {
            echo "Error inserting record: " . $conn->error;
        }
    } else {
        echo "No records found in order or stock table";
    }
}

// 關閉資料庫連線
$conn->close();
?>
