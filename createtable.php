<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>creating...</title>
</head>
<body>
    <script src="JS/allProductInfos.js" defer="true"></script>
</body>
<?php
require_once("DBconnection.php");

// 插入商品資料
if(isset($_GET["stock"])) {
    $stock_data = json_decode($_GET["stock"]);
    if($stock_data) {
        $sql = "INSERT INTO `stock` (`NO`,`name`,`price`,`type`,`category`,`quantity`) VALUES ('".$stock_data[0]."','".$stock_data[1]."','".$stock_data[3]."','".$stock_data[4]."','".$stock_data[5]."','".$stock_data[6]."')";
        if($link->query($sql) == TRUE) {
            echo "插入成功";
        } else {
            echo "error: ".$sql."<br>".$link->error;
        }
    }
}

mysqli_close($link);
?>
</html>