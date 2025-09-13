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
        $userid = $_POST["userid"];
        $total = $_POST["total"];
        $item1 = $_POST["item1"];
        $item1p = $_POST["item1p"];
        $item2 = $_POST["item2"];
        $item2p = $_POST["item2p"];
        $item3 = $_POST["item3"];
        $item3p = $_POST["item3p"];

        $sql = "INSERT INTO `order` (`date`, `T_price`, `A_id`) VALUES (NOW(), '".$total."', '".$userid."')";
        if($link->query($sql) == TRUE)
        { 
            echo "插入成功";
        }
        else
        {
            echo "error: ".$sql."<br>".$link->error;
        }

       $last_no = $link->insert_id; 

       $sql = "INSERT INTO `clothing` (`O_NO`, `NO`, `price` ,`quantity`, `A_id`) VALUES ($last_no, $item1,$item1p, 1, '".$userid."')";
       if($link->query($sql)) {
        echo "clothin成功";
    } else echo "error: ".$link->error;
       $sql = "INSERT INTO `clothing` (`O_NO`, `NO`, `price` ,`quantity`, `A_id`) VALUES ($last_no, $item2,$item2p, 1, '".$userid."')";
       if($link->query($sql)) {
        echo "clothin成功";
    } else echo "error: ".$link->error;
       $sql = "INSERT INTO `clothing` (`O_NO`, `NO`, `price` ,`quantity`, `A_id`) VALUES ($last_no, $item3,$item3p, 1, '".$userid."')";


        //把商品名稱以及數量新增
        
        
            //echo "LOOK:".$NOarry[$j]." ".$itemarr[$j];
        if($link->query($sql)) {
            echo "clothin成功";
        } else echo "error: ".$link->error;


        
    }

    mysqli_close($link);
    ?>

    <script type=text/javascript>
        window.location.href = 'shirt.php';
    </script>

    </body>
</html>