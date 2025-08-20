<?php include "navbar.php";?>
<style>
    /* body {
        margin: 0;
        font-family: Arial, sans-serif;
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

    /* About section */
    .about-section {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 5%;
        gap: 40px;
        flex-wrap: wrap;
        background-color: #f9f9f9;
    }

    .about-image, .about-text {
        flex: 1 1 400px;
        opacity: 0;
        transform: translateX(0);
        transition: all 1s ease;
    }

    .about-image img {
        width: 100%;
        max-width: 500px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .about-text {
        font-size: 18px;
        line-height: 1.6;
        color: #333;
    }

    /* Animation classes */
    .slide-in-left {
        transform: translateX(-100px);
    }

    .slide-in-right {
        transform: translateX(100px);
    }

    .visible {
        opacity: 1;
        transform: translateX(0);
    }

    @media (max-width: 768px) {
        .about-section {
            flex-direction: column;
            text-align: center;
        }
        .slide-in-left, .slide-in-right {
            transform: translateY(50px);
        }
    }
</style>
</head>
<body>

<!-- Header with background image -->
<div class="page-header">
    About Us
</div>

<!-- About Section -->
<section class="about-section">
    <div class="about-image slide-in-left">
        <img src="img/img-1.png" alt="About Us">
    </div>
    <div class="about-text slide-in-right">
        <h2>Who We Are</h2>
        <p>
            We are dedicated to providing top-quality healthcare services with a patient-first approach.
            Our team of experienced doctors, nurses, and support staff ensures that every patient receives 
            personalized care and attention. With state-of-the-art facilities and advanced medical technology, 
            we are committed to improving health and well-being in our community.
        </p>
    </div>
</section>

<script>
    // Scroll animation for About section
    function revealOnScroll() {
        const elements = document.querySelectorAll('.slide-in-left, .slide-in-right');
        const windowHeight = window.innerHeight;

        elements.forEach(el => {
            const position = el.getBoundingClientRect().top;
            if (position < windowHeight - 100) {
                el.classList.add('visible');
            }
        });
    }

    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);
</script>

<?php include "footer.php";?>