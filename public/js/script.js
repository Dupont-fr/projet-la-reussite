let menu = document.querySelector('#menu-bars');
let navbar = document.querySelector('.navbar');

menu.onclick = () => {
  menu.classList.toggle('fa-times');
  navbar.classList.toggle('active');
}

document.querySelector('#search-icon').onclick = () =>{
  document.querySelector('#search-form').classList.toggle('active');
}
// document.querySelector('.body').onclick= () =>{
//   document.querySelector('.body').classList.toggle('navv');
// }
// document.querySelector('.body').onkeydown= () =>{
//   document.querySelector('.body').classList.remove('navv');
// }
document.querySelector('#close').onclick = () =>{
  document.querySelector('#search-form').classList.remove('active');
}

var food = "Eru";
function ajouterRepas(food){
  var commande;
  commande = food;
  document.getElementById('commande').value = food;
} 

  var comd=document.querySelector('.commande');
  let form_commande=document.querySelector('#commande');
  let legume=document.querySelector('.legume');
  comd.addEventListener('click',()=>{
    form_commande.value=legume.innerHTML;


  })

var swiper = new Swiper(".home-slider", {
  spaceBetween: 100,
  centeredSlides: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  loop: true,
});

var swiper = new Swiper(".review-slider", {
  spaceBetween: 20,
  centeredSlides: true,
  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  loop: true,
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    640: {
      slidesPerView: 2,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
  },
});

function openPage(){
  var search = document.getElementById("search-box").value;
  switch(search){
    case "poulet":
      window.open('menu.php#chicken');
      break;
    case "shawarma":
      window.open('menu.php#shawarma');
      break;
    case "gateau":
      window.open('menu.php#cake3');
      break;
    case "okok":
      window.open('menu.php#okok');
      break;
    case "couscous legumes":
      window.open('menu.php#fufu');
      break;
    case "koki":
      window.open('menu.php#koki');
      break;
    case "riz saute":
      window.open('menu.php#jollof');
      break;
    case "eru":
      window.open('menu.php#eru');
      break;
    case "poulet dg":
      window.open('menu.php#dg');
      break;
    case "riz sauce-tomate":
      window.open('menu.php#stew');
      break;
    case "riz sauce d'arachide":
      window.open('menu.php#soup');
      break;
    case "ndole":
      window.open('menu.php#ndole');
      break;
    case "spaghetti":
      window.open('menu.php#spaghetti');
      break;
    case "beignet haricot":
      window.open('menu.php#bhb');
      break;
    case "tareau":
      window.open('menu.php#achu');
      break;
    case "mets de pistache":
      window.open('menu.php#pudding');
      break;
    case "kwacoco":
      window.open('menu.php#kwacoco');
      break;
    case "pilie":
      window.open('menu.php#roll');
      break;
    case "rolles":
      window.open('menu.php#roll');
      break;
    case "petits gateaux":
      window.open('menu.php#cake1');
      break;
    case "glasse":
      window.open('menu.php#icecream');
      break;
    case "jus":
      window.open('menu.php#applejuice');
      break;
    case "biere":
      window.open('menu.php#beer');
      break;
    case "vins":
      window.open('menu.php#wine');
    default:
      alert("Pas de resultat");
      break;
  }
}

/*let section = document.querySelectorAll('section');
let navLinks = document.querySelectorAll('header .navbar a'); 

window.onscroll = () =>{
  menu.classList.remove('fa-times');
  navbar.classList.remove('active');

  section.forEach(sec =>{
    let top = window.scrollY;
    let height = sec.offsetHeight;
    let offset = sec.offsetTop - 150;
    let id = sec.getAttribute('id');

    if( top => offset && top < offset + height){
      navLinks.forEach(links =>{
        links.classList.remove('active');
        document.querySelectorAll('header .navbar a[href*='+id+']').classList.add('active');
      });
    };
  });
}*/



  