//把localstorage中的數量與價格抓到這邊印出

//按下<時把數量減1
var item=[];
var pricearry=[];
var NOarry=[];
function minusQuan(event) {
    const minustarget = event.currentTarget.dataset.index;
    var prodtoprint = JSON.parse(localStorage.getItem('productTimes'));
    if(prodtoprint[minustarget] - 1 >= 0) prodtoprint[minustarget]--;
    localStorage.setItem('productTimes', JSON.stringify(prodtoprint));
    change();
}
//按下>時把數量減1
function plusQuan(event) {
    const plustarget = event.currentTarget.dataset.index;
    var prodtoprint = JSON.parse(localStorage.getItem('productTimes'));
    prodtoprint[plustarget]++;
    localStorage.setItem('productTimes', JSON.stringify(prodtoprint));
    change();
}


function change() {
    const whosecart = document.querySelector('#whoseCart #user-id');
    if(sessionStorage.getItem('userid')) {
        whosecart.textContent = sessionStorage.getItem('userid')+"的";
    } else {
        whosecart.innerHTML = "";
    }

    
    const total = document.getElementById('subtotal');

    //var totaltocart = JSON.parse(localStorage.getItem('cartPrice')); //新增的金額
    var pretotal = JSON.parse(localStorage.getItem('preTotal')); //原本的總額

    var prodtoprint = JSON.parse(localStorage.getItem('productTimes'));
   // console.log(prodtoprint);

    const products = document.getElementById('products');
    products.innerHTML = '';
    for (let index in prodtoprint) {  //每一個index的數量 {"1": 2,...}
        var productDiv = document.createElement('div');
        productDiv.classList.add('product-div');
        products.appendChild(productDiv);

        var DivNameTag = document.createElement('span');
        DivNameTag.classList.add('name');
        DivNameTag.textContent = ClothingInfos[index-1][1];  //名稱
        productDiv.appendChild(DivNameTag);

        var imgTag = document.createElement('img');
        imgTag.src = ClothingInfos[index-1][2];  //圖片url
        productDiv.appendChild(imgTag);

        //創建 "< 數量 >" 的html 並且listen加減數量的event
        var quancontainer = document.createElement('div');
        quancontainer.classList.add('quancontainer');
        var minusimg = document.createElement('img');
        minusimg.src = 'image/minus.png';
        minusimg.dataset.index = index;
        var plusimg = document.createElement('img');
        plusimg.src = 'image/plus.png';
        plusimg.dataset.index = index;
        var quanTag = document.createElement('span');
        quanTag.classList.add('quan');
        quanTag.textContent = prodtoprint[index];
        quancontainer.appendChild(minusimg);
        quancontainer.appendChild(quanTag);
        quancontainer.appendChild(plusimg);
        productDiv.appendChild(quancontainer);
        minusimg.addEventListener('click', minusQuan);
        plusimg.addEventListener('click', plusQuan);

        var priceTag = document.createElement('span');
        priceTag.classList.add('price');
        priceTag.textContent = "價格: " + prodtoprint[index] * ClothingInfos[index-1][3];
        productDiv.appendChild(priceTag);
        
        //console.log(prodtoprint[1]);
        item[index-1]=prodtoprint[index];  //數量
        NOarry[index-1]=index;   
        pricearry[index-1]=prodtoprint[index] * ClothingInfos[index-1][3];
        
        // console.log(index + " " + prodtoprint[index]);
        //console.log(selectProd);

        pretotal += prodtoprint[index] * ClothingInfos[index-1][3];  //所有的價格
    }

    // console.log("total: " + totaltocart);
    // console.log(pretotal);

    
    //localStorage.setItem('preTotal', JSON.stringify(pretotal));
    //localStorage.setItem('cartPrice', '0');

    //var quan = JSON.parse(localStorage.getItem('cartQuan'));
    //if (quan === null) quan = 0;

    
    if (total) total.textContent = pretotal;

    //if (itemcount) console.log(itemcount.textContent);
    //console.log("A" + JSON.parse(localStorage.getItem('tempPrice')));
}

//按下時將購物車價格、數量歸0
function removeCart() {
    
    const total = document.getElementById('subtotal');
    const prod = document.getElementById('products');
    prod.innerHTML = '';

    //將紀錄次數的{}歸0還有總金額也歸0
    localStorage.setItem('preTotal', '0');
    //localStorage.setItem('cartQuan', '0');
    localStorage.removeItem('productTimes');

    //totalquan = 0;

    total.textContent = '0';
    const form = document.querySelector('#remove');
    const user = document.querySelector('#remove #user');
    user.value = sessionStorage.getItem('userid');
    form.submit();
}

function checkCart() {
    console.log(item);

    //user.value = sessionStorage.getItem('userid');
    //console.log(user.value);
    const form = document.querySelector('#myform');
    const user = document.querySelector('#myform #user');
    const items = document.querySelector('#myform #item');
    const NOs = document.querySelector('#myform #NO');
    const price = document.querySelector('#myform #price');
    const totalprice = document.querySelector('#myform #totalprice');
    const total = document.getElementById('subtotal');
    
    user.value = sessionStorage.getItem('userid');
    items.value = JSON.stringify(item);
    NOs.value = JSON.stringify(NOarry);
    price.value = JSON.stringify(pricearry);
    totalprice.value = total.textContent;

    localStorage.setItem('preTotal', '0');
    localStorage.removeItem('productTimes');
    

    //這邊做的事是: 按下結帳時 會修改在shopping.php裡面的form(先隱藏)
    //然後把裡面的input value修改 最後用submit將表單送給ordertodb去進行query

    //console.log(user.value);

    form.submit();
}

function gotoshirt() {
    window.location.href = "shirt.php";
}

const removeBut = document.querySelector('.B .removeBut');
if (removeBut) removeBut.addEventListener('click', removeCart);

const checkBut = document.querySelector('.B .checkBut');
if (checkBut) checkBut.addEventListener('click', checkCart);

const gotoshirtBut = document.querySelector('.B .gotoshirtBut');
if (gotoshirtBut) gotoshirtBut.addEventListener('click', gotoshirt);

change();