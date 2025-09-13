<html>
    <head>
        <title>Register</title>
        <link rel="stylesheet" href="CSS/register.css" />
    </head>
    <body>
        <div class="container">
            <div class="register-box">
                <div class="title-box">
                    <span>Register</span>
                </div>
                <form action="#" method="post">
                    
                    <div class="username-box">
                        <span class="require">*</span>
                        <label for="username">Username</label>
                        <div class="username-input">
                            <input type="text" id="username" name="username" placeholder="請輸入名字 不需使用真名"/>
                        </div>
                    </div>

                    <div class="id-box">
                        <span class="require">*</span>
                        <label for="id">ID</label>
                        <div class="id-input">
                            <input type="id" id="id" name="id" placeholder="請輸入id 只能輸入英文及數字"/>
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

                    <div class="submit">
                        <button>Submit</button>
                    </div>
                    <div class="login">
                        <a href="login.php" style="text-decoration: none;">我有帳號了~我要去登入</a>
                    </div>
                </form>
            </div>
        </div>

        <?php
            require_once("DBconnection.php");

            if (!empty($_POST)) {
                $ID = $_POST['id'];
                $name = $_POST['username'];
                $password = $_POST['password'];
                $check = $_POST['repassword'];
                $phone_number = $_POST['phone'];
                $address = $_POST['address'];

                if ($password == $check) {
                    // 檢查 $ID 是否為空
                    if (!empty($ID)) {
                        // 檢查手機號碼和地址是否為空
                        if (!empty($phone_number) && !empty($address)) {
                            $sql = "INSERT INTO customer (id, password, addr, phone, name) VALUES ('$ID', '$password', '$address', '$phone_number', '$name')";

                            if ($link->query($sql) == TRUE) {
                                echo "<script>alert('註冊成功'); location.href = 'login.php';</script>";
                            } else {
                                echo "<script>alert('註冊失敗');</script>";
                                echo "error: " . $sql . "<br>" . $link->error;
                            }
                        } else {
                            echo "<script>alert('手機號碼和地址不能為空');</script>";
                        }
                    } else {
                        echo "<script>alert('ID 不能為空');</script>";
                    }
                } else {
                    echo "<script>alert('密碼不一致');</script>";
                }
            }
            ?>

    </body>
</html>