<?php include "navbar.php";?>
    <style>
        /* * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        } */
          /* Header background image */
    .page-header {
        background: url('img/header-1.png') no-repeat center center/cover;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 36px;
        font-weight: bold;
        text-shadow: 0 2px 5px rgba(0,0,0,0.5);
    }

        .contact-section {
            padding: 80px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-title {
            align-items: center;
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #7f8c8d;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .contact-info-boxes {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 60px;
        }

        .info-box {
            flex: 1;
            min-width: 250px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .info-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .info-box i {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 20px;
        }

        .info-box h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .info-box p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        .contact-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
            opacity: 0;
            transform: translateX(-50px);
        }

        .contact-form h3 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #3498db;
            outline: none;
        }

        .form-group textarea {
            height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .submit-btn:hover {
            background: #2980b9;
        }

        .contact-map {
            flex: 1;
            min-width: 300px;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateX(50px);
        }

        .contact-map iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .contact-content {
                flex-direction: column;
            }

            .contact-form, .contact-map {
                min-width: 100%;
            }
        }

        /* Animation classes */
        .animate-in {
            animation: fadeInUp 0.8s forwards;
        }

        .slide-in-left {
            animation: slideInLeft 0.8s forwards 0.3s;
        }

        .slide-in-right {
            animation: slideInRight 0.8s forwards 0.3s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>  

    <!-- Header with background image -->
<div class="page-header">
    Contact-Us
</div>

    <section class="contact-section">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>Get in touch with us for any inquiries or questions</p>
        </div>

        <div class="contact-info-boxes">
            <div class="info-box" id="box1">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Our Address</h3>
                <p>123 Business Street<br>New York, NY 10001<br>United States</p>
            </div>

            <div class="info-box" id="box2">
                <i class="fas fa-envelope"></i>
                <h3>Email Us</h3>
                <p>info@example.com<br>support@example.com<br>sales@example.com</p>
            </div>

            <div class="info-box" id="box3">
                <i class="fas fa-phone-alt"></i>
                <h3>Call Us</h3>
                <p>+1 (555) 123-4567<br>+1 (555) 987-6543<br>Mon-Fri: 9am-5pm</p>
            </div>
        </div>

        <div class="contact-content">
            <div class="contact-form" id="contactForm">
                <h3>Send Us a Message</h3>
                <form>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

            <div class="contact-map" id="contactMap">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215209179049!2d-73.98784492423918!3d40.74844047138962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1629990000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate info boxes
            const boxes = [document.getElementById('box1'), document.getElementById('box2'), document.getElementById('box3')];
            
            boxes.forEach((box, index) => {
                setTimeout(() => {
                    box.classList.add('animate-in');
                }, index * 200);
            });

            // Animate contact form and map when scrolled into view
            const contactForm = document.getElementById('contactForm');
            const contactMap = document.getElementById('contactMap');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target === contactForm) {
                            contactForm.classList.add('slide-in-left');
                        } else if (entry.target === contactMap) {
                            contactMap.classList.add('slide-in-right');
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            observer.observe(contactForm);
            observer.observe(contactMap);

            // Form submission
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for your message! We will get back to you soon.');
                form.reset();
            });
        });
    </script>

<?php include "footer.php";?>