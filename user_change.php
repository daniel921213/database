<html>
    <head>
        <title>更改資料</title>
        <link rel="stylesheet" href="CSS/user_change.css" />
    </head>
    <body>
          <div class="container">
            <div class="change-box">
                <div class="title-box">
                    <span>更改個人資料</span>
                </div>
                <form action="#" method="post">

                    <div class="ID-box">
                        <span class="require">*</span>
                        <label for="ID">ID</label>
                        <div class="ID-input">
                            <input type="text" id="ID" name="ID" placeholder="請輸入ID"/>
                        </div>
                    </div>
                    
                    <div class="username-box">
                        <span class="require">*</span>
                        <label for="username">Username</label>
                        <div class="username-input">
                            <input type="text" id="username" name="username" placeholder="請輸入名字 不需使用真名"/>
                        </div>
                    </div>

                    <div class="password-box">
                        <span class="require">*</span>
                        <label for="password">Password</label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" placeholder="請輸入密碼 只能用數字，英文，_"/>
                        </div>
                    </div>

                    <div class="repassword-box">
                        <span class="require">*</span>
                        <label for="repassword">Check Password</label>
                        <div class="repassword-input">
                            <input type="password" id="repassword" name="repassword" placeholder="請再輸入一次密碼" />
                        </div>
                    </div>

                    <div class="phone-box">
                        <span class="require">*</span>
                        <label for="phone">Phone Number</label>
                        <div class="phone-input">
                            <input type="text" id="phone" name="phone" placeholder="請輸入電話號碼"/>
                        </div>
                    </div>

                    

                    <div class="address-box">
                        <span class="require">*</span>
                        <label for="address">Address</label>
                        <div class="address-input">
                            <input type="text" id="address" name="address" placeholder="請輸入地址"/>
                        </div>
                    </div>

                    <div class="B">
                        <button onclick="location.href = 'login.php';">確認</button>
                        <a href="user.php">取消</a>
                    </div>
                    
                </form>
            </div>
        </div>
        <?php
            require_once("DBconnection.php");
            if(!empty($_POST))
            {
                $userID = $_POST["ID"];
                $username = $_POST["username"];
                $new_password = $_POST["password"];
                $new_check = $_POST["repassword"];
                $new_address = $_POST["address"];
                $new_phone=["phone"];
            }
            if($new_password==$new_check)
            {
                $update = "UPDATE customer SET password='$_POST[password]',addr ='$_POST[address]',phone='$_POST[phone]',name='$_POST[username]' WHERE id='$_POST[ID]'";
            }
            if(mysqli_query($link,$update))
            {
                echo "<p class='mesp'>Record update successful!</p>";
            }
            else
            {
                echo "<p class='mesp'>Error :".mysqli_error($link)."</p>";
            }
            mysqli_close($link);
        ?>

    </body>
</html>