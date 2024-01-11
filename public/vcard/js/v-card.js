//Use Strict Mode
(function($) {
  "use strict";

//Begin - Document Ready
$(document).ready(function(){


//==============___Menu & Pages Animation___================

var linkHome = 0;
var linkPage = '';
var linkHome2 = 0;
var linkPage2 = '';

function pageOn(){
    $('#main-menu').addClass('main-menu-pgactive');
    $('#section-home').addClass('section-vcardbody-pgactive');
    
    linkHome = 1;
}

function secPageOn(){
  $('#main-menu-2').addClass('main-menu-pgactive');
  $('#section-home-2').addClass('section-vcardbody-pgactive');    
  
   linkHome2 = 1;
}

function pageOff(){
    $('#meta .section-page-active').removeClass('section-page-active');
    $('#main-menu').removeClass('main-menu-pgactive');
    $('#section-home').removeClass('section-vcardbody-pgactive');

    linkHome = 0;
}

function secPageOff(){
  $('#loqal .section-page-active').removeClass('section-page-active');
    $('#main-menu-2').removeClass('main-menu-pgactive');
    $('#section-home-2').removeClass('section-vcardbody-pgactive');

  linkHome2 = 0;
}

$(".link-page").on('click', function(event){
  event.preventDefault();
  $('#main-menu .menuActive').removeClass('menuActive');  
  $(this).addClass('menuActive');
  linkPage = $(this).attr('href');
  $('#meta .section-page-active').removeClass('section-page-active');
  $(linkPage).addClass('section-page-active');
  pageOn();
});

$(".link-page-2").on('click', function(event){
  event.preventDefault();
  $('#main-menu-2 .menuActive').removeClass('menuActive');  
  $(this).addClass('menuActive');
  linkPage2 = $(this).attr('href');
  $('#loqal .section-page-active').removeClass('section-page-active');
  $(linkPage2).addClass('section-page-active');
  secPageOn();
});

$(".link-home").on('click', function(event){
  event.preventDefault();

  if (linkHome == 0) {
    // pageOn();
  }
  else if (linkHome == 1) {
    $('#main-menu .menuActive').removeClass('menuActive');
    $(this).addClass('menuActive');
    pageOff();
  }  
});

$(".link-home-2").on('click', function(event){
  event.preventDefault();

  if (linkHome2 == 0) {
    // pageOn();
  }
  else if (linkHome2 == 1) {
    $('#main-menu-2 .menuActive').removeClass('menuActive');
    $(this).addClass('menuActive');
    secPageOff();
  }  
});

   

//Mobile menu
function mobileMenu() {
  var x = document.getElementById("myLinks");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "block";
  }
}

$('#mobile-btn').on('click', function(){
  mobileMenu();
}); 

$('#myLinks a').on('click', function(){
  mobileMenu();
}); 



//End - Document Ready
});

//End - Use Strict mode
})(jQuery);