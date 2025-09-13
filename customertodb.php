<?php
            require_once("DBconnection.php");

            if(!empty($_POST))
            {
                $ID = $_POST['id'];
                $name = $_POST['username'];
                $password = $_POST['password'];
                $check = $_POST['repassword'];
                $phone_number = $_POST['phone'];
                $address = $_POST['address'];
            }
            if($password==$check)
            {
                $sql = "INSERT INTO customer (id,password,addr,phone,name) VALUES ('".$ID."','".$password."','".$address."','".$phone_number."','".$name."')";
                if($link->query($sql) == TRUE)
                {
                    echo "<script>alert('註冊成功'); location.href = 'login.php';</script>";
                    //echo "插入成功";
                }
                else
                {
                    echo "<script>alert('註冊失敗'); location.href = 'register.php';</script>";
                    echo "error: ".$sql."<br>".$link->error;
                }
            }
            mysqli_close($link);
?>
</script>