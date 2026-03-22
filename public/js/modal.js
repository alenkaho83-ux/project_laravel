let productsModal = document.getElementById('productsModal'),
modalBody = document.querySelector(".modal-body"),
closeBtns = document.querySelectorAll('[data-dismiss="modal"]');
// console.log(closeBtns);
closeBtns.forEach(item=>item.addEventListener('click',closeModal));

function openModal(e){
let img = e.target.src;
console.log(img);
productsModal.classList.add('show');
document.body.classList.add('modal-open');
productsModal.style.display = 'block';
productsModal.style.opacity = 1;

modalBody.innerHTML = `<p> <img width="500" height="500" src="${img}" alt=""/></p>`;
}

function closeModal(){
productsModal.classList.remove('show');
productsModal.style.display = 'none';
document.body.classList.remove('modal-open');
modalBody.innerHTML="";
}