<?php session_start(); ?>

<html>

<head>
    <title>單身汪~pants</title>
    <link rel="stylesheet" href="CSS/shirt.css" />
</head>
<body>
    <header class="H">
        <div class="flex-item"> 
            <a class="userBut" href="user.php">我的</a>
            <a href="shirt.php">Shirts</a>
            <a href="other.php">Others</a>
            <a class="hidden" id="foryou" href="personal_choose.php">自由穿搭</a>
            <a class="login"></a>
        </div>
        <nav class="navbar"></nav>

    </header>
    <div id="search-engine">
            <form action="search.php" method="get">
                搜尋商品: <input type="text" name="product-name">
            </form>
        </div>
        <section class="section">
        <div class="wrap"></div>
        <form class="hidden" method="POST" action="pants.php" id="shirtmyform">
        <input type="text" name="userid" id="user"/>
        <input type="text" name="itemarr" id="item"/> 
        <input type="text" name="NOarry" id="NOarry"/>
        <input type="text" name="type" id="type"/>
        <input type="text" name="category" id="category"/>
        </form>
        <div class="check">
            <button id="AddtoCart">放到購物車</button>
            <span class="hidden" id="SuccessBuy">成功!</span>
            <a href="shopping.php">前往購物車</a>
        </div>
    </section>
    <footer class="footer"></footer>
    <script src="JS/allProductInfos.js" defer></script>
    <script src="JS/pants.js" defer></script>
    <?php
    require_once("DBconnection.php");

    if(!isset($_SESSION["max_category_pants"])) {
        $_SESSION["max_category_pants"] = "牛仔褲";
    }

    if(isset($_SESSION['userid']))  //確定使用者有登入
    {
        $userid = $_SESSION["userid"];
        if(isset($_POST["itemarr"])) $itemarr = json_decode($_POST["itemarr"]);
        if(isset($_POST["NOarry"])) $NOarry = json_decode($_POST["NOarry"]);
        if(isset($_POST["type"])) $typearry = json_decode($_POST["type"]);
        if(isset($_POST["category"])) $categoryarry = json_decode($_POST["category"]);
        $sql="SELECT MAX(`quantity`) FROM record WHERE `A_id` = '".$userid."' AND `type` LIKE 'pants'"; 
        $r = $link->query($sql);
        $max=mysqli_fetch_array($r);
        if($max[0]) {
            //echo "M:".$max[0];
            $sql="SELECT `category` FROM record WHERE `quantity` = $max[0] AND `type` LIKE 'pants'";
            $r = $link->query($sql);
            $max_CAT=mysqli_fetch_array($r);
            if($max_CAT) $_SESSION["max_category_pants"] = $max_CAT[0];
            //echo "M~:".$max_CAT[0];
        } else {
            $_SESSION["max_category_pants"] = "牛仔褲";
            //$max_category = "男生長袖";
        }
        if(isset($itemarr)) {
            for($j = 0; $j < count($itemarr); $j++) {
                if($NOarry[$j] == null) continue;
                //echo $j."   ".$NOarry[$j]."   ".$itemarr[$j]."<br>";
                $sql = "SELECT * FROM record WHERE `A_id` = '".$userid."' AND `NO` = '".$NOarry[$j]."'";
                if(mysqli_num_rows($link->query($sql)) > 0) {  //如果我發現已經有了我就更新就好
                    $sql = "UPDATE record SET `quantity` = $itemarr[$j] WHERE `A_id` = '".$userid."' AND `NO` = $NOarry[$j]";
                    if($link->query($sql) == TRUE) {
                        $link->query($sql);
                        //echo "成功";
                    } else {
                        //echo $link->error;
                    }
                }
                else {      //沒有的話就新增
                    $sql = "INSERT INTO record (`quantity`, `NO`, `A_id`,`type`,`category`) VALUES ($itemarr[$j], $NOarry[$j],'".$userid."','".$typearry[$j]."','".$categoryarry[$j]."')";
                    if($link->query($sql))
                    {
                        //echo "插入成功";
                    }
                    else
                    {
                        //echo "error: ".$sql."<br>".$link->error;
                    }   
                }     
            }
        }
        
        
    } else {
        $_SESSION["max_category_pants"] = "牛仔褲";
    }


    $sql = "SELECT * FROM `stock`";
    $r = $link->query($sql);

    while($row = $r->fetch_assoc()) {
        $stock[$row["NO"]] = $row["quantity"];
    }

        mysqli_close($link);
    ?>
    <script>
        var max_category = '<?php echo $_SESSION["max_category_pants"] ?>';
        console.log(max_category);
        //console.log(max_category);
        //if(!max_category)max_category="男生長袖" //預設
        let stock_num = <?php echo json_encode($stock) ?>;  //每一個編號的剩餘庫存

    </script> 
</body>

</html>