
// ======================== SCROLL NAVBAR STARTS =======================//

var header = $('#sticky_nav');

$(window).scroll(function () {

  var scroll = $(window).scrollTop();

  if (scroll >= 556) {

    $("#sticky_nav").css({ "border-bottom": "1px solid #FAF3ED" });
    $(".search-cover").css({ "top": "94px" });
    // $(".position-right").css({ "margin-top": "20px" });
    header.addClass('fixed');
    header.fadeIn(1500);

  } else {

    $("#sticky_nav").css({ "border-bottom": "" });
    $(".search-cover").css({ "top": "" });
    $(".position-right").css({ "margin-top": "" });
    header.removeClass('fixed');
      // header.slideUp(3000);

  }

  // $("#my_element")[0].scrollIntoView();
 
});

// $(document).on('click','', function () {
  
//   var my_element = document.getElementById("my_element");

//   my_element.scrollIntoView({
//     behavior: "smooth",
//     block: "start",
//     inline: "nearest",
//     position: "relative"
//   });


// })

  



// $(window).scroll(function () {
 

//   var scroll = $(window).scrollTop();

//   if (scroll >= 0) {

//     var my_element = document.getElementById("my_element");

//     my_element.scrollIntoView({
//       behavior: "smooth",
//       block: "start",
//       inline: "nearest",
//       position: "relative"
//     });

//   } 

// })



// ======================== SCROLL NAVBAR ENDS =======================//

// ======================= SLIDERS CODE ===========================//

jQuery("#carousel").owlCarousel({
  autoplay: true,
  rewind: true, /* use rewind if you don't want loop */
  margin: 20,
   /*
  animateOut: 'fadeOut',
  animateIn: 'fadeIn',
  */
// 

  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
//   nav: true,
  responsive: {
    0: {
      items: 1
    },

    600: {
      items: 1
    },

    1024: {
      items: 1
    },

    1366: {
      items: 1
    }
  }
});


jQuery("#our-course").owlCarousel({
  autoplay: true,
  rewind: true, /* use rewind if you don't want loop */
  margin: 20,
   /*
  animateOut: 'fadeOut',
  animateIn: 'fadeIn',
  */
// 

  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
//   nav: true,
  responsive: {
    0: {
      items: 1
    },

    600: {
      items: 1
    },
    992: {
      items: 2
    },
    1024: {
      items: 3
    },

    1366: {
      items: 3
    }
  }
});


jQuery("#carousel-enjoy").owlCarousel({
  autoplay: true,
  rewind: true, /* use rewind if you don't want loop */
  margin: 30,
    /*
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
    */
  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,

  //   nav: true,
  responsive: {
    0: {
      items: 1
    },

    576: {
      items: 2
    },

    768: {
      items: 3
    },

    992: {
      items:3
    },

    1366: {
      items: 4
    }
  }

});




jQuery("#logo-carousel").owlCarousel({
  autoplay: true,
  rewind: true, /* use rewind if you don't want loop */
  margin: 30,
  /*
  animateOut: 'fadeOut',
  animateIn: 'fadeIn',
  */

  dots: false,

  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
  //   nav: true,
  responsive: {
    0: {
      items: 1
    },

    576: {
      items: 3
    },

    768: {
      items: 4
    },

    992: {
      items:5
    },

    1366: {
      items: 5
    }
  }
});


jQuery("#carousel-what").owlCarousel({
  autoplay: true,
    rewind: true, /* use rewind if you don't want loop */
  margin: 30,
    /*
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
    */

  dots: false,

  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
    //   nav: true,
  responsive: {
    0: {
      items: 1
    },

    576: {
      items: 1
    },

    768: {
      items: 2
    },

    992: {
      items:3
    },

    1366: {
      items: 3
    }
  }
});


$("#carousel-testimonials").owlCarousel({
    autoplay: true,
    rewind: true, /* use rewind if you don't want loop */
    margin: 30,
    /*
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
    */

  dots: true,

  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
    // nav: true,

  responsive: {
    0: {
      items: 1
    },

    576: {
      items: 1
    },

    768: {
      items: 2
    },

    992: {
      items:3
    },

    1366: {
      items: 3
    }
  }
});



jQuery("#related-blog").owlCarousel({
  autoplay: true,
  rewind: true, /* use rewind if you don't want loop */
  margin: 20,
   /*
  animateOut: 'fadeOut',
  animateIn: 'fadeIn',
  */
// 
  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
//   nav: true,
  responsive: {
    0: {
      items: 1
    },

    600: {
      items: 2
    },

    1024: {
      items: 4
    },

    1366: {
      items: 4
    }
  }
});

// ======================= SLIDERS CODE ===========================//

$(document).on('click','#basic-addon2',function(event){
  event.preventDefault();
  var url ="https://tns.tzisolutions.com/source/subscribe_email.php";
  var email = $('#subscribe-email').val();

  if(email!=""){

   var emailReg = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
   var test = emailReg.test(email);
   if(test){

    $.ajax({
      url:url,
      type:"POST",
      data:{'email':email},
      success:function(result){

        if(result==200){
          sweet_alert("success","Thank You for contacting us");
        }if(result==300){
          sweet_alert("error","something went wrong");
        }if(result==400){
          sweet_alert("info","Email is Empty");
        }
        
      }
    });

  }else{
    
    sweet_alert("info","Not validate email addresses");

  }

}else{

  sweet_alert("info","Email is Empty");

}

});

function sweet_alert(icon,title){

  Swal.fire({
    position: 'center',
    icon: icon,
    title: title,
    showConfirmButton: false,
    timer: 1500
  })

}





