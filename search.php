<!DOCTYPE html>
<html>
        <head>
                <title>單身汪~pants</title>
                <link rel="stylesheet" href="CSS/shirt.css" />
                <script src="JS\allProductInfos.js"></script>
                <script src="JS\search.js" defer></script>

        </head>
        <body>
                <header class="H">
                        <div class="flex-item">
                        <a class="userBut" href="user.php">我的</a>
                        <a href="shirt.php">Shirts</a>
                        <a href="pants.php">Pants</a>
                        <a href="other.php">Others</a>
                        <a class="login"></a>
                        <nav class="navbar"></nav>
                        </div>
                </header>
                <div id="search-engine">
                        <form action="search.php" method="get">
                            搜尋商品: <input type="text" name="product-name">
                        </form>
                </div>

                <?php 
                        $search = $_GET["product-name"];
                        if(isset($search)) {
                                //echo $search;
                                require_once("DBconnection.php");
                                $sql = "SELECT * FROM `stock` WHERE name like '%".$search."%'";
                                $result = $link->query($sql);
                                $i = 0;
                                while($row = $result->fetch_assoc()) {
                                        $result_NO[$i] = $row["NO"];
                                        $result_stock[$i] = $row["quantity"];
                                        $i++;
                                }
                        } else {
                                //echo "NO QUERY!";
                        }
                ?>

                <section class="section">
                        <div class="wrap">
                                <span class="text">搜尋結果</span>
                                <div class="product_sec"></div>
                        </div>                             
                        <form class="hidden" method="POST" action="search.php" id="shirtmyform">
                        <input type="text" name="userid" id="user"/>
                        <input type="text" name="itemarr" id="item"/> 
                        <input type="text" name="NOarry" id="NOarry"/>
                        <input type="text" name="type" id="type"/>
                        <input type="text" name="category" id="category"/>
                        </form>

                        <div class="check">
                        <button id="AddtoCart">放到購物車</button>
                        <span class="hidden" id="SuccessBuy">成功!</span>
                        <a href="shopping.php">前往購物車</a>
                        </div>
                        
                </section>
                
               

                <script type = "text/javascript">
                        let qresult_NO = <?php echo json_encode($result_NO); ?>;
                        let qresult_stock = <?php echo json_encode($result_stock); ?>;
                        let i = parseInt("<?php echo $i?>");
                        
                        const wrap = document.querySelector('.wrap');
                        const searchbox = document.querySelector('.product_sec');

                        for(let k = 0; k < i; k++) {
                                const productcontainer = document.createElement('div');
                                productcontainer.classList.add('productcontainer');
                                searchbox.appendChild(productcontainer);

                                const product = document.createElement('div');
                                product.classList.add('product');
                                product.dataset["index"] = ClothingInfos[qresult_NO[k] - 1][0];
                                productcontainer.appendChild(product);

                                const namecontainer = document.createElement('div');
                                namecontainer.classList.add('namecontainer');
                                const name = document.createElement('span');
                                name.classList.add('name');
                                namecontainer.appendChild(name);
                                name.textContent = ClothingInfos[qresult_NO[k] - 1][1];
                                product.appendChild(namecontainer);

                                const newimg = document.createElement('img');
                                newimg.classList.add('productimg');
                                newimg.src = ClothingInfos[qresult_NO[k] - 1][2];
                                product.appendChild(newimg);

                                const pricecontainer = document.createElement('span');
                                pricecontainer.textContent = "價格: ";
                                pricecontainer.classList.add('pricecontainer');
                                const price = document.createElement('span');
                                price.classList.add('price');
                                price.textContent = ClothingInfos[qresult_NO[k] - 1][3];
                                pricecontainer.appendChild(price);
                                product.appendChild(pricecontainer);

                                const newminusimg = document.createElement('img');
                                newminusimg.classList.add('minusbut');
                                newminusimg.src = "image/minus.png";

                                const newplusimg = document.createElement('img');
                                newplusimg.classList.add('plusbut');
                                newplusimg.src = "image/plus.png";

                                const quancontainer = document.createElement('span');
                                quancontainer.classList.add('quancontainer');
                                quancontainer.appendChild(newminusimg);
                                const quan = document.createElement('span');
                                quan.classList.add('quan');
                                quan.textContent = 0;
                                quancontainer.appendChild(quan);
                                quancontainer.appendChild(newplusimg);
                                product.appendChild(quancontainer);
                                
                                product.dataset["stock"] = qresult_stock[k]; //對於product加一個dataset: index
                                const stock = document.createElement('span');
                                stock.classList.add('stock');
                                stock.textContent = "庫存: " + qresult_stock[k];
                                product.appendChild(stock);



                                /*
                                const divcontainer = document.createElement('div');
                                divcontainer.classList.add('productcontainer');
                                
                                const newdiv = document.createElement('div');
                                newdiv.classList.add('product');
                                
                                const name = document.createElement('span');
                                name.classList.add('name');
                                name.textContent = ClothingInfos[qresult_NO[k] - 1][1];

                                const image = document.createElement('img');
                                image.src = ClothingInfos[qresult_NO[k] - 1][2];

                                const price = document.createElement('span');
                                price.classList.add('price');
                                price.textContent = "價格: " + ClothingInfos[qresult_NO[k] - 1][3];

                                newdiv.appendChild(name);
                                newdiv.appendChild(image);
                                newdiv.appendChild(price);
                                divcontainer.appendChild(newdiv);
                                wrap.appendChild(divcontainer);
                                */
                        }
                </script>


                <footer class="footer"></footer>
        </body>
</html>