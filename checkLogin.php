<?php session_start(); ?> <!--用於儲存使用者的登入狀態--> 
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8"> 
    <title>checking...</title>
</head>

<body>
    <?php //連結DB，連結table
            require_once("DBconnection.php"); //引入了一個包含數據庫連接的 PHP 文件;
            $inputid = $_POST["id"];
            $input_p = $_POST["password"];
            $sql = "SELECT password FROM `customer` WHERE id='".$inputid."'";
            $password = $link->query($sql);
            $row = $password->fetch_assoc();
            $check = 0;
            if($input_p == $row["password"])
            {
               // echo "OK";
                $check = 1;
                $_SESSION['userid'] = $_POST["id"];
            } else {
                //echo "Not OK";
            }
            //echo $inputid;
        
            mysqli_close($link);
    ?>

        <script type = "text/javascript"> //表示這是 JavaScript 代碼，確認使用者輸入的帳密是否可在table中相對應
            var accountcheck = "<?php echo $check?>"; //將 PHP 中計算得到的值嵌入到 HTML 代碼中
            console.log("AC"+accountcheck); //以字串 "AC" 和變數 accountcheck 的值串接在一起輸出為一條日誌
            sessionStorage.setItem('login', accountcheck); //將數據儲存在瀏覽器的 sessionStorage 中的方法

            var inputid = "<?php echo $inputid?>";

            if(accountcheck === "1") {
                console.log('success');
                sessionStorage.setItem('userid', inputid);
                window.location.href = 'shirt.php';  //導向shopping
            } else {
                sessionStorage.removeItem('userid');
                window.location.href = 'register.php';  //導向註冊畫面
                //console.log("ERROR");
            }
        </script>

</body>

</html>