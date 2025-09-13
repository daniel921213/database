<?php 
    //從session陣列得到shopping.php得到的訂單資訊 並且建立query
    session_start();
?>

<html>
    <head>
        <title>單身汪~pants</title>
    </head>
    <body>
        <?php
    require_once("DBconnection.php");
    if($_POST["userid"])  //確定使用者有登入
    {
        $_SESSION['userid'] = $_POST["userid"];
        $_SESSION['tprice'] = $_POST["tprice"];
        $userid = $_POST["userid"];
        $itemarr = json_decode($_POST["itemarr"]);
        $NOarry = json_decode($_POST["NO"]);
        $pricearry = json_decode($_POST["price"]);
        // 生成唯一訂單編號
        $order_no = "ORD" . date("YmdHis") . rand(100, 999);

        $sql = "INSERT INTO `order` (`NO`, `date`, `T_price`, `A_id`) VALUES ('$order_no', NOW(), '".$_SESSION['tprice']."', '".$_SESSION['userid']."')";

        if($link->query($sql) == TRUE) { 
            $last_no = $order_no; // 使用生成的訂單編號而非insert_id
        } else {
            echo "error: ".$sql."<br>".$link->error;
        }
      
       //echo gettype($NOarry[0]);

        //把商品名稱以及數量新增
        for($j = 0; $j < count($itemarr); $j++) {
            if($itemarr[$j] == NULL) continue;
            //echo "LOOK:".$NOarry[$j]." ".$itemarr[$j];
        $sql = "INSERT INTO `clothing` (`O_NO`, `NO`, `price` ,`quantity`, `A_id`) VALUES ('$last_no', $NOarry[$j],$pricearry[$j], $itemarr[$j], '".$userid."')";
        if($link->query($sql)) {
            //echo "clothin成功";
        } else echo "error: ".$link->error;
        
        //以下為更新庫存數量
        $sql = "SELECT quantity FROM `stock` WHERE NO = $NOarry[$j]";
        if($row = $link->query($sql)) {
            //echo "GET quan~";
        } else echo $link->error;

        $r = mysqli_fetch_array($row);
        if(isset($r)) {
            $q = $r[0];
            $remain_quan = (int)$q - $itemarr[$j];
            if($remain_quan <=0) $remain_quan = 0;
        $sql = "UPDATE `stock` SET quantity =  $remain_quan WHERE NO = $NOarry[$j]";
        if($link->query($sql)) {
            //echo "YAYA";
        } else echo $link->error;

        }
        }
        

        
    }

    mysqli_close($link);
    ?>

    <script type=text/javascript>
        window.location.href = 'shirt.php';
    </script>

    </body>
</html>