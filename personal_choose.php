<html>
    <head>
        <title>For You</title>
        <link rel="stylesheet" href="CSS/personal_choose.css" /><!-- 引入外部 CSS 樣式表 -->
        <script src="JS/personal_choose.js" defer></script><!-- 引入外部 JavaScript 腳本，並延遲執行 -->
    </head>
    <body>
        <div class="title">For You</div>
        <form action='second.php' method='post' id='form'>
        <input class="hidden" type="text" name="id" id="id"/>
        <div id="choose-box">
            <!--<div class="choose">
                 <form action='#' method='post'>
                    <span>Price:</span>
                    <select name='price'>
                        <option value='0'>200-400</option>
                        <option value='1'>400-600</option>
                        <option value='2'>600-800</option>
                        <option value='3'>800-1000</option>
                        <option value='4'>>= 1000</option>
                    </select>
                    <span>元</span>
                </form>
            </div>-->

            <div class="choose">
                <div class='choose-title'>Type(挑選想要被推薦的產品): </div>
                <div id = 'type-box'>
                    <input type='checkbox' id='shirtsbox' name='shirts' value='0'>衣服
                    <div id='shirts-price' class='hidden'>
                        <span>Price:</span>
                        <select name='price1'>
                            <option value='0'>200-400</option>
                            <option value='1'>400-600</option>
                            <option value='2'>600-800</option>
                            <option value='3'>800-1000</option>
                            <option value='4'>>= 1000</option>
                        </select>
                        <span>元</span>
                    </div>
                    </div>

                    <!-- 褲子類型選擇框 -->
                    <div id = 'type-box'>
                    <input type='checkbox' id='pantsbox' name='pants' value='0'>褲子
                        <div id='pants-price' class='hidden'>
                            <span>Price:</span>
                            <select name='price2'>
                                <option value='0'>200-400</option>
                                <option value='1'>400-600</option>
                                <option value='2'>600-800</option>
                                <option value='3'>800-1000</option>
                                <option value='4'>>= 1000</option>
                            </select>
                            <span>元</span>
                        </div>
                    </div>
                    
                    <!-- 配件類型選擇框 -->
                    <div id='type-box'>
                    <input type='checkbox' id='othersbox'name='others' value='0'>配件
                    <div id='others-price' class='hidden'>
                        <span>Price:</span>
                        <select name='price3'>
                            <option value='0'>200-400</option>
                            <option value='1'>400-600</option>
                            <option value='4'>>= 1000</option>
                        </select>
                        <span>元</span>
                    </div>
                    </div>
                    
                </form>
            </div>
            <!-- 第三個選擇框，基於個人或所有使用者的喜好進行選擇 -->
            <div class="choose">
                <div class='choose-title'>Based on... </div>
                <input type='checkbox' id='personal' name='personal' value='0'>個人喜好
                <input type='checkbox' id='alluser' name='alluser' value='0'>所有使用者喜好
            </div>
            
            <div class='submitbut'>submit</div>
        </div>
        </form>
    </body>
</html>