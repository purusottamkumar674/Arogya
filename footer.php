 <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Company Info Column -->
                <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                    <div class="footer-logo">
                        <img src="img/logo.png" alt="Arogya Sathi Logo" class="img-fluid">
                    </div>
                    <p class="footer-about">Arogya Sathi is your trusted healthcare partner providing medicines, doctor consultations, lab tests and health insurance solutions across India.</p>
                    <div class="footer-social-1">
                        <h5 class="footer-title">Connect With Us</h5>
                        <div class="social-icons-1">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Doctors</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>

                <!-- Services Column -->
                <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
                    <h5 class="footer-title">Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="#">Online Pharmacy</a></li>
                        <li><a href="#">Doctor Consultation</a></li>
                        <li><a href="#">Lab Tests</a></li>
                        <li><a href="#">Health Checkups</a></li>
                        <li><a href="#">Emergency Care</a></li>
                        <li><a href="#">Health Insurance</a></li>
                    </ul>
                </div>

                <!-- Contact Column -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Contact Information</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Health Street, Medical City, Mumbai, MH 400001</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span>+91 98765 43210</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>contact@arogyasathi.com</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>24/7 Emergency Services Available</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="copyright">&copy; 2025 Arogya Sathi. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="footer-legal">
                            <a href="#">Privacy Policy</a>
                            <a href="#">Terms of Service</a>
                            <a href="#">Cookie Policy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Top Button -->
        <button id="backToTop" class="back-to-top">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  .


<!-- Place this script at the END of <body> OR keep it in <head> but as shown below -->
<script>


document.addEventListener('DOMContentLoaded', () => {
  const images = Array.from(document.querySelectorAll('.testimonial-images img'));
  const nameEl = document.getElementById('name');
  const quoteEl = document.getElementById('quote');

  const names = ["John Doe", "Sarah Smith", "Michael Lee"];
  const quotes = [
    "This service completely changed my life! I’ve never felt better or more supported. Highly recommended.",
    "Absolutely amazing! The team is so professional and caring. Five stars from me!",
    "I can’t thank them enough. From start to finish, the experience was incredible."
  ];

  if (images.length === 0) {
    console.warn("No images found inside .testimonial-images");
    return;
  }

  let current = 0;

  function showTestimonial(index) {
    // Guard against bad indexes
    index = ((index % images.length) + images.length) % images.length;

    images.forEach((img, i) => {
      img.classList.remove('active', 'next', 'prev');
      if (i === index) {
        img.classList.add('active');
      } else if (i === (index + 1) % images.length) {
        img.classList.add('next');
      } else {
        img.classList.add('prev');
      }
    });

    const tIndex = index % Math.min(names.length, quotes.length);
    if (nameEl)  nameEl.textContent  = names[tIndex] || "";
    if (quoteEl) quoteEl.textContent = quotes[tIndex] || "";
  }

  // Initial paint
  showTestimonial(current);

  // Auto-rotate only if more than 1 image
  if (images.length > 1) {
    setInterval(() => {
      current = (current + 1) % images.length;
      showTestimonial(current);
    }, 3000);
  }
});


</script>







    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      
    </script>




<!-- WhatsApp Floating Icon -->
<a href="https://wa.me/919876543210" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
</a>



   <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/1234567890" target="_blank" class="whatsapp-icon pulse-animation">
            <i class="fab fa-whatsapp"></i>
            <span class="whatsapp-tooltip">Chat with us on WhatsApp!</span>
        </a>
    </div>


 <!-- Optional GSAP for enhanced animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>







// navbar scroole part



  const navbar = document.getElementById("mainNavbar");
  const navbarNav = document.getElementById("navbarNav");

  // Scroll behavior: shrink + compact when scrolled down
  function handleScroll() {
    const scrolled = window.scrollY > 80; // threshold
    if (scrolled) {
      navbar.classList.add("shrink");
      // Desktop me compact dikhaye; mobile me collapse ke andar sab sahi rahe
      if (window.innerWidth >= 992) {
        navbar.classList.add("compact");
      }
    } else {
      navbar.classList.remove("shrink");
      navbar.classList.remove("compact");
    }
  }

  // Click to expand when compact + shrink
  function handleNavbarClick(e) {
    // Agar toggle button pe click hua to Bootstrap ko control lene do
    if (e.target.closest(".navbar-toggler")) return;

    // Sirf desktop ke liye click expand behavior
    if (window.innerWidth >= 992 && navbar.classList.contains("compact")) {
      // expand animation
      navbar.classList.add("expanding");
      // Compact/Shrink hatao => links wapas visible
      navbar.classList.remove("compact");
      navbar.classList.remove("shrink");

      // Transition ke baad helper class hata do
      navbar.addEventListener("transitionend", function onEnd() {
        navbar.classList.remove("expanding");
        navbar.removeEventListener("transitionend", onEnd);
      });
    }
  }

  window.addEventListener("scroll", handleScroll);
  window.addEventListener("load", handleScroll);
  navbar.addEventListener("click", handleNavbarClick);

  // Window resize pe state sane rakho
  window.addEventListener("resize", () => {
    // Mobile pe compact class ka koi matlab nahi
    if (window.innerWidth < 992) {
      navbar.classList.remove("compact");
    } else {
      // Desktop: if scrolled, ensure compact
      if (window.scrollY > 80) {
        navbar.classList.add("compact");
        navbar.classList.add("shrink");
      }
    }
  });


// header

 // Typing Animation
    const lines = [
        "Your wellness matters.",
        "Health at your fingertips.",
        "Stay fit, stay strong.",
        "Caring for you always."
    ];
    let lineIndex = 0;
    let charIndex = 0;
    let typingElement = document.getElementById("typing");

    function typeLine() {
        if (charIndex < lines[lineIndex].length) {
            typingElement.textContent += lines[lineIndex].charAt(charIndex);
            charIndex++;
            setTimeout(typeLine, 100);
        } else {
            setTimeout(eraseLine, 2000);
        }
    }
    function eraseLine() {
        if (charIndex > 0) {
            typingElement.textContent = lines[lineIndex].substring(0, charIndex - 1);
            charIndex--;
            setTimeout(eraseLine, 50);
        } else {
            lineIndex = (lineIndex + 1) % lines.length;
            setTimeout(typeLine, 500);
        }
    }
    typeLine();

    // Image Slider
    // const images = [
    //     "img/header.png",
    //     "img/header-1.png",
    //     "img/header-2.png",
    //     "img/header-3.png"
    // ];
    let imgIndex = 0;
    const imgElement = document.getElementById("slider-img");

    setInterval(() => {
        imgIndex = (imgIndex + 1) % images.length;
        imgElement.style.opacity = 0;
        setTimeout(() => {
            imgElement.src = images[imgIndex];
            imgElement.style.opacity = 1;
        }, 500);
    }, 3000);


    // Image card slider

function startSlider(sliderId) {
    const slider = document.getElementById(sliderId);
    let scrollAmount = 0;
    const slideTimer = setInterval(() => {
        const slideWidth = slider.children[0].offsetWidth + 20; // card width + gap
        slider.scrollTo({
            top: 0,
            left: scrollAmount,
            behavior: "smooth"
        });
        scrollAmount += slideWidth;
        if (scrollAmount >= slider.scrollWidth - slider.clientWidth) {
            scrollAmount = 0;
        }
    }, 2000);
}

// Start sliders
startSlider("slider1");
startSlider("slider2");


   document.addEventListener('DOMContentLoaded', function() {
            const whatsappBtn = document.querySelector('.whatsapp-float');
            const whatsappIcon = document.querySelector('.whatsapp-icon');
            
            // Add click event (though it's already in the link)
            whatsappBtn.addEventListener('click', function() {
                // You can add analytics or other tracking here
                console.log('WhatsApp button clicked');
            });
            
            // More dramatic hover effect with JavaScript
            whatsappIcon.addEventListener('mouseenter', function() {
                this.classList.add('hover-effect');
                // You could add additional effects here
            });
            
            whatsappIcon.addEventListener('mouseleave', function() {
                this.classList.remove('hover-effect');
            });
            
            // Optional: Stop pulse animation after first hover
            let hasHovered = false;
            whatsappIcon.addEventListener('mouseenter', function() {
                if (!hasHovered) {
                    hasHovered = true;
                    setTimeout(() => {
                        this.classList.remove('pulse-animation');
                    }, 1000);
                }
            });
            
            // Optional: Show/hide based on scroll position
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    whatsappBtn.style.opacity = '1';
                    whatsappBtn.style.visibility = 'visible';
                } else {
                    whatsappBtn.style.opacity = '0';
                    whatsappBtn.style.visibility = 'hidden';
                }
            });
            
            // Initialize
            window.dispatchEvent(new Event('scroll'));
        });






        // icon

       
    const specialties = [
        { name: "General Physician", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967393.png" },
        { name: "Dermatology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967375.png" },
        { name: "Obstetrics & Gynaecology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967385.png" },
        { name: "Orthopaedics", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967387.png" },
        { name: "ENT", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967373.png" },
        { name: "Neurology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967384.png" },
        { name: "Cardiology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967374.png" },
        { name: "Urology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967392.png" },
        { name: "Gastroenterology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967378.png" },
        { name: "Psychiatry", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967388.png" },
        { name: "Paediatrics", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967386.png" },
        { name: "Pulmonology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967389.png" },
        { name: "Endocrinology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967376.png" },
        { name: "Nephrology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967383.png" },
        { name: "Neurosurgery", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967384.png" },
        { name: "Rheumatology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967390.png" },
        { name: "Ophthalmology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967385.png" },
        { name: "Surgical GI", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967391.png" },
        { name: "Infectious Disease", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967379.png" },
        { name: "Laparoscopic Surgery", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967381.png" },
        { name: "Psychology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967388.png" },
        { name: "Oncology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967385.png" },
        { name: "Diabetology", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967376.png" },
        { name: "Dentist", icon: "https://cdn-icons-png.flaticon.com/512/2967/2967373.png" }
    ];

     const container = document.getElementById("specialtiesList");

    // Function to create specialty cards
    function createSpecialtyCards() {
        specialties.forEach(spec => {
            const card = document.createElement("a");
            card.className = "specialty-card";
            card.href = "#"; // Replace with actual links
            card.innerHTML = `
                <div class="icon-container">
                    <img src="${spec.icon}" alt="${spec.name}" loading="lazy">
                </div>
                <div class="specialty-title">${spec.name}</div>
            `;
            container.appendChild(card);
        });
    }

    // Initialize on DOM load
    document.addEventListener('DOMContentLoaded', createSpecialtyCards);


// iamges Routing System



     // Optional JavaScript for additional interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.circle-container');
            
            // Pause animation on hover
            container.addEventListener('mouseenter', function() {
                this.style.animationPlayState = 'paused';
            });
            
            container.addEventListener('mouseleave', function() {
                this.style.animationPlayState = 'running';
            });
            
            // Click to change image (example)
            const innerContent = document.querySelector('.inner-content');
            innerContent.addEventListener('click', function() {
                const img = this.querySelector('img');
                // Replace with your image switching logic
                img.src = img.src.includes('placeholder') ? 
                    'https://picsum.photos/300/300' : 
                    'https://via.placeholder.com/300';
            });
        });




        
  // Animation for the features list items
  document.addEventListener('DOMContentLoaded', function() {
    const featureItems = document.querySelectorAll('.home_4_features-list_content-item');
    
    // Intersection Observer for scroll animations
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = 1;
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });
    
    // Apply initial styles and observe each item
    featureItems.forEach((item, index) => {
      item.style.opacity = 0;
      item.style.transform = 'translateY(20px)';
      item.style.transition = `opacity 0.5s ease ${index * 0.2}s, transform 0.5s ease ${index * 0.2}s`;
      observer.observe(item);
    });
    
    // Button hover effect
    const snapButton = document.querySelector('.snap-button .button');
    if (snapButton) {
      snapButton.addEventListener('mouseenter', function() {
        this.style.boxShadow = '0 5px 15px rgba(46, 204, 113, 0.3)';
      });
      
      snapButton.addEventListener('mouseleave', function() {
        this.style.boxShadow = 'none';
      });
    }
  });








   

   document.addEventListener('DOMContentLoaded', function() {
            const stackContainer = document.querySelector('.image-stack-container');
            const images = document.querySelectorAll('.stack-image');
            const section = document.querySelector('.image-stack-section');
            let isActive = false;

            // Click handler for manual activation
            stackContainer.addEventListener('click', function() {
                isActive = !isActive;
                stackContainer.classList.toggle('active', isActive);
            });

            // Scroll handler for automatic activation
            window.addEventListener('scroll', function() {
                const sectionTop = section.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                // Activate when section is 25% from top of viewport
                if (sectionTop < windowHeight * 0.25) {
                    stackContainer.classList.add('active');
                    isActive = true;
                } else {
                    stackContainer.classList.remove('active');
                    isActive = false;
                }
            });

            // Initialize GSAP for smoother animations (optional)
            if (typeof gsap !== 'undefined') {
                images.forEach((img, index) => {
                    gsap.set(img, {
                        y: index * 20,
                        scale: 1 - (index * 0.1),
                        opacity: 1 - (index * 0.1)
                    });
                });
            }
        });



         // marquee


  const marquee = document.querySelector('.marquee-content');

marquee.addEventListener('mouseenter', () => {
  marquee.style.animationPlayState = 'paused';
});

marquee.addEventListener('mouseleave', () => {
  marquee.style.animationPlayState = 'running';
});




// Live Chat Animation

  const messagesContainer = document.getElementById("messages");
const cursor = document.getElementById("cursor");

// Steps of chat messages
const steps = [
  { sender: "bot", text: "Hello! How can I help you today?" },
  { sender: "user", text: "I have a question about my order." },
  { sender: "bot", text: "Sure, can you please share your order ID?" },
  { sender: "user", text: "Order ID is #12345." },
  { sender: "bot", text: "Thank you! Let me check the details for you." }
];

let stepIndex = 0;
let typingIndex = 0;

// Simulate cursor movement + message typing
function typeMessage(message, sender, callback) {
  const msgEl = document.createElement("div");
  msgEl.classList.add("message", sender);
  messagesContainer.appendChild(msgEl);

  let text = "";
  let i = 0;
  
  const typing = setInterval(() => {
    text += message[i];
    msgEl.textContent = text;
    i++;

    // Move cursor near last character
    const rect = msgEl.getBoundingClientRect();
    cursor.style.left = rect.left + rect.width + "px";
    cursor.style.top = rect.top + "px";

    if (i >= message.length) {
      clearInterval(typing);
      setTimeout(callback, 500);
    }
  }, 50);
}

function nextStep() {
  if (stepIndex < steps.length) {
    const { sender, text } = steps[stepIndex];
    typeMessage(text, sender, () => {
      stepIndex++;
      nextStep();
    });
  }
}

// Position cursor initially
cursor.style.left = "20px";
cursor.style.top = "20px";

// Start animation after load
setTimeout(nextStep, 500);







  document.addEventListener('DOMContentLoaded', function() {
            // Add animation to accordion items when they open
            const accordionItems = document.querySelectorAll('.accordion-button');
            
            accordionItems.forEach(item => {
                item.addEventListener('click', function() {
                    const collapseId = this.getAttribute('data-bs-target');
                    const collapseElement = document.querySelector(collapseId);
                    
                    // Add animation class
                    collapseElement.classList.add('animate__animated', 'animate__fadeIn');
                    
                    // Remove animation class after it completes
                    setTimeout(() => {
                        collapseElement.classList.remove('animate__animated', 'animate__fadeIn');
                    }, 500);
                });
            });
            
            // Animate the section title on load
            const sectionTitle = document.querySelector('.section-title');
            sectionTitle.style.opacity = '0';
            sectionTitle.style.transform = 'translateY(20px)';
            sectionTitle.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                sectionTitle.style.opacity = '1';
                sectionTitle.style.transform = 'translateY(0)';
            }, 300);
        });


//footer 



 document.addEventListener('DOMContentLoaded', function() {
            // Back to Top Button
            const backToTopButton = document.getElementById('backToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('active');
                } else {
                    backToTopButton.classList.remove('active');
                }
            });
            
            backToTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Smooth scrolling for footer links
            document.querySelectorAll('.footer-links a').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href.startsWith('#')) {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
        });

</script>

</body>
</html>
