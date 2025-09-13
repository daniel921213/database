<?php session_start(); ?>
<html>
    <head>
        <title>單身汪~</title>
        <link rel="stylesheet" href="second.css" />
    </head>
    <body>
        <header class="H">
                <div class="flex-item"> <a href="file:///C:/Users/USER/Desktop/project/interface.html">Home</a> </div>
            <nav class="navbar"></nav>
        </header>
        <?php
    require_once("DBconnection.php");
    if(isset($_SESSION["userid"]))  //確定使用者有登入
    {
        $userid = $_SESSION["userid"];
        $personal=$_POST["personal"]; 
        $shirts=$_POST["shirts"]; 
        $price1=$_POST["price1"]; 
        $pants=$_POST["pants"]; 
        $price2=$_POST["price2"]; 
        $others=$_POST["others"]; 
        $price3=$_POST["price3"];  
        $sql1 = "SELECT * FROM record WHERE `A_id` = '".$userid."' AND `type` LIKE 'clothing'";
        $sql2 = "SELECT * FROM record WHERE `A_id` = '".$userid."' AND `type` LIKE 'pants'";
        $sql3 = "SELECT * FROM record WHERE `A_id` = '".$userid."' AND `type` LIKE 'others'";
        if($_POST["personal"]){ //選到個人推薦
            if($_POST["shirts"]){ //選到衣服
                if(mysqli_num_rows($link->query($sql1)) > 0){ //確認在record中的衣服有紀錄
                    if($_POST["price2"]){ //選到200-400
                        $sql_max="SELECT record.NO as NO, max(record.quantity) as quantity FROM `stock` JOIN `record` ON `stock`.`NO`=`record`.`NO` WHERE A_id='".$userid."' AND price >=200 AND  price <=400 AND stock.type LIKE 'clothing'";
                        if($r = $link->query($sql_max)) {
                        $max_shirt = mysqli_fetch_array($r);    
                        echo  $max_shirt["NO"]." ".$max_shirt["quantity"]; } else echo $link->error;
                }
                }
                else $sql1_max=rand(0,53);
            }
            if($_POST["shirts"]){ //選到衣服
                if(mysqli_num_rows($link->query($sql1)) > 0){ //確認在record中的衣服有紀錄
                    if($_POST["price1"]=='0'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=200 AND `price`<=400 AND record.type LIKE 'clothing'";
                        $r = $link->query($sql_max);
                        $max_shirt = mysqli_fetch_array($r);    
                        echo  $max_shirt[0]; 
                }
                }
                else $sql1_max=rand(0,53);
            }
            if($_POST["shirts"]){ //選到衣服
                if(mysqli_num_rows($link->query($sql1)) > 0){ //確認在record中的衣服有紀錄
                    if($_POST["price1"]=='0'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=200 AND `price`<=400 AND record.type LIKE 'clothing'";
                        $r = $link->query($sql_max);
                        $max_shirt = mysqli_fetch_array($r);    
                        echo  $max_shirt[0]; 
                }
                }
                else $sql1_max=rand(0,53);
            }
        }
        else{}
    }
    mysqli_close($link);
    ?>
    <script>
    </script> 
        <section class="section">
            <div class="wrap">
                <div class="A">
                    <img src="image/shirt.png" height="400px" width="450px" />
                </div>
                <div class="B">
                    <img src="image/pants.png" height="400px" width="450px" />
                </div>
                <div class="C">
                    <img src="image/other.png" height="400px" width="450px" />
                </div>
            </div>
        </section>
        <footer class="footer"></footer>
    </body>
</html>