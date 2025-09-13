
<?php
    $host = 'localhost';
    $user = 'shih';
    $password = '7111029005';
    $account = 'user';
    $link = mysqli_connect($host,$user,$password,$account);
    if(!$link)
    {
        echo "MySQL資料庫連接錯誤!<br/>". mysqli_connect_error();
    }
    else
    {
        mysqli_query($link,"SET NAMES utf8");
        //echo "MySQL資料庫連接成功!<br/>";
    }
?>