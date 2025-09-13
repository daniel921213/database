var itemarry=[];
var typearry=[];
var NOarry=[];
var categoryarry=[];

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
} else {
    loginbutton.textContent = "登出";
    loginbutton.addEventListener('click', logout);
    loginbutton.href = "logout.php";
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

function gotouser(event) {
    if(sessionStorage.getItem('login') !== '1') {
        event.currentTarget.href = "login.php";
    } else {
        event.currentTarget.href = "user.php";
    }
}


const userBut = document.querySelector('.userBut');
userBut.addEventListener('click', gotouser);