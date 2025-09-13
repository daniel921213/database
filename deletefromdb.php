<html>
    <head>
        <title>刪除中...</title>
    </head>
    <body>

    <?php
    //這是刪除訂單的頁面 由user.php的form傳過來
    require_once("DBconnection.php");

    if($_GET["orderindex"]) //檢查是否有名為 "orderindex" 的 GET 參數傳遞到這個頁面。通常是通過 URL 進行的
    {
        $orderindex = (int)$_GET["orderindex"]; //將從 GET 參數獲取的值轉換為整數

    //刪除clothing
    //刪除 `clothing` 表中，`O_NO`=`$orderindex` 的記錄
    $sql = "DELETE FROM `clothing` WHERE `O_NO` = $orderindex";
    if($link->query($sql) == TRUE)
    {
        //echo "刪除成功";
    }
    else
    {
        //echo "error: ".$sql."<br>".$link->error;
    }

    //刪除 `order` 表中，`NO`=`$orderindex` 的記錄
        $sql = "DELETE FROM `order` WHERE `NO` = $orderindex";
        if($link->query($sql) == TRUE)
        {
            //echo "刪除成功";
        }
        else
        {
            //echo "error: ".$sql."<br>".$link->error;
        }
    }

    mysqli_close($link);
    ?>

    <script type=text/javascript>
        window.location.href = 'user.php';  //刪除後導向到user.php
    </script>

    </body>
</html>