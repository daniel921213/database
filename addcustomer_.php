<?php
// 連接到 MySQL 資料庫


$host = 'localhost';
$user = 'shih';
$password = '7111029005';
$account = 'user';

// $link = mysqli_connect($host,$user,$password,$account,$dbname);
$conn = new mysqli($host,$user,$password,$account);

// 檢查連線是否成功
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 生成 100 筆隨機資料並插入資料庫
for ($i = 0; $i < 100; $i++) {
    
    $id = generateRandomString(6);
    $password = generateRandomString(8); // 生成隨機密碼，你可以根據需要調整密碼長度
    $addr = generateRandomString(10); // 生成隨機地址
    $phone = '09'.generateRandomNumber(8); // 生成隨機電話號碼
    $name = $id; // 生成隨機名字


    $sql = "INSERT INTO customer (id, password, addr, phone, name) VALUES ('$id', '$password', '$addr', '$phone', '$name')";

    if ($conn->query($sql) !== TRUE) {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

echo "資料插入成功";

// 關閉資料庫連線
$conn->close();

// 生成指定長度的隨機字串
function generateRandomString($length) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// 生成指定長度的隨機數字
function generateRandomNumber($length) {
    $numbers = '0123456789';
    $randomNumber = '';
    for ($i = 0; $i < $length; $i++) {
        $randomNumber .= $numbers[rand(0, strlen($numbers) - 1)];
    }
    return $randomNumber;
}
?>
