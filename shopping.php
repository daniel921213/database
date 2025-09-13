<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="CSS/shopping.css">
    <title>Shopping cart</title>
</head>

<body>
    <div class="WC-container">
        <div id="whoseCart">    
            <span id="user-id"></span>購物車
        </div>   
    </div>
    <div id="shopping-container">
        <div id="products"></div>
        
        <div id="big_wrapper">
            <!--<div id="tempcount">
                Item(s)：<span id="itemcount"> 0 </span> item
            </div>-->
            <div id="temptotal">
                Price：$<span id="subtotal"> 0 </span> TWD
            </div>
        </div>
        <div class="B">
            <button class="gotoshirtBut">再去逛逛</button>
            <button class="removeBut">移除</button>
            <button class="checkBut">結帳</button>
        </div>
    </div>
    <form class="hidden" method="POST" action="shopping.php" id="remove">
         <input type="text" name="re_userid" id="user"/>
    </form>
    <!--以下是隱藏的form 透過js修改input的值 並且submit 就可把值傳給php使用-->
    <form class="hidden" method="POST" action="ordertodb.php" id="myform">
        <input type="text" name="userid" id="user"/>
        <input type="text" name="itemarr" id="item"/>
        <input type="text" name="NO" id="NO"/>
        <input type="text" name="price" id="price"/>
        <input type="text" name="tprice" id="totalprice"/>
    </form>
    
    <script src="JS/allProductInfos.js" defer></script>
    <script src="JS/shopping.js" defer></script>
    <script type=text/javascript>
        var userid=sessionStorage.getItem('userid');
    </script>
    
    <?php
    /*
    require_once("DBconnection.php");
    if(isset($_POST["re_userid"]))  //確定使用者有登入
    {
        $userid = $_POST["re_userid"];
            $sql = "DELETE FROM `record` WHERE `A_id` = '".$userid."'";
            if($link->query($sql))
                {
                    //echo "刪除成功";
                }
                else
                {
                    //echo "error: ".$sql."<br>".$link->error;
                }   
    }
    mysqli_close($link);
    */
    ?>
    
</body>

</html>