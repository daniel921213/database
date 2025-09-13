<html>
    <head>
        <title>單身汪~</title>
        <link rel="stylesheet" href="CSS/second.css" />
    </head>
    <body>
        <header class="H">
                <div class="flex-item"> <a href="shirt.php">Home</a> </div>
            <nav class="navbar"></nav>
        </header>
        <?php
    require_once("DBconnection.php");
    if(isset($_POST["id"]))  //確定使用者有登入
    {
        if(isset($_POST["id"])) $userid = $_POST["id"];
        if(isset($_POST["personal"])) $personal=$_POST["personal"]; 
        if(isset($_POST["shirts"])) $shirts=$_POST["shirts"]; 
        if(isset($_POST["price1"])) $price1=$_POST["price1"]; 
        if(isset($_POST["pants"])) $pants=$_POST["pants"]; 
        if(isset($_POST["price2"])) $price2=$_POST["price2"]; 
        if(isset($_POST["others"])) $others=$_POST["others"]; 
        if(isset($_POST["price3"])) $price3=$_POST["price3"];  
        if(isset($_POST["personal"])){ //選到個人推薦
            if(isset($_POST["shirts"])){ //選到衣服
                    if($_POST["price1"]=='0'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=200 AND `price`<=400 AND record.type LIKE 'clothing'"; 
                    }
                    else if($_POST["price1"]=='1'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=400 AND `price`<=600 AND record.type LIKE 'clothing'"; 
                    }
                    else if($_POST["price1"]=='2'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=600 AND `price`<=800 AND record.type LIKE 'clothing'"; 
                    }
                    else if($_POST["price1"]=='3'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=800 AND `price`<=1000 AND record.type LIKE 'clothing'"; 
                    }
                    else if($_POST["price1"]=='4'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=1000 AND record.type LIKE 'clothing'"; 
                    }
                    $r = $link->query($sql_max);
                    $max_shirt_ = mysqli_fetch_array($r);
                    if($max_shirt_[0] > 0){//如果有東西
                        $max_shirt=$max_shirt_[0];
                    }
                    else { //查詢不到東西
                        if($_POST["price1"]=='0'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'clothing'";
                        }
                        else if($_POST["price1"]=='1'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'clothing'";
                        }
                        else if($_POST["price1"]=='2'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=600 AND `price`<=800 AND `type` LIKE 'clothing'";
                        }
                        else if($_POST["price1"]=='3'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=800 AND `price`<=1000 AND `type` LIKE 'clothing'";
                        }
                        else if($_POST["price1"]=='4'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'clothing'";
                        }
                        $max_shirt_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                            $rr = $link->query($sql_max);
                            for($i = 1; $i <= $max_shirt_; $i++) {
                                $rrr = mysqli_fetch_array($rr);
                                if($i != $max_shirt_) continue;
                                $max_shirt = $rrr["NO"];
                            }
                            //echo $max_shirt;
                    }
            }
            if(isset($_POST["pants"])){ //選到衣服
                    if($_POST["price2"]=='0'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=200 AND `price`<=400 AND record.type LIKE 'pants'"; 
                    }
                    else if($_POST["price2"]=='1'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=400 AND `price`<=600 AND record.type LIKE 'pants'"; 
                    }
                    else if($_POST["price2"]=='2'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=600 AND `price`<=800 AND record.type LIKE 'pants'"; 
                    }
                    else if($_POST["price2"]=='3'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=800 AND `price`<=1000 AND record.type LIKE 'pants'"; 
                    }
                    else if($_POST["price2"]=='4'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=1000 AND record.type LIKE 'pants'"; 
                    }
                    $r = $link->query($sql_max);
                    $max_pants_ = mysqli_fetch_array($r);
                    if($max_pants_[0] > 0){//如果有東西
                        $max_pants=$max_pants_[0];
                    }
                    else { //查詢不到東西
                        if($_POST["price2"]=='0'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'pants'";
                        }
                        else if($_POST["price2"]=='1'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'pants'";
                        }
                        else if($_POST["price2"]=='2'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=600 AND `price`<=800 AND `type` LIKE 'pants'";
                        }
                        else if($_POST["price2"]=='3'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=800 AND `price`<=1000 AND `type` LIKE 'pants'";
                        }
                        else if($_POST["price2"]=='4'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'pants'";
                        }
                        $max_pants_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                            $rr = $link->query($sql_max);
                            for($i = 1; $i <= $max_pants_; $i++) {
                                $rrr = mysqli_fetch_array($rr);
                                if($i != $max_pants_) continue;
                                $max_pants = $rrr["NO"];
                            }
                    }
            }
            if(isset($_POST["others"])){ //選到衣服
                    if($_POST["price3"]=='0'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=200 AND `price`<=400 AND record.type LIKE 'others'"; 
                    }
                    else if($_POST["price3"]=='1'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=400 AND `price`<=600 AND record.type LIKE 'others'"; 
                    }
                    else if($_POST["price3"]=='4'){ //選到200-400
                        $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `A_id`='".$userid."' AND `price`>=1000 AND record.type LIKE 'others'"; 
                    }
                    $r = $link->query($sql_max);
                    $max_others_ = mysqli_fetch_array($r);
                    if($max_others_[0] > 0){//如果有東西
                        $max_others=$max_others_[0];
                    }
                    else { //查詢不到東西
                        if($_POST["price3"]=='0'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'others'";
                        }
                        else if($_POST["price3"]=='1'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'others'";
                        }
                        else if($_POST["price3"]=='4'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'others'";
                        }
                        $max_others_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                            $rr = $link->query($sql_max);
                            for($i = 1; $i <= $max_others_; $i++) {
                                $rrr = mysqli_fetch_array($rr);
                                if($i != $max_others_) continue;
                                $max_others = $rrr["NO"];
                            }
                    }
            }
        }
        else{
            if(isset($_POST["shirts"])){ //選到衣服
                if($_POST["price1"]=='0'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=200 AND `price`<=400 AND record.type LIKE 'clothing'"; 
                }
                else if($_POST["price1"]=='1'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=400 AND `price`<=600 AND record.type LIKE 'clothing'"; 
                }
                else if($_POST["price1"]=='2'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=600 AND `price`<=800 AND record.type LIKE 'clothing'"; 
                }
                else if($_POST["price1"]=='3'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=800 AND `price`<=1000 AND record.type LIKE 'clothing'"; 
                }
                else if($_POST["price1"]=='4'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=1000 AND record.type LIKE 'clothing'"; 
                }
                $r = $link->query($sql_max);
                    $max_shirt_ = mysqli_fetch_array($r);
                    if($max_shirt_[0] > 0){//如果有東西
                        $max_shirt=$max_shirt_[0];
                    }
                else { //查詢不到東西
                    if($_POST["price1"]=='0'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'clothing'";
                    }
                    else if($_POST["price1"]=='1'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'clothing'";
                    }
                    else if($_POST["price1"]=='2'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=600 AND `price`<=800 AND `type` LIKE 'clothing'";
                    }
                    else if($_POST["price1"]=='3'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=800 AND `price`<=1000 AND `type` LIKE 'clothing'";
                    }
                    else if($_POST["price1"]=='4'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'clothing'";
                    }
                    $max_shirt_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                        $rr = $link->query($sql_max);
                        for($i = 1; $i <= $max_shirt_; $i++) {
                            $rrr = mysqli_fetch_array($rr);
                            if($i != $max_shirt_) continue;
                            $max_shirt = $rrr["NO"];
                        }
                        //echo $max_shirt;
                }
        }
        if(isset($_POST["pants"])){ //選到衣服
                if($_POST["price2"]=='0'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=200 AND `price`<=400 AND record.type LIKE 'pants'"; 
                }
                else if($_POST["price2"]=='1'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=400 AND `price`<=600 AND record.type LIKE 'pants'"; 
                }
                else if($_POST["price2"]=='2'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=600 AND `price`<=800 AND record.type LIKE 'pants'"; 
                }
                else if($_POST["price2"]=='3'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=800 AND `price`<=1000 AND record.type LIKE 'pants'"; 
                }
                else if($_POST["price2"]=='4'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=1000 AND record.type LIKE 'pants'"; 
                }
                $r = $link->query($sql_max);
                $max_pants_ = mysqli_fetch_array($r);
                if($max_pants_[0] > 0){//如果有東西
                    $max_pants=$max_pants_[0];
                }
                else { //查詢不到東西
                    if($_POST["price2"]=='0'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'pants'";
                    }
                    else if($_POST["price2"]=='1'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'pants'";
                    }
                    else if($_POST["price2"]=='2'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=600 AND `price`<=800 AND `type` LIKE 'pants'";
                    }
                    else if($_POST["price2"]=='3'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=800 AND `price`<=1000 AND `type` LIKE 'pants'";
                    }
                    else if($_POST["price2"]=='4'){ //選到200-400
                        $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'pants'";
                    }
                    $max_pants_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                        $rr = $link->query($sql_max);
                        for($i = 1; $i <= $max_pants_; $i++) {
                            $rrr = mysqli_fetch_array($rr);
                            if($i != $max_pants_) continue;
                            $max_pants = $rrr["NO"];
                        }
                }
        }
        if(isset($_POST["others"])){ //選到衣服
                if($_POST["price3"]=='0'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=200 AND `price`<=400 AND record.type LIKE 'others'"; 
                }
                else if($_POST["price3"]=='1'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=400 AND `price`<=600 AND record.type LIKE 'others'"; 
                }
                else if($_POST["price3"]=='4'){ //選到200-400
                    $sql_max="SELECT record.NO,MAX(record.quantity),price,record.type,record.A_id FROM stock JOIN record ON stock.NO=record.NO WHERE `price`>=1000 AND record.type LIKE 'others'"; 
                }
                $r = $link->query($sql_max);
                    $max_others_ = mysqli_fetch_array($r);
                    if($max_others_[0] > 0){//如果有東西
                        $max_others=$max_others_[0];
                    }
                    else { //查詢不到東西
                        if($_POST["price3"]=='0'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=200 AND `price`<=400 AND `type` LIKE 'others'";
                        }
                        else if($_POST["price3"]=='1'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=400 AND `price`<=600 AND `type` LIKE 'others'";
                        }
                        else if($_POST["price3"]=='4'){ //選到200-400
                            $sql_max="SELECT `NO` FROM stock WHERE `price`>=1000 AND `type` LIKE 'others'";
                        }
                        $max_others_=rand(1,mysqli_num_rows($link->query($sql_max)));//意思是範圍
                            $rr = $link->query($sql_max);
                            for($i = 1; $i <= $max_others_; $i++) {
                                $rrr = mysqli_fetch_array($rr);
                                if($i != $max_others_) continue;
                                $max_others = $rrr["NO"];
                            }
                    }
        }
        }

        if(!isset($_POST["shirts"])) $max_shirt=rand(0,53);
        if(!isset($_POST["pants"])) $max_pants=rand(54,93);
        if(!isset($_POST["others"])) $max_others=rand(94,113);
        /*
        $sql = "SELECT quantity FROM `stock` WHERE NO = $max_shirt";
        $q = $link->query($sql);
        $q1 = mysqli_fetch_array($q);
        if($q1["quantity"] == 0) $max_shirt++;

        $sql = "SELECT quantity FROM `stock` WHERE NO = $max_pants";
        $q = $link->query($sql);
        $q1 = mysqli_fetch_array($q);
        if($q1["quantity"] == 0) $max_pants++;

        $sql = "SELECT quantity FROM `stock` WHERE NO = $max_others";
        $q = $link->query($sql);
        $q1 = mysqli_fetch_array($q);
        if($q1["quantity"] == 0) $max_others++;
        */
    }
    mysqli_close($link);
    ?>
    
        <section class="section">
            <div class="title">自由穿搭</div>
            <div class="result">
                <div class="sec1"></div>
                <div class="sec2"></div>
                <div class="sec3"></div>
                <div class="sec4"></div>
            </div>
            <div class="check">
                <button id="AddtoCart">購買</button>
                <span class="hidden" id="SuccessBuy">成功!</span>
                <a href="shopping.php">前往購物車</a>
        </div>
        </section>
        <form class="hidden" method="POST" action="secondtoorder.php" id="secondform">
            <input type="text" name="userid" id="user"/>
            <input type="text" name="item1" id="item1"/>
            <input type="text" name="item1p" id="item1p"/>  
            <input type="text" name="item2" id="item2"/>
            <input type="text" name="item2p" id="item2p"/> 
            <input type="text" name="item3" id="item3"/>
            <input type="text" name="item3p" id="item3p"/> 
            <input type="text" name="total" id="total"/>
        </form>
        
        <footer class="footer"></footer>

        <script src="JS/allProductInfos.js"></script>
        <script src="JS/second.js" defer></script>
        

        <script> //拿這邊的變數去找商品印出來就好了 這邊的變數是商品的NO
            var max_shirt = parseInt('<?php echo $max_shirt ?>');
            console.log(max_shirt);
            var max_pants = parseInt('<?php echo $max_pants ?>');
            console.log(max_pants);
            var max_others = parseInt('<?php echo $max_others ?>');
            console.log(max_others);

            let resultdiv = document.querySelector('.sec1');
            const result1 = document.createElement('div');
            result1.classList.add('ritem');
            const rname = document.createElement('span');
            rname.classList.add('rname');
            rname.textContent = ClothingInfos[max_shirt - 1][1];
            const rimg = document.createElement('img');
            rimg.classList.add('rimg');
            rimg.src = ClothingInfos[max_shirt - 1][2];
            const rprice = document.createElement('span');
            rprice.classList.add('rprice');
            rprice.textContent = "NT "+ClothingInfos[max_shirt - 1][3];
            result1.appendChild(rname);
            result1.appendChild(rimg);
            result1.appendChild(rprice);
            resultdiv.appendChild(result1);

            resultdiv = document.querySelector('.sec2');
            const result2 = document.createElement('div');
            result2.classList.add('ritem');
            const rname2 = document.createElement('span');
            rname2.classList.add('rname');
            rname2.textContent = ClothingInfos[max_pants-1][1];
            const rimg2 = document.createElement('img');
            rimg2.classList.add('rimg');
            rimg2.src = ClothingInfos[max_pants - 1][2];
            const rprice2 = document.createElement('span');
            rprice2.classList.add('rprice');
            rprice2.textContent = "NT "+ClothingInfos[max_pants - 1][3];
            result2.appendChild(rname2);
            result2.appendChild(rimg2);
            result2.appendChild(rprice2);
            resultdiv.appendChild(result2);

            resultdiv = document.querySelector('.sec3');
            const result3 = document.createElement('div');
            result3.classList.add('ritem');
            const rname3 = document.createElement('span');
            rname3.classList.add('rname');
            rname3.textContent = ClothingInfos[max_others - 1][1];
            const rimg3 = document.createElement('img');
            rimg3.classList.add('rimg');
            rimg3.src = ClothingInfos[max_others - 1][2];
            const rprice3 = document.createElement('span');
            rprice3.classList.add('rprice');
            rprice3.textContent = "NT "+ClothingInfos[max_others - 1][3];
            result3.appendChild(rname3);
            result3.appendChild(rimg3);
            result3.appendChild(rprice3);
            resultdiv.appendChild(result3);

            resultdiv = document.querySelector('.sec4');
            resultdiv.textContent = "自由穿搭折扣(40% off): NT"+ ((ClothingInfos[max_shirt-1][3] + ClothingInfos[max_pants - 1][3] + ClothingInfos[max_others - 1][3]) * 0.6);
            
            function buyform() {
                const secondform = document.querySelector('#secondform');
                const user = document.querySelector('#user');
                const item1 = document.querySelector('#item1');
                const item2 = document.querySelector('#item2');
                const item3 = document.querySelector('#item3');
                const total = document.querySelector('#total');

                user.value = sessionStorage.getItem('userid');
                item1.value = max_shirt;
                item1p.value = ClothingInfos[max_shirt - 1][3] * 0.6;
                item2.value = max_pants;
                item2p.value = ClothingInfos[max_pants - 1][3] * 0.6;
                item3.value = max_others;
                item3p.value = ClothingInfos[max_others - 1][3] * 0.6;
                total.value = (ClothingInfos[max_shirt - 1][3] + ClothingInfos[max_pants - 1][3] + ClothingInfos[max_others - 1][3]) * 0.6;

                secondform.submit();
            }

            const buy = document.querySelector('.buy');
            buy.addEventListener('click', buyform);
            
    </script> 
    
    </body>
</html>