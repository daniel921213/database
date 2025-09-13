<?php
$host = 'localhost';
$user = 'shih';
$password = '7111029005';
$account = 'user';

$conn = new mysqli($host,$user,$password,$account);

// 檢查連接是否成功
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 獲取customer表中的ID
$customer_ids = array();
$sql = "SELECT id FROM customer";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $customer_ids[] = $row["id"];
    }
} else {
    echo "0 results";
}

// 生成100條Order表的隨機資料
for ($i = 0; $i < 101; $i++) {
    $order_number = $i;
    $date = date("Y-m-d H:i:s");

    $total_price = rand(10, 1000);
    $a_id = $customer_ids[array_rand($customer_ids)];

    // 插入數據到Order表
    $sql = "INSERT INTO `order` (NO, date, T_price,A_id) VALUES ($order_number, '$date', $total_price, '$a_id')";
    echo $sql;
    $conn->query($sql);
}
echo "資料插入成功";

// 關閉連接
$conn->close();
?>
