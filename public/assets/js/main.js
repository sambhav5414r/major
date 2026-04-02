// Initialize Owl Carousel if it exists
document.addEventListener('DOMContentLoaded', function() {
  // Initialize Owl Carousel if it exists
  if (typeof jQuery !== 'undefined' && jQuery('.hero-carousel').length) {
    jQuery('.hero-carousel').owlCarousel({
      loop: true,
      margin: 0,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    });
  }

  // Initialize Testimonials Carousel if it exists
  if (typeof jQuery !== 'undefined' && jQuery('.testimonials-carousel').length) {
    jQuery('.testimonials-carousel').owlCarousel({
      loop: true,
      margin: 30,
      nav: true,
      dots: false,
      autoplay: true,
      autoplayTimeout: 6000,
      autoplayHoverPause: true,
      responsive: {
        0: {
          items: 1
        },
        768: {
          items: 2
        },
        1000: {
          items: 3
        }
      }
    });
  }

  // Leadership carousel (About page): left = previous, right = next slide
  if (typeof jQuery !== 'undefined' && jQuery('.leadership-carousel').length) {
    jQuery('.leadership-carousel').owlCarousel({
      loop: true,
      margin: 24,
      nav: true,
      dots: true,
      autoplay: false,
      navText: [
        '<span class="leadership-carousel-nav-btn" aria-label="Previous"><i class="fas fa-chevron-left" aria-hidden="true"></i></span>',
        '<span class="leadership-carousel-nav-btn" aria-label="Next"><i class="fas fa-chevron-right" aria-hidden="true"></i></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        640: {
          items: 1,
        },
        768: {
          items: 2,
        },
        1024: {
          items: 3,
        },
        1280: {
          items: 4,
        },
      },
    });
  }

  // Gallery Lightbox
  const galleryImages = document.querySelectorAll('.gallery-item img');
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxClose = document.getElementById('lightbox-close');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');

  let currentImageIndex = 0;
  const images = Array.from(galleryImages);

  if (galleryImages.length > 0 && lightbox) {
    // Open lightbox
    galleryImages.forEach((img, index) => {
      img.addEventListener('click', function() {
        currentImageIndex = index;
        updateLightboxImage();
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    });

    // Close lightbox
    if (lightboxClose) {
      lightboxClose.addEventListener('click', function() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
      });
    }

    // Close on background click
    lightbox.addEventListener('click', function(e) {
      if (e.target === lightbox) {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
      }
    });

    // Previous image
    if (lightboxPrev) {
      lightboxPrev.addEventListener('click', function(e) {
        e.stopPropagation();
        currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
        updateLightboxImage();
      });
    }

    // Next image
    if (lightboxNext) {
      lightboxNext.addEventListener('click', function(e) {
        e.stopPropagation();
        currentImageIndex = (currentImageIndex + 1) % images.length;
        updateLightboxImage();
      });
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
      if (lightbox.classList.contains('active')) {
        if (e.key === 'Escape') {
          lightbox.classList.remove('active');
          document.body.style.overflow = '';
        } else if (e.key === 'ArrowLeft') {
          currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
          updateLightboxImage();
        } else if (e.key === 'ArrowRight') {
          currentImageIndex = (currentImageIndex + 1) % images.length;
          updateLightboxImage();
        }
      }
    });

    function updateLightboxImage() {
      if (lightboxImg) {
        lightboxImg.src = images[currentImageIndex].src;
        lightboxImg.alt = images[currentImageIndex].alt;
      }
    }
  }

  // Contact Form Submission
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      
      // Show loading state
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="loading"></span> Sending...';
      
      // Simulate form submission (replace with actual form handling)
      setTimeout(function() {
        alert('Thank you for your message! We will get back to you soon.');
        contactForm.reset();
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }, 1500);
    });
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href.length > 1) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });

  // Animate on scroll (Replaced by AOS)
  // document.querySelectorAll('.animate-on-scroll').forEach(el => {
  //   observer.observe(el);
  // });

  // Mobile Support Menu Toggle
  const supportMobileToggle = document.getElementById('support-mobile-toggle');
  const supportMobileMenu = document.getElementById('support-mobile-menu');
  const supportMobileIcon = document.getElementById('support-mobile-icon');
  
  if (supportMobileToggle && supportMobileMenu && supportMobileIcon) {
    supportMobileToggle.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      const isHidden = supportMobileMenu.classList.contains('hidden');
      
      if (isHidden) {
        supportMobileMenu.classList.remove('hidden');
        supportMobileIcon.style.transform = 'rotate(180deg)';
      } else {
        supportMobileMenu.classList.add('hidden');
        supportMobileIcon.style.transform = 'rotate(0deg)';
      }
    });
  }
});

