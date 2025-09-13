<html>
    <head>
        <title>Login</title> <!--網頁標題--> 
        <link rel="stylesheet" href="CSS/login.css" /> <!--rel：關係，href：外部連結--> 
    </head>
    <script>
            function check() {
                var name = document.getElementById("id").value;
                var password = document.getElementById("password").value;

                if (name + password == "" || name == "" || password == "") {
                    alert("不能空白喔!");
                    return false; // 阻止表單提交
                }

                return true; // 允許表單提交
            }
        </script>
    <body>
        <div class="container"> <!--創建一個包含登入框的容器--> 
            <div class="login-box">
                <div class="title-box">
                    <span>Login</span>
                </div>
                <form action="checkLogin.php" method="post"> <!--將數據發送到"checkLogin.php"頁面，使用POST方法提交表單數據--> 
                    <div class="id-box">
                        <span class="require">*</span>
                        <label for="id">ID</label>
                        <div class="id-input">
                            <input type="id" id="id" name="id" placeholder="請輸入id"/> <!--使用者輸入的框框中顯示的提示字--> 
                        </div>
                    </div>
                    <div class="password-box">
                        <span class="require">*</span>
                        <label for="password">Password</label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" placeholder="請輸入密碼"/>
                        </div>
                    </div>
                    <div id="button_group">
                        <button type="submit" onclick="return check()">登入</button>
                        <button type="button" onclick="window.location='register.php'">註冊</button>
                    </div>
                </form>
            </div>
        </div>
       

    </body>
</html>