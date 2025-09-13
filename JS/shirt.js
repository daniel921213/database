//當按下要哪件衣服時 會把價格、數量存起來 應該說我現在這邊要印的方式就是 我會去record裡面找最多數倆的type先印然後剩下的舊照印 所以我會用到的參數
//就是ClothingInfos[i][4] !== "男生長袖" 類似這樣 阿JS怎麼取資料庫 又是一件惱人的事
//在php把query的結果存到php陣列 然後把陣列用json類似的方式傳給js變數(可以用session.storage傳到特定變數) 你在這裡就可以getitem了 我等等看喔 我縣看我的price有沒有出來
var itemarry=[];
var typearry=[];
var NOarry=[];
var categoryarry=[];
function create(i,wrap){
        const productcontainer = document.createElement('div');
        productcontainer.classList.add('productcontainer');
        wrap.appendChild(productcontainer);

        const product = document.createElement('div');
        product.classList.add('product');
        product.dataset["index"] = ClothingInfos[i][0];
        productcontainer.appendChild(product);

        const namecontainer = document.createElement('div');
        namecontainer.classList.add('namecontainer');
        const name = document.createElement('span');
        name.classList.add('name');
        namecontainer.appendChild(name);
        name.textContent = ClothingInfos[i][1];
        product.appendChild(namecontainer);

        const newimg = document.createElement('img');
        newimg.classList.add('productimg');
        newimg.src = ClothingInfos[i][2];
        product.appendChild(newimg);

        const pricecontainer = document.createElement('span');
        pricecontainer.textContent = "價格: ";
        pricecontainer.classList.add('pricecontainer');
        const price = document.createElement('span');
        price.classList.add('price');
        price.textContent = ClothingInfos[i][3];
        pricecontainer.appendChild(price);
        product.appendChild(pricecontainer);
        const newminusimg = document.createElement('img');
        newminusimg.classList.add('minusbut');
        newminusimg.src = "image/minus.png";

        const newplusimg = document.createElement('img');
        newplusimg.classList.add('plusbut');
        newplusimg.src = "image/plus.png";

        const quancontainer = document.createElement('span');
        //quancontainer.textContent = "選擇數量: ";
        quancontainer.classList.add('quancontainer');
        quancontainer.appendChild(newminusimg);
        const quan = document.createElement('span');
        quan.classList.add('quan');
        quan.textContent = 0;
        quancontainer.appendChild(quan);
        quancontainer.appendChild(newplusimg);
        product.appendChild(quancontainer);  
}
function createShirts(fashion_container) {
    const wrap = document.querySelector('.wrap');
    for(let i = 0; i < ClothingInfos.length; i++) {
        if(ClothingInfos[i][4] !== "clothing") continue;
              create(i,fashion_container);
    }    
}
function getRandom(min,max){
    return Math.floor(Math.random()*(max-min+1))+min;
};
//登出按鈕的時候 按下要改變登入狀態
function logout(event) {
    const logoutbutton = event.currentTarget;
    logoutbutton.removeEventListener('click',logout);
    sessionStorage.removeItem('login');  //將登入狀態刪掉
}
//改變登出登入的按鈕
const loginbutton = document.querySelector('.login');
const status = sessionStorage.getItem('login');
if(status !== '1')  { //沒有登入
    loginbutton.textContent = "登入";
    loginbutton.href = "login.php";

    const foryou = document.querySelector('#foryou');
    foryou.classList.add('hidden');

    const recommend_container = document.createElement('div');
    const wrap = document.querySelector('.wrap');
    recommend_container.classList.add('product_sec');
    //recommend_container.textContent = "為您推薦";
    const recommend_text = document.createElement('span');
    recommend_text.textContent = "為您推薦";
    recommend_text.classList.add('text');
    wrap.appendChild(recommend_text);
    
    for(let i = 0; i < 3; i++) {
        rand=getRandom(0,53);
        create(rand,recommend_container);
    }
    wrap.appendChild(recommend_container);

    const fashion_container = document.createElement('div');
    fashion_container.classList.add('product_sec');
    const fashion_text = document.createElement('span');
    fashion_text.textContent = "流行商品";
    fashion_text.classList.add('text');
    wrap.appendChild(fashion_text);
    wrap.appendChild(fashion_container); 
    createShirts(fashion_container);
} else {
    loginbutton.textContent = "登出";
    loginbutton.addEventListener('click', logout);
    loginbutton.href = "logout.php";

    const foryou = document.querySelector('#foryou');
    foryou.classList.remove('hidden');
    
    const wrap = document.querySelector('.wrap');
    const recommend_container = document.createElement('div');
    recommend_container.classList.add('product_sec');
    const recommend_text = document.createElement('span');
    recommend_text.textContent = "為您推薦";
    recommend_text.classList.add('text');
    wrap.appendChild(recommend_text);
    console.log(max_category)
    for(let i = 0; i < 3; i++) {
       if(max_category==="男生長袖")rand=getRandom(0,17);
       else if(max_category==="男生大衣")rand=getRandom(18,25);
       else if(max_category==="女生長袖")rand=getRandom(26,39);
       else if(max_category==="女生大衣")rand=getRandom(40,53);
       create(rand,recommend_container);
    }
    wrap.appendChild(recommend_container);

    const fashion_container = document.createElement('div');
    fashion_container.classList.add('product_sec');
    const fashion_text = document.createElement('span');
    fashion_text.textContent = "流行商品";
    fashion_text.classList.add('text');
    wrap.appendChild(fashion_text);
    wrap.appendChild(fashion_container); 
    createShirts(fashion_container);
}
//console.log(max_category);

function shoppingplus(event) {
    const plusimg = event.currentTarget;
    const plusimg_product = plusimg.closest('.product');

    //const product_index = plusimg_product.dataset["index"];

    let quan = parseInt(plusimg_product.querySelector('.quan').textContent);

    const check_stock = parseInt(plusimg_product.dataset["stock"]);
    //console.log(check_stock);
    if(quan + 1 <= check_stock) {
        quan = quan + 1;
        if (!chooseProducts[plusimg_product.dataset.index]) chooseProducts[plusimg_product.dataset.index] = 1;
        else chooseProducts[plusimg_product.dataset.index]++;
    } else alert('庫存不足');

    console.log(chooseProducts);

    plusimg_product.querySelector('.quan').textContent = quan;
}

function shoppingminus(event) {
    const minusimg = event.currentTarget;
    const minusimg_product = minusimg.closest('.product');

    //const product_index = plusimg_product.dataset["index"];

    let quan = parseInt(minusimg_product.querySelector('.quan').textContent);

    //console.log(check_stock);
    if(quan - 1 >= 0) {
        quan = quan - 1;
        if (chooseProducts[minusimg_product.dataset.index] >= 0) chooseProducts[minusimg_product.dataset.index]--;
    } else alert('數量不得小於0');

    console.log(chooseProducts);

    minusimg_product.querySelector('.quan').textContent = quan;
}

function shoppingget(event) {
    const choose = event.currentTarget;
    //以下兩行是每個編號的衣服分別選了幾次

    //console.log(chooseProducts);

    //const price = ClothingInfos[choose.dataset.index][3];
    var quan = parseInt(choose.querySelector('.quan').textContent);
    //console.log(price);

    //totalPrice += price;
    const check_stock = parseInt(choose.dataset["stock"]);
    //console.log(check_stock);
    if(quan + 1 <= check_stock) {
        quan = quan + 1;
        if (!chooseProducts[choose.dataset.index]) chooseProducts[choose.dataset.index] = 1;
        else chooseProducts[choose.dataset.index]++;
    } else alert('庫存不足');
    choose.querySelector('.quan').textContent = quan;  //改變衣服選擇的數量(+1)

    //   var p = JSON.parse(localStorage.getItem('tempPrice'));
    //   p += price;
    //   localStorage.setItem('tempPrice', JSON.stringify(p));
}

//按下放到購物車的按鈕時 把shirt中的變數初始化（localstorage可以把變數的值存下來，就算重整也沒差）
//有getItem setItem的方法，這邊用JSON的stringify和parse來轉換字串與整數
function checkProcess() {
    var loginstatus = sessionStorage.getItem('login');
    if(loginstatus !== '1') {  //如果沒有登入的情況下，會導向到login的頁面
        if (!localStorage.getItem('productTimes')) {
            localStorage.setItem('productTimes', JSON.stringify(chooseProducts));
            //  console.log(localStorage.getItem('productTimes'));
        } else {
            var prechooseProducts = JSON.parse(localStorage.getItem('productTimes'));
            for (let index in chooseProducts) { //preochooseProducts:上一次選的數量 chooseProducts:這次選的
                if (prechooseProducts[index]) prechooseProducts[index] += chooseProducts[index];
                else prechooseProducts[index] = chooseProducts[index];
            }
            localStorage.setItem('productTimes', JSON.stringify(prechooseProducts));
            //console.log(localStorage.getItem('productTimes'));

        }
        window.location.href = 'login.php';
    }  else cart();
}

function cart() {
    if (!localStorage.getItem('productTimes')) {
        localStorage.setItem('productTimes', JSON.stringify(chooseProducts));
        //  console.log(localStorage.getItem('productTimes'));
    } else {
        var prechooseProducts = JSON.parse(localStorage.getItem('productTimes'));
        for (let index in chooseProducts) { //preochooseProducts:上一次選的數量 chooseProducts:這次選的
            if (prechooseProducts[index]) prechooseProducts[index] += chooseProducts[index];
            else prechooseProducts[index] = chooseProducts[index];
            NOarry[index]=index
            itemarry[index]=prechooseProducts[index];
            typearry[index]=ClothingInfos[index-1][4];
            categoryarry[index]=ClothingInfos[index-1][5];
        }
        localStorage.setItem('productTimes', JSON.stringify(prechooseProducts));
        //console.log(localStorage.getItem('productTimes'));
        const form = document.querySelector('#shirtmyform');
        const user = document.querySelector('#shirtmyform #user');
        const items = document.querySelector('#shirtmyform #item');
        const NOs = document.querySelector('#shirtmyform #NOarry');
        const type = document.querySelector('#shirtmyform #type');
        const category = document.querySelector('#shirtmyform #category');

        user.value = sessionStorage.getItem('userid');
        items.value = JSON.stringify(itemarry);
        NOs.value = JSON.stringify(NOarry);
        type.value = JSON.stringify(typearry);
        category.value = JSON.stringify(categoryarry);

        form.submit();
    }

    //localStorage.setItem('cartPrice', JSON.stringify(totalPrice));
    // console.log(JSON.parse(localStorage.getItem('cartPrice')));
    //totalPrice = 0;

    //將所有數量歸0
    for (const prod of allprod) {
        const resetQuan = prod.querySelector('.quan');
        if (resetQuan) {
            totalquan += parseInt(resetQuan.textContent);
            resetQuan.textContent = 0;
        }
    }

    if(totalquan === 0) {
        const successbuy = document.getElementById('SuccessBuy');
        successbuy.classList.remove("hidden");
        successbuy.textContent = "請選擇商品";
    } else {  //商品數量!=0
        const successbuy = document.getElementById('SuccessBuy');
        successbuy.classList.remove("hidden");
        successbuy.textContent = "成功加入購物車";
        
        totalquan = 0;
    }
    //console.log('quan: ' + totalquan);
}

//createShirts();

/*const allprod = document.querySelectorAll('.wrap .product');
for (const prod of allprod) {
    prod.addEventListener('click', shoppingget);
}*/

const allprod = document.querySelectorAll('.wrap .product');
const allprodplus = document.querySelectorAll('.product .plusbut');
for(const plus of allprodplus) {
    plus.addEventListener('click', shoppingplus);
}

const allprodminus = document.querySelectorAll('.product .minusbut');
for(const minus of allprodminus) {
    minus.addEventListener('click', shoppingminus);
}

const AddtoCart = document.getElementById('AddtoCart');
if (AddtoCart) AddtoCart.addEventListener('click', checkProcess);
var totalPrice = 0; //總共選了多少錢的衣服
var totalquan = 0; //總共選了幾件
var chooseProducts = {};

const all_product_div = document.querySelectorAll('.product');
for(let pd of all_product_div) {
    //console.log(stock_num[pd.dataset["index"]]);
    pd.dataset["stock"] = stock_num[pd.dataset["index"]]; //對於product加一個dataset: index
    const stock = document.createElement('span');
    stock.classList.add('stock');
    stock.textContent = "庫存: " + stock_num[pd.dataset["index"]];
    pd.appendChild(stock);
}

function gotouser(event) {
    if(sessionStorage.getItem('login') !== '1') {
        event.currentTarget.href = "login.php";
    } else {
        event.currentTarget.href = "user.php";
    }
}


const userBut = document.querySelector('.userBut');
userBut.addEventListener('click', gotouser);

console.log(sessionStorage.getItem('login'));