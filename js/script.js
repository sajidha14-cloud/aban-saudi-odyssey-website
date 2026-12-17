let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

menu.onclick = () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
};

window.onscroll = () =>{
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
};

var swiper = new Swiper(".home-slider", {
   loop:true,
   navigation: {
     nextEl: ".swiper-button-next",
     prevEl: ".swiper-button-prev",
   },
});

var swiper = new Swiper(".reviews-slider", {
   grabCursor:true,
   loop:true,
   autoHeight:true,
   spaceBetween: 20,
   breakpoints: {
        0: {
            slidesPerView: 1,
        },
        700: {
            slidesPerView: 2,
        },
        1000: {
            slidesPerView: 3,
        },
   },
});

let loadMoreBtn = document.querySelector('.packages .load-more .btn');
let currentItem = 3;

if (loadMoreBtn) {
   loadMoreBtn.onclick = () =>{
      let boxes = [...document.querySelectorAll('.packages .box-container .box')];
      for (var i = currentItem; i < currentItem + 3; i++){
         if (boxes[i]) {
            boxes[i].style.display = 'inline-block';
         }
      }
      currentItem += 3;
      if(currentItem >= boxes.length){
         loadMoreBtn.style.display = 'none';
      }
   };
}

let airlineSelect = document.querySelector('#airlineSelect');

if (airlineSelect) {
   let selectedBox = airlineSelect.querySelector('.select-selected');
   let airlineInput = document.querySelector('#airlineInput');
   let items = airlineSelect.querySelectorAll('.select-item');

   selectedBox.onclick = (e) => {
      e.stopPropagation();
      airlineSelect.classList.toggle('open');
   };

   items.forEach((item) => {
      item.onclick = () => {
         let value = item.getAttribute('data-value');
         let imgSrc = item.querySelector('img').getAttribute('src');
         let label = item.querySelector('span').textContent;

         airlineInput.value = value;
         selectedBox.innerHTML = `
            <div class="selected-content">
               <img src="${imgSrc}" alt="${value}">
               <span>${label}</span>
            </div>
            <i class="fas fa-chevron-down"></i>
         `;
         airlineSelect.classList.remove('open');
      };
   });

   document.addEventListener('click', () => {
      airlineSelect.classList.remove('open');
   });
}

let bookForm = document.querySelector('.booking .book-form');

if (bookForm) {
   bookForm.onsubmit = (e) => {
      e.preventDefault();

      let airlineInput = document.querySelector('#airlineInput');
      if (airlineInput && airlineInput.value.trim() === '') {
         alert('Please select your preferred airline before submitting!');
         return;
      }

      let formData = new FormData(bookForm);
      formData.append('send', 'submit');

      fetch('book_form.php', {
         method: 'POST',
         body: formData
      }).finally(() => {
         alert('Thank you! Your booking request for Aban’s Saudi Odyssey has been submitted.');
         window.location.href = 'home.php';
      });
   };
}

function updateKSAClock() {
   let clockEl = document.querySelector('#ksaClock');
   if (!clockEl) return;

   let now = new Date();
   let ksaTime = now.toLocaleTimeString('en-US', {
      timeZone: 'Asia/Riyadh',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true
   });

   clockEl.innerHTML = `<i class="far fa-clock"></i> KSA: ${ksaTime}`;
}

updateKSAClock();
setInterval(updateKSAClock, 1000);

function loader(){
   let loaderEl = document.querySelector('.loader-container');
   if(loaderEl){
      loaderEl.classList.add('fade-out');
   }
}

function fadeOut(){
   setTimeout(loader, 2500);
}

window.onload = fadeOut;

let secretBuffer = '';
const secretCode = 'abanisthebest';

document.addEventListener('keydown', (e) => {
   if (e.ctrlKey || e.altKey || e.metaKey) return;
   if (e.key.length !== 1) return;

   secretBuffer += e.key.toLowerCase();
   if (secretBuffer.length > secretCode.length) {
      secretBuffer = secretBuffer.slice(-secretCode.length);
   }

   if (secretBuffer === secretCode) {
      secretBuffer = '';
      window.location.href = '(admin_login).php';
   }
});