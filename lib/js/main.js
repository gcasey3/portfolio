'use strict';

const hamburger = document.querySelector('.hamburger');
const globalNav = document.querySelector('.globalNav');
const navItem = document.querySelectorAll('.globalNav__item a');
console.log(navItem);

hamburger.addEventListener('click', function() {
    this.classList.toggle('active');
    globalNav.classList.toggle('active');
    // document.body.classList.toggle('no-scroll');
});

navItem.forEach(function(item) {
    item.addEventListener('click', function() {
        hamburger.classList.remove('active');
        globalNav.classList.remove('active')
        // document.body.classList.remove('no-scroll');
    });
});

// smooth scrolling

$(document).ready(function() {
  $('a[href^="#"]').on('click', function(e) {
    e.preventDefault();
    var targetId = $(this).attr('href');
    var target = $(targetId);
    if (target.length) {
      var offset = $('.siteHeader').outerHeight();
      $('html, body').animate({
        scrollTop: target.offset().top - offset
      }, 600);
    }
  });

  // Scroll with offset if the page loads with a hash in URL
  if (window.location.hash) {
    var target = $(window.location.hash);
    if (target.length) {
      var offset = $('.siteHeader').outerHeight();
      // Use timeout to ensure elements are rendered
      setTimeout(function() {
        $(window).scrollTop(target.offset().top - offset);
      }, 100);
    }
  }
});




// gsap 

const tl1 = gsap.timeline();

tl1.from(".firstView__logo img", {
  duration: 1.4,
  scale: 0.8,
  opacity: 0,
  ease: "sine.out"
})
.from(".firstView__logoCatch img", {
  duration: 1.4,
  scale: 0.8,
  opacity: 0,
  ease: "sine.out"
}, "-=0.8");


// const tl = gsap.timeline();

// tl.from(".firstView__logo img", {
//   x: -80,
//   opacity: 0,
//   duration: 1,
//   ease: "power3.out"
// })
// .from(".firstView__logoCatch img", {
//   x: 80,
//   opacity: 0,
//   duration: 1,
//   ease: "power3.out"
// }, "-=0.6");


  gsap.registerPlugin(ScrollTrigger);

  // === My Design Section ===
  gsap.from(".myDesign__label", {
    scrollTrigger: {
      trigger: ".myDesign__label",
      start: "top 80%",
    },
    y: 50,
    opacity: 0,
    duration: 1,
  });

  gsap.from(".myDesign__title", {
    scrollTrigger: {
      trigger: ".myDesign__title",
      start: "top 80%",
    },
    y: 50,
    opacity: 0,
    duration: 1,
    delay: 0.2,
  });

  gsap.from(".myDesign__images img", {
    scrollTrigger: {
      trigger: ".myDesign__images",
      start: "top 85%",
    },
    y: 30,
    opacity: 0,
    duration: 0.8,
    stagger: 0.15,
  });

  gsap.from(".myDesign__text p", {
    scrollTrigger: {
      trigger: ".myDesign__text",
      start: "top 85%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
    stagger: 0.2,
  });


  // === My Works Section ===
  gsap.from(".myWorks h3", {
    scrollTrigger: {
      trigger: ".myWorks",
      start: "top 85%",
    },
    y: 50,
    opacity: 0,
    duration: 1,
    stagger: 0.2,
  });

  gsap.from(".myWorks img", {
    scrollTrigger: {
      trigger: ".myWorks",
      start: "top 85%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
    stagger: 0.2,
  });

  gsap.from(".myWorks h4", {
    scrollTrigger: {
      trigger: ".myWorks",
      start: "top 85%",
    },
    y: 20,
    opacity: 0,
    duration: 0.8,
    stagger: 0.2,
  });

  // === My Works - Graphic Items ===
gsap.from(".myWorks__Graphic__item", {
  scrollTrigger: {
    trigger: ".myWorks__Graphic__items",
    start: "top 85%",
  },
  y: 40,
  opacity: 0,
  duration: 0.8,
  stagger: 0.25,
});


  // === My Skills Section ===
  gsap.from(".mySkills__item", {
    scrollTrigger: {
      trigger: ".mySkills__list",
      start: "top 85%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
    stagger: 0.3,
  });


  // === About Me Section ===
  gsap.from(".aboutMe__label", {
    scrollTrigger: {
      trigger: ".aboutMe__label",
      start: "top 85%",
    },
    y: 30,
    opacity: 0,
    duration: 0.8,
  });

  gsap.from(".aboutMe__title", {
    scrollTrigger: {
      trigger: ".aboutMe__title",
      start: "top 85%",
    },
    y: 30,
    opacity: 0,
    duration: 0.8,
    delay: 0.2,
  });

  gsap.from(".aboutMe__information p", {
    scrollTrigger: {
      trigger: ".aboutMe__information",
      start: "top 85%",
    },
    y: 30,
    opacity: 0,
    duration: 0.8,
    stagger: 0.2,
    delay: 0.4,
  });

  gsap.from(".aboutMe__image img", {
    scrollTrigger: {
      trigger: ".aboutMe__image",
      start: "top 85%",
    },
    scale: 0.95,
    opacity: 0,
    duration: 1,
    delay: 0.3,
  });


  // === Blog Section ===
  gsap.from(".myBlog h3", {
    scrollTrigger: {
      trigger: ".myBlog h3",
      start: "top 85%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
  });

  gsap.from(".myBlog__wrapper > div", {
    scrollTrigger: {
      trigger: ".myBlog__wrapper",
      start: "top 85%",
    },
    y: 40,
    opacity: 0,
    duration: 0.8,
    stagger: 0.2,
  });


