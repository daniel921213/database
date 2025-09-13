<?php 
    //寫了這行後 下面可將變數存到$_SESSION內 可以給其他的php取用變數
    //如果其他php要用SESSION 也要在開頭先寫這行start()
    session_start();
?>

<html>
    <head>
        <title>個人頁面</title> <!--實現了一個個人訂單頁面，並且提供了刪除訂單的功能--> 
        <link rel="stylesheet" href="CSS/user.css" />
    </head>
    
    <?php
         require_once("DBconnection.php");
         if($_SESSION['userid']) {
            //檢查用戶是否已經登入（即 `$_SESSION['userid']` 是否存在）。如果是，則執行以下代碼
            //echo $_SESSION['userid']." ".$_SESSION['tprice'];
            $sql = "SELECT * FROM `order` WHERE A_ID = '".$_SESSION['userid']."'";
            $order_result = $link->query($sql);
            $i = 0;
            //得到當前使用者的訂單 並且存到陣列裡面 等等傳給js用
            //從數據庫中獲取每個訂單中的衣物信息，並將這些信息以二維陣列的形式儲存，以備後續在 HTML 和 JavaScript 中使用
            //確保了每個訂單都包含了一個陣列，其中包含了該訂單的所有衣物名稱和數量的信息
            //fetch_assoc() 是一個用於遍歷和處理 MySQLi 查詢結果的方法，特別適用於需要以關聯數組形式獲取數據的情況
            while($row = $order_result->fetch_assoc()) { //用於從 $order_result 結果集中獲取每一行的數據並進行處理
                    $result_NO[$i] = $row["NO"];
                    $result_date[$i] = $row["date"];
                    $result_price[$i] = $row["T_price"];
                    $i++;
            }

            for($k = 0; $k < $i; $k++) { //用於處理每個訂單對應的衣物數據
                $order_NO = $result_NO[$k];
                $sql = "SELECT * FROM `clothing` WHERE O_NO = '".$order_NO."'";
                $res = $link->query($sql);

                $j = 0;

                while($row = $res->fetch_assoc()) { //遍歷結果集中的每一行，即每個訂單中的每一條衣物記錄
                    $sql = "SELECT name FROM `stock` WHERE NO = '".$row["NO"]."'";
                    $clothing_name = $link->query($sql);
                    $name = mysqli_fetch_array($clothing_name); //從結果中取得衣物名稱，以陣列形式儲存
                    //echo $name[0];
                    $order_clothing[$k][$j] = $name[0];  //把衣服名稱放進陣列 0 2 4...名稱
                    $j++;
                    $order_clothing[$k][$j] = $row["quantity"]; //1 3 5...數量
                    $j++;
                    //order_clothing: 放訂單裡面的衣服名字

                    //echo $order_clothing[$k][0]."  ".$order_clothing[$k][1];
                }
            }
        }
         mysqli_close($link);
    ?>

    <body>
        <div class="ordername"><?php echo $_SESSION['userid']."的訂單"?></div>  <!--顯示用戶名稱和 "的訂單" 字樣，用戶名稱來自 PHP 的 $_SESSION['userid']-->
        <section class = "wrap"></section> <!-- 這是一個空的 <section> 元素 -->

        <!--<img src="*" /></br>-->
        <!--<p><strong>Username</strong></p>-->

        <div class="move">
            <a href="user_change.php">更改個人資料</a>
            <a href="shirt.php">再去逛逛</button>
        </div>
        
        <form class="hidden" action="deletefromdb.php" method="get" id="deleteform"> <!-- 一個隱藏的表單，用於提交刪除訂單的請求 -->
            <input type="text" name="orderindex" id="index"/> <!-- 一個隱藏的文本輸入字段，用於存儲要刪除的訂單編號 -->
        </form>
    </body>

    
    <script type = "text/javascript">
    //使用 `document.createElement` 動態創建 HTML 元素，並將訂單的相關信息插入到頁面中
    //為刪除按鈕添加了一個事件監聽器，當用戶點擊該按鈕時，會調用 `deleteorder` 函數
        function deleteorder(event) {
            const orderNO = event.currentTarget;
            //console.log(orderNO.dataset["index"]);

            const deleteform = document.querySelector('#deleteform'); //用於提交刪除訂單的請求
            const deleteindex = document.querySelector('#deleteform #index'); //這個文本輸入元素通常是隱藏的，用於存儲要刪除的訂單編號

            deleteindex.value = orderNO.dataset["index"];
            //console.log(deleteindex.value);

            deleteform.submit(); //使用 submit() 方法，實現了向 "deletefromdb.php" 發送包含訂單編號的 GET 請求的效果。這樣的請求通常用於告訴伺服器刪除特定訂單。
        }


        //將php的變數傳過來
        //使用 PHP 的 json_encode 函數將 PHP 陣列 $result_NO 轉換為 JSON 格式，並將其賦值給 JavaScript 變數 qresult_NO
        let qresult_NO = <?php echo json_encode($result_NO); ?>;
        //console.log(qresult_NO);
        let qresult_date = <?php echo json_encode($result_date); ?>;
        let qresult_price = <?php echo json_encode($result_price); ?>;
        let qresult_clothing = <?php echo json_encode($order_clothing); ?>;
        let qresult_clothingarr = new Array(); //創建一個新的 JavaScript 陣列 qresult_clothingarr 用於存儲衣物信息
        for(let clo in qresult_clothing) { //遍歷 $order_clothing 中的每個元素，並將其添加到 qresult_clothingarr 中
            qresult_clothingarr.push(qresult_clothing[clo]); //clo 是每個訂單對應的衣物信息
            //console.log(qresult_clothing[clo]);
        }
        console.log(qresult_clothingarr);

        //將 PHP 中的訂單總數 $i 轉換為 JavaScript 數字，賦值給變數 i
        let i = parseInt("<?php echo $i?>");

        //使用 document.querySelector 通過類名為 "wrap" 找到 HTML 中的元素，並將其賦值給 JavaScript 變數 wrap
        const wrap = document.querySelector('.wrap');

        //拜訪陣列 將每筆訂單資料拿出來，使用 for 迴圈遍歷每筆訂單，i 是 PHP 傳遞的訂單總數
        for(let k = 0; k < i; k++) {
      //      const divcontainer = document.createElement('div');
      //      divcontainer.classList.add('ordercontainer');

            const newdiv = document.createElement('div');
            newdiv.classList.add('order');

            const upper = document.createElement('div');
            upper.classList.add('upper');

            const NO = document.createElement('span');
            NO.classList.add('OrderNO');
            NO.textContent = "訂單編號: " + qresult_NO[k];

            const date = document.createElement('span');
            date.classList.add('date');
            date.textContent = "訂單日期: " + qresult_date[k];

            const tprice = document.createElement('span');
            tprice.classList.add('tprice');
            tprice.textContent = "總金額: " + qresult_price[k];            

            const deleteimg = document.createElement('img'); // 創建一個新的 <img> 元素，用於顯示刪除圖標
            deleteimg.src = 'image/delete.png';
            deleteimg.dataset["index"] = qresult_NO[k];  //讓這個element加上一個dataset index 方便query刪除訂單
            //console.log(deleteimg.dataset["index"]);

            //將創建的 HTML 元素進行層層嵌套，最終將整個訂單區塊添加到頁面上的 .wrap 元素中，每筆訂單的信息都以清晰的結構呈現在網頁上，用戶可以通過點擊刪除圖示來執行相應的刪除操作
            newdiv.appendChild(deleteimg);
            newdiv.appendChild(upper);
            upper.appendChild(NO);
            upper.appendChild(date);
            upper.appendChild(tprice);
            wrap.appendChild(newdiv);

            let length = qresult_clothingarr[k].length;
            for(let j = 0; j < length; j+=2) {
                const tclothing = document.createElement('span'); //顯示每樣衣物的名稱和數量
                tclothing.classList.add('tclothing');
                tclothing.textContent = "o  " + qresult_clothingarr[k][j] + "  x"+qresult_clothingarr[k][j + 1];
                newdiv.appendChild(tclothing);
            }

            deleteimg.addEventListener('click', deleteorder);
            //如果按下刪除 那就會去上面得到要刪除的"訂單編號" 並且傳到deletefromdb去做刪除的query
        }
    </script>
    
</html>