function shirtsboxchecked(event) {
    //console.log('hello');
    const shirtsbox = document.querySelector('#shirtsbox');
    const shirts_price = document.querySelector('#shirts-price');
    if(event.currentTarget.checked) {
        //console.log('checked');
        shirtsbox.value = 1;
        shirts_price.classList.remove('hidden');
    } else {
        shirtsbox.value = 0;
        shirts_price.classList.add('hidden');
    }
}

function pantsboxchecked(event) {
    //console.log('hello');
    const pantsbox = document.querySelector('#pantsbox');
    const pants_price = document.querySelector('#pants-price');
    if(event.currentTarget.checked) {
        //console.log('checked');
        pantsbox.value = 1;
        pants_price.classList.remove('hidden');
    } else {
        pantsbox.value = 0;
        pants_price.classList.add('hidden');
    }
}

function othersboxchecked(event) {
    //console.log('hello');
    const othersbox = document.querySelector('#othersbox');
    const others_price = document.querySelector('#others-price');
    if(event.currentTarget.checked) {
        //console.log('checked');
        othersbox.value = 1;
        others_price.classList.remove('hidden');
    } else {
        othersbox.value = 0;
        others_price.classList.add('hidden');
    }
}
function personalchecked(event) {
    //console.log('hello');
    const personal = document.querySelector('#personal');
    alluser.checked = false;
    if(event.currentTarget.checked) {
        personal.value = 1;
    } else {
        personal.value = 0;
    }
}
function alluserchecked(event) {
    //console.log('hello');
    const alluser = document.querySelector('#alluser');
    personal.checked = false;

    if(event.currentTarget.checked) {
        alluser.value = 1;
    } else {
        alluser.value = 0;
    }
}
function submitform() {
    const form = document.querySelector('#form');
    const user = document.querySelector('#form #id');
    user.value = sessionStorage.getItem('userid');
    form.submit();
    //form2.submit();
}


const pants_checkbox = document.querySelector('#pantsbox');
const shirts_checkbox = document.querySelector('#shirtsbox');
const others_checkbox = document.querySelector('#othersbox');
const personal = document.querySelector('#personal');
const alluser = document.querySelector('#alluser');

pants_checkbox.addEventListener('click', pantsboxchecked);
shirts_checkbox.addEventListener('click', shirtsboxchecked);
others_checkbox.addEventListener('click', othersboxchecked);
personal.addEventListener('click', personalchecked);
alluser.addEventListener('click', alluserchecked);

const submitbut = document.querySelector('.submitbut');
submitbut.addEventListener('click', submitform);