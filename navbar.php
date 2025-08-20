<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Arogya Navbar</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
<style>
  body {
    font-family: "Poppins", sans-serif;
    background: #f8f9fa;
  }

  /* Navbar base style */
  .navbar {
    transition: all 0.35s ease;
    border-bottom: 2px solid #eee;
    background: #fff;
  }

  /* Logo area */
  .navbar-brand h6 {
    margin: 0;
    font-weight: 700;
    letter-spacing: 2px;
  }
  .navbar-brand small {
    letter-spacing: 4px;
    color: #555;
  }

  /* Nav link hover underline */
  .nav-link {
    position: relative;
    transition: opacity 0.3s ease;
  }
  .nav-link:hover {
    opacity: 0.8;
  }
  .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: -2px;
    left: 0;
    background: #007BFF;
    transition: width 0.3s ease;
  }
  .nav-link:hover::after {
    width: 100%;
  }

  /* Badge style */
  .badge-new {
    background: #e8f5f4;
    color: #007BFF;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 3px;
    margin-left: 5px;
  }

  /* Login button */
  .btn-login {
    border: 1px solid #007BFF;
    color: #007BFF;
    border-radius: 6px;
    padding: 6px 14px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
  }
  .btn-login:hover {
    background: #007BFF;
    color: #fff;
  }

  /* Scroll effect navbar small */
  .navbar.shrink {
    max-width: 1000px;
    margin: auto;
    border-radius: 30px;
    padding: 5px 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  }

  /* ===== Compact mode (on scroll) ===== */
  /* Jab compact ho, sari nav items hide ho jayein, sirf "Chat with Doctor" dikhe */
  .navbar.compact .navbar-nav .nav-item:not(.chat-item) {
    display: none !important;
  }
  .navbar.compact .chat-item {
    display: block !important;
  }

  /* Chat with Doctor button (doctor themed teal/green) */
  .btn-chat-doctor {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    border-radius: 999px;
    padding: .5rem 1rem;
    font-weight: 600;
    border: none;
    background: #20c997;         /* teal/doctor vibe */
    color: #fff;
    box-shadow: 0 6px 18px rgba(32, 201, 151, 0.35);
    transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
    white-space: nowrap;
  }
  .btn-chat-doctor:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 24px rgba(32, 201, 151, 0.45);
    color: #fff;
    opacity: .95;
  }

  /* Ensure chat-item hidden by default on large (it will show in compact) */
  .chat-item {
    display: none;
  }

  /* Expand animation helper */
  .navbar.expanding {
    transition: all 0.35s ease;
    transform-origin: center top;
  }

  /* Mobile: keep default Bootstrap behavior (no compact hide) */
  @media (max-width: 991.98px) {
    .navbar.compact .navbar-nav .nav-item {
      display: block !important; /* mobile me links collapse ke andar hi dikhte rahenge */
    }
    .chat-item { display: block; } /* mobile me chat button allowed */
  }

/* header */

/* .header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        padding: 50px 10%;
        background-color: #211c1c5f;
    }
    .left {
        flex: 1 1 500px;
    }
    .left h1 {
        font-size: 50px;
        margin: 0;
    }
    .left h1 span:first-child {
        color: #007bff;
    }
    .left h1 span:last-child {
        color: #ff4500;
        font-size: 60px;
    }
    .left h2 {
        margin-top: 15px;
        font-size: 28px;
        color: #333;
    }
    .typing-text {
        font-size: 20px;
        margin-top: 10px;
        color: #444;
        min-height: 28px;
        font-weight: bold;
    }
    .left p.color-text {
        color: #28a745;
        font-size: 18px;
        margin: 15px 0;
        line-height: 1.4;
    }
    .buttons {
        display: flex;
        gap: 15px;
    }
    .buttons button {
        padding: 12px 25px;
        border: none;
        cursor: pointer;
        font-size: 16px;
        border-radius: 5px;
        background-color: #007bff;
        color: white;
        transition: background-color 0.3s ease;
    }
    .buttons button:hover {
        background-color: #ff6600;
    }
    .right {
        flex: 1 1 400px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .right img {
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: opacity 1s ease-in-out;
    }
    @media (max-width: 768px) {
        .header {
            padding: 30px 5%;
        }
        .left h1 {
            font-size: 36px;
        }
        .left h1 span:last-child {
            font-size: 44px;
        }
        .left h2 {
            font-size: 22px;
        }
    } */







    .header {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    padding: 50px 10%;
    z-index: 1;
    color: white;
    overflow: hidden;
}

/* Background Video */
.bg-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
    filter: brightness(0.6); /* darken for text readability */
}

.left {
    flex: 1 1 500px;
    z-index: 2;
}

.left h1 {
    font-size: 50px;
    margin: 0;
}

.left h1 span:first-child {
    color: #007bff;
}

.left h1 span:last-child {
    color: #ff4500;
    font-size: 60px;
}

.left h2 {
    margin-top: 15px;
    font-size: 28px;
    color: #fff;
}

.typing-text {
    font-size: 20px;
    margin-top: 10px;
    min-height: 28px;
    font-weight: bold;
}

.left p.color-text {
    color: #28a745;
    font-size: 18px;
    margin: 15px 0;
    line-height: 1.4;
}

.buttons {
    display: flex;
    gap: 15px;
}

.buttons a {
    padding: 12px 25px;
    text-decoration: none;
    font-size: 16px;
    border-radius: 5px;
    background-color: #007bff;
    color: white;
    transition: background-color 0.3s ease;
}

.buttons a:hover {
    background-color: #ff6600;
}

.right {
    flex: 1 1 400px;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2;
}

.right img {
    max-width: 100%;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: opacity 1s ease-in-out;
}

@media (max-width: 768px) {
    .header {
        padding: 30px 5%;
    }
    .left h1 {
        font-size: 36px;
    }
    .left h1 span:last-child {
        font-size: 44px;
    }
    .left h2 {
        font-size: 22px;
    }
}














    /* ===== Slider Section ===== */
.slider-section {
  width: 100%;
  padding: 60px 0;
  background: url('https://via.placeholder.com/1600x600') no-repeat center center/cover;
  overflow: hidden;
}

/* Slider Row */
.slider-row {
  display: flex;
  gap: 20px;
  animation: slide-left 20s linear infinite;
}

/* Card */
.card {
  flex: 0 0 auto;
  background: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card img {
  display: block;
  width: 300px;
  height: auto;
  border-radius: 10px;
  transition: transform 0.4s ease;
}

/* Hover effect */
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.card:hover img {
  transform: scale(1.05);
}

/* Slider animation */
@keyframes slide-left {
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

/* Responsive */
@media (max-width: 768px) {
  .card img {
    width: 200px;
  }
}

@media (max-width: 480px) {
  .card img {
    width: 150px;
  }
}






















    /* card sillider */


    .slider-section-1 {
    
        padding: 40px 5%;
        background: #fff;
    }

    .slider-row {
        height: 200px;
        display: flex;
        gap: 20px;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .card {
       
        flex: 0 0 calc(33.333% - 20px);
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .card img {
       height: 400px;
        width: 100%;
        display: block;
        transition: transform 0.4s ease, filter 0.4s ease;
    }

    /* Hover zoom + dark overlay */
     .card:hover img {
       
        transform: scale(1.1);
        filter: brightness(0.8);
    }

    @media (max-width: 768px) {
        .card {
            flex: 0 0 calc(50% - 20px);
        }
    }

    @media (max-width: 480px) {
        .card {
            flex: 0 0 100%;
        }
    } 




    /* Floating WhatsApp Button */
    .whatsapp-float {
        position: fixed;
        left: 20px;
        bottom: 20px;
        background-color: #25d366;
        color: white;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: transform 0.3s ease, background-color 0.3s ease;
        z-index: 999;
    }

    /* Hover effect */
    .whatsapp-float:hover {
        transform: scale(1.15);
        background-color: #1ebe57;
    }

    /* Icon styling */
    .whatsapp-float img {
        width: 35px;
        height: 35px;
    }



 .whatsapp-float:hover {
            transform: scale(1.1) translateX(10px);
        }

        .whatsapp-icon {
            width: 60px;
            height: 60px;
            background-color: #25D366;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .whatsapp-icon:hover {
            background-color: #128C7E;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }

        .whatsapp-icon::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: scale(0);
            transition: transform 0.3s ease;
        }

        .whatsapp-icon:hover::before {
            transform: scale(1);
        }

        .whatsapp-icon i {
            color: white;
            font-size: 30px;
        }

        .whatsapp-tooltip {
            position: absolute;
            left: 70px;
            background-color: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .whatsapp-tooltip::before {
            content: '';
            position: absolute;
            left: -5px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            border-right: 5px solid #333;
        }

        .whatsapp-float:hover .whatsapp-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        /* Pulse animation */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .whatsapp-float {
                left: 10px;
                bottom: 10px;
            }
            
            .whatsapp-icon {
                width: 50px;
                height: 50px;
            }
            
            .whatsapp-icon i {
                font-size: 25px;
            }
            
            .whatsapp-tooltip {
                display: none; /* Hide tooltip on mobile */
            }
        }



      /* 3 card undar */

   

    .container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        padding: 40px 5%;
        justify-content: center;
    }

    .box {
        border: 1px solid black;
        border-radius: 15px;
        padding: 20px;
        flex: 1 1 350px;
        background: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .cards {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .card {
        width: 100px;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card img {
        width: 100%;
        height: 80px;
        object-fit: cover;
    }

    .card p {
        margin: 5px 0;
        font-size: 14px;
        color: #333;
        padding: 5px;
    }

    /* Hover effect */
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    @media (max-width: 768px) {
        .container {
            flex-direction: column;
            align-items: center;
        }
    }



        /* Animated Ocean Wave with Floating Cards */


             :root{
     --bg-top:#cde9ff;      /* light sky */
     --bg-bot:#7ac1ff;      /* horizon water */
    --wave-1:#4aa3ff;
    --wave-2:#2c8dff;
    --wave-3:#1e78ff;
  }
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;background:#0e2240;color:#0b1b2b}

  /* Demo header (remove if embedding elsewhere) */
  .hero{
    min-height:60vh;
    display:grid;
    place-items:center;
    text-align:center;
    color:#fff;
    background:linear-gradient(180deg,var(--bg-top) 0%, var(--bg-bot) 60%, transparent 60%);
    position:relative;
    overflow:hidden;
  }

  /* Floating cards container */
  .floating-cards {
    position: absolute;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    z-index: 10;
    pointer-events: none;
  }

  /* Individual card styles */
  .floating-card {
    width: 220px;
    height: 280px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    overflow: hidden;
    position: relative;
    pointer-events: auto;
    transform-style: preserve-3d;
    transition: transform 0.5s ease, box-shadow 0.3s ease;
    animation: float 8s ease-in-out infinite;
  }

  .floating-card:nth-child(1) {
    animation-delay: 0s;
    margin-top: -20px;
  }
  .floating-card:nth-child(2) {
    animation-delay: 1s;
    margin-top: 10px;
  }
  .floating-card:nth-child(3) {
    animation-delay: 2s;
    margin-top: -30px;
  }

  @keyframes float {
    0%, 100% { transform: translateY(0) rotate(1deg); }
    50% { transform: translateY(-20px) rotate(-1deg); }
  }

  .floating-card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
  }

  .card-img {
    width: 100%;
    height: 60%;
    object-fit: cover;
    border-bottom: 1px solid #eee;
  }

  .card-content {
    padding: 15px;
    text-align: center;
  }

  .card-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #333;
  }

  .card-desc {
    font-size: 14px;
    color: #666;
    line-height: 1.4;
  }

  /* Ocean container */
  .ocean{
    position:absolute;
    left:0;right:0;bottom:0;
    height:160px; /* wave band height */
    overflow:hidden;
    filter:contrast(1.03) saturate(1.05);
  }

  /* Each SVG wave is 200% wide for seamless horizontal scrolling */
  .wave{
    position:absolute;left:0;bottom:0;
    width:200%; /* allows looping */
    height:100%;
    transform:translate3d(0,0,0);
    will-change:transform;
    animation:moveX var(--speed,12s) linear infinite;
  }
  .wave svg{display:block;width:100%;height:100%}

  /* Layers for parallax depth + gentle vertical bobbing */
  .wave--1{--speed:18s; animation-name:moveX, bob1; animation-timing-function:linear, ease-in-out; animation-duration:18s, 5.5s; animation-iteration-count:infinite, infinite; opacity:.9}
  .wave--2{--speed:12s; animation-name:moveX, bob2; animation-timing-function:linear, ease-in-out; animation-duration:12s, 6.5s; animation-iteration-count:infinite, infinite; opacity:.8}
  .wave--3{--speed:8s;  animation-name:moveX, bob3; animation-timing-function:linear, ease-in-out; animation-duration:8s, 7.5s;  animation-iteration-count:infinite, infinite; opacity:.75}

  @keyframes moveX{ to{ transform:translate3d(-50%,0,0) } }
  @keyframes bob1{ 0%,100%{ transform:translate3d(0,0,0) } 50%{ transform:translate3d(0,6px,0) } }
  @keyframes bob2{ 0%,100%{ transform:translate3d(0,0,0) } 50%{ transform:translate3d(0,10px,0) } }
  @keyframes bob3{ 0%,100%{ transform:translate3d(0,0,0) } 50%{ transform:translate3d(0,14px,0) } }

  /* Optional subtle water grain using CSS only (performance friendly) */
  .texture::after{
    content:"";position:absolute;inset:0;pointer-events:none;
    background-image:radial-gradient(circle at 20% 10%, rgba(255,255,255,.12), transparent 40%),
                     radial-gradient(circle at 80% 30%, rgba(255,255,255,.08), transparent 40%),
                     radial-gradient(circle at 50% 80%, rgba(255,255,255,.08), transparent 40%);
    mix-blend-mode:soft-light;opacity:.5;
  }

  /* Responsive adjustments */
  @media (max-width: 900px) {
    .floating-cards {
      flex-direction: column;
      gap: 20px;
    }
    .floating-card {
      width: 200px;
      height: 260px;
    }
    .floating-card:nth-child(1),
    .floating-card:nth-child(2),
    .floating-card:nth-child(3) {
      margin-top: 0;
    }
  }












       /* Icon css */

             :root {
        --primary-color: #2c7be5;
        --hover-color: #1a68d1;
        --text-color: #333;
        --light-bg: #f8f9fa;
        --card-shadow: 0 4px 8px rgba(0,0,0,0.05);
        --card-hover-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      
        background: #fff;
        color: var(--text-color);
        line-height: 1.6;
    } 

    .specialties-section {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h2.section-title {
        margin-bottom: 30px;
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--text-color);
        text-align: center;
        position: relative;
        padding-bottom: 15px;
    }

    h2.section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--primary-color);
    }

    .specialties-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 25px;
        justify-items: center;
    }

    .specialty-card {
        width: 100%;
        max-width: 140px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
    }

    .specialty-card:hover {
        transform: translateY(-5px);
    }

    .icon-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: var(--light-bg);
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 12px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .specialty-card:hover .icon-container {
        background: white;
        box-shadow: var(--card-hover-shadow);
        border-color: var(--primary-color);
    }

    .icon-container img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .specialty-title {
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.3;
        color: var(--text-color);
        transition: color 0.3s ease;
    }

    .specialty-card:hover .specialty-title {
        color: var(--primary-color);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .specialties-container {
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 20px;
        }
        
        .icon-container {
            width: 80px;
            height: 80px;
        }
        
        .icon-container img {
            width: 36px;
            height: 36px;
        }
    }

    @media (max-width: 480px) {
        .specialties-container {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 15px;
        }
        
        h2.section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        
        .icon-container {
            width: 70px;
            height: 70px;
        }
        
        .specialty-title {
            font-size: 0.8rem;
        }
    }





        /* Basic button styling */
        .btn {
            display: inline-block;
            /* padding: 12px 24px;
            margin: 10px; */
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        /* Learn More button style */
        .btn-learn {
            background-color: transparent;
            color: #3498db;
            border: 2px solid #3498db;
        }
        
        .btn-learn:hover {
            background-color: #3498db;
            color: white;
        }
        
        /* Get Started button style */
        .btn-start {
            background-color: #2ecc71;
            color: white;
            border: 2px solid #2ecc71;
        }
        
        .btn-start:hover {
            background-color: #27ae60;
            border-color: #27ae60;
        }
        
        /* Container for demo purposes */
        .button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            /* height: 100vh; */
            gap: 20px;
        }


      /* youtub */


    .video-section {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        padding: 40px;
        gap: 20px;
        background: #f9f9f9;
    }

    .video-box {
        flex: 1 1 500px;
        max-width: 600px;
    }

    .video-box iframe {
        width: 100%;
        height: 320px;
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .points {
        flex: 1 1 300px;
        max-width: 500px;
    }

    .points h2 {
        margin-bottom: 15px;
        color: #333;
    }

    .points ul {
        list-style: none;
        padding: 0;
    }

    .points ul li {
        background: url('https://cdn-icons-png.flaticon.com/512/190/190411.png') no-repeat left center;
        background-size: 20px;
        padding-left: 30px;
        margin-bottom: 12px;
        color: #555;
        font-size: 16px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .video-section {
            flex-direction: column;
            padding: 20px;
        }
        .video-box iframe {
            height: 250px;
        }
    }






    /* Global Padding */
  .padding-global {
    padding-left: 5%;
    padding-right: 5%;
  }

  /* Container */
  .container-large {
    width: 100%;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
  }

  /* Section Padding */
  .padding-section-large {
    padding-top: 80px;
    padding-bottom: 80px;
  }

  /* Grid Layout */
  .w-layout-grid {
    display: grid;
    grid-auto-columns: 1fr;
    grid-column-gap: 40px;
    grid-row-gap: 40px;
  }

  .home_4_features-list_component {
    grid-template-columns: 1fr 1fr;
    align-items: center;
  }

  /* Content Left */
  .home_4_features-list_content-left {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  /* Margins */
  .margin-bottom {
    margin-bottom: 0;
  }
  
  .margin-xsmall {
    margin-bottom: 8px;
  }
  
  .margin-small {
    margin-bottom: 16px;
  }
  
  .margin-medium {
    margin-bottom: 24px;
  }
  
  .margin-top {
    margin-top: 0;
  }

  /* Typography */
  .text-weight-semibold {
    font-weight: 600;
  }

  .highlight {
    color: #2ECC71;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 14px;
  }

  .heading-2 {
    font-size: 36px;
    line-height: 1.2;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 0;
    color: #333;
  }

  .text-size-medium {
    font-size: 18px;
    line-height: 1.5;
    color: #666;
  }

  /* Button */
  .button-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
  }

  .button {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 4px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .is-secondary {
    background-color: transparent;
    border: 2px solid #2ECC71;
    color: #2ECC71;
  }

  .is-secondary:hover {
    background-color: #2ECC71;
    color: white;
  }

  .brand-outline-color {
    border-color: #2ECC71;
    color: #2ECC71;
  }

  /* Content Right */
  .home_4_features-list_content-right {
    display: grid;
    grid-row-gap: 40px;
  }

  .home_4_features-list_content-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
  }

  .home_3_layout_image {
    width: 80px;
    height: 80px;
    object-fit: contain;
    border-radius: 8px;
  }

  .heading {
    font-size: 20px;
    line-height: 1.4;
    font-weight: 600;
    margin-top: 0;
    margin-bottom: 0;
    color: #333;
  }

  /* Responsive */
  @media (max-width: 991px) {
    .home_4_features-list_component {
      grid-template-columns: 1fr;
    }
    
    .padding-section-large {
      padding-top: 60px;
      padding-bottom: 60px;
    }
    
    .heading-2 {
      font-size: 32px;
    }
  }

  @media (max-width: 767px) {
    .home_4_features-list_content-item {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    
    .home_3_layout_image {
      margin-bottom: 16px;
    }
    
    .heading-2 {
      font-size: 28px;
    }
    
    .text-size-medium {
      font-size: 16px;
    }
  }








       /* Base Styles */
        .image-stack-section {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 40vh;
            padding: 40px;
            background-color: #f8f9fa;
        }

        .image-stack-container {
            position: relative;
            width: 100%;
            max-width: 800px;
            height: 400px;
        }

        .stack-image {
            position: absolute;
            width: 70%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
        }

        /* Initial Positions */
        .image-1 {
          height: 350px;
            top: 10%;
            left: 15%;
            z-index: 3;
            transform: translateY(0) scale(1);
        }

        .image-2 {
          height: 150px;
            top: 30%;
            left: 25%;
            z-index: 2;
            transform: translateY(0) scale(0.9);
            opacity: 0.9;
        }

        .image-3 {
          height: 250px;
            top: 50%;
            left: 35%;
            z-index: 1;
            transform: translateY(0) scale(0.8);
            opacity: 0.8;
        }

        /* Hover States */
        .stack-image:hover {
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        /* Active States (when scrolled) */
        .image-stack-container.active .image-1 {
            top: 10%;
            left: 15%;
            transform: translateY(0) scale(1);
        }

        .image-stack-container.active .image-2 {
            top: 15%;
            left: 20%;
            transform: translateY(-50%) scale(1);
            opacity: 1;
            z-index: 4;
        }

        .image-stack-container.active .image-3 {
            top: 5%;
            left: 25%;
            transform: translateY(-100%) scale(1.1);
            opacity: 1;
            z-index: 5;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .image-stack-container {
                height: 400px;
            }

            .stack-image {
                width: 80%;
            }

            .image-1 {
                left: 10%;
            }

            .image-2 {
                left: 15%;
            }

            .image-3 {
                left: 20%;
            }
        }

        @media (max-width: 480px) {
            .image-stack-container {
                height: 300px;
            }

            .stack-image {
                width: 90%;
            }
        }






 /* Main container styling */
        .cards-container-1 {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Card styling */
        .card-1 {
            width: 300px;
            margin: 20px;
            text-align: center;
        }

        .card-content-1 {
            margin-top: 20px;
        }

        /* Circle container styling */
        .circle-container {
            position: relative;
            width: 250px;
            height: 250px;
            margin: 0 auto;
            border-radius: 50%;
            border: 5px solid transparent;
            animation: rotate 10s linear infinite;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .circle-container::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border-radius: 50%;
            border: 5px solid transparent;
            border-top-color: #ff6b6b;
            border-right-color: #48dbfb;
            border-bottom-color: #1dd1a1;
            animation: rotate 5s linear infinite;
        }

        /* Small circles styling */
        .small-circle {
            position: absolute;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .small-circle img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        .small-circle:nth-child(1) {
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #ff6b6b;
        }

        .small-circle:nth-child(2) {
            bottom: 20px;
            left: 20px;
            background: #48dbfb;
        }

        .small-circle:nth-child(3) {
            bottom: 20px;
            right: 20px;
            background: #1dd1a1;
        }

        /* Inner content styling */
        .inner-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 80%;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .inner-content img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Animation */
        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 1000px) {
            .card {
                width: 280px;
            }
            
            .circle-container {
                width: 220px;
                height: 220px;
            }
        }

        @media (max-width: 900px) {
            .cards-container {
                flex-direction: column;
            }
            
            .card {
                width: 100%;
                max-width: 300px;
            }
        }

        @media (max-width: 480px) {
            .circle-container {
                width: 200px;
                height: 200px;
            }
            
            .small-circle {
                width: 30px;
                height: 30px;
            }
        }






        /* .marquee-section */

        .marquee-section {
        background: hsl(0, 5%, 92%);
        padding: 20px 0;
        overflow: hidden;
 
}

.marquee {
  overflow: hidden;
  position: relative;
  width: 100%;
  
}

.marquee-content {
  
  display: flex;
  gap: 20px;
  animation: marqueeScroll 20s linear infinite;
}

.marquee-content img {
   border-radius: 100%;
  height: 100px;
  width: auto;
  border-radius: 8px;
  object-fit: cover;
}

@keyframes marqueeScroll {
  from {
    transform: translateX(0);
  }
  to {
    transform: translateX(-50%);
  }
}

/* Responsive */
@media (max-width: 600px) {
  .marquee-content img {
    height: 70px;
  }
}


  /* Left Side Button Opacity Effect */
.opacity-btn {
  opacity: 0.8;
  transition: opacity 0.3s ease;
}
.opacity-btn:hover {
  opacity: 1;
}

/* Chat Box Styling */
.chat-box {
  background: #f8f9fa;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  padding: 20px;
  height: 350px;
  overflow: hidden;
  position: relative;
}

/* Messages */
.message {
  background: #e1f5fe;
  padding: 10px 15px;
  border-radius: 15px;
  margin: 8px 0;
  max-width: 75%;
  font-size: 14px;
  animation: fadeIn 0.4s ease forwards;
}
.message.bot {
  background: #bbdefb;
  align-self: flex-start;
}
.message.user {
  background: #c8e6c9;
  align-self: flex-end;
  margin-left: auto;
}

/* Typing Cursor */
.cursor {
  position: absolute;
  width: 12px;
  height: 12px;
  background: black;
  border-radius: 50%;
  animation: blink 0.6s infinite alternate;
}

/* Animations */
@keyframes blink {
  from { opacity: 1; }
  to { opacity: 0; }
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Messages container layout */
.messages {
  display: flex;
  flex-direction: column;
}


 .service-card {
    background-color: var(--card-bg);
    border-radius: 10px;
    padding: 30px;
    height: 100%;
    margin-bottom: 30px;
    opacity: 0.95; /* halki transparency */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* shadow for lifted look */
    transform: translateY(0); /* normal position */
    transition: all 0.4s ease;
}

.service-card:hover {
    transform: translateY(-10px) scale(1.02); /* halkasa upar uth jaye */
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); /* shadow zyada ho jaye */
    opacity: 1; /* hover pe clear look */
}

.service-icon {
    width: 70px;
    height: 70px;
    background-color: var(--primary-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: rgb(61, 25, 240);
    margin: 0 auto 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* icon bhi thoda pop kare */
    transition: all 0.3s ease;
}

.service-card:hover .service-icon {
    transform: rotate(10deg) scale(1.1); /* hover pe icon me movement */
}
 
     



































.cta-section {
    position: relative;
    padding: 60px 20px;
    text-align: center;
    color: white;
    background: linear-gradient(135deg, #4e54c8, #8f94fb, #00c6ff, #0072ff);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    overflow: hidden;
}

/* White cross-line pattern */
.cta-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(45deg, rgba(255,255,255,0.3) 1px, transparent 1px),
        linear-gradient(-45deg, rgba(255,255,255,0.3) 1px, transparent 1px);
    background-size: 20px 20px; /* line gap */
    pointer-events: none;
}

.cta-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.cta-text {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 20px;
}

.cta-btn {
    padding: 12px 30px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 50px;
    border: none;
    color: #333;
    background-color: #fff;
    transition: all 0.3s ease;
}

.cta-btn:hover {
    background-color: #f0f0f0;
    transform: translateY(-3px);
}

/* Gradient animation */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Responsive */
@media (max-width: 768px) {
    .cta-title {
        font-size: 1.6rem;
    }
    .cta-text {
        font-size: 1rem;
    }
}






.slider-section {
    width: 100%;
    background: #fff;
    padding: 40px 0;
    overflow: hidden;
}

.slider-row {
    display: flex;
    gap: 20px;
    animation: scroll 20s linear infinite;
}

.card {
    flex: 0 0 calc(33.333% - 20px);
    height: 500px;
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.card img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* full width & full height without distortion */
    transition: transform 0.4s ease, filter 0.4s ease;
}

/* Hover zoom + dark overlay */
.card:hover img {
    transform: scale(1.1);
    filter: brightness(0.8);
}

/* Auto scrolling marquee effect */
@keyframes scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        flex: 0 0 calc(50% - 20px);
    }
}

@media (max-width: 480px) {
    .card {
        flex: 0 0 100%;
    }
}








  /* body {
  margin: 0;
} */

/* Sidebar Container */
.social-sidebar {
  position: fixed;
  top: 50%;
  right: 0;
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  z-index: 999;
}

/* Call Button */
.call-btn {
  background-color: #0d9488; /* Doctor teal color */
  color: white;
  padding: 10px 20px;
  font-weight: 600;
  border-radius: 30px 0 0 30px;
  text-decoration: none;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: background 0.3s ease;
}

.call-btn:hover {
  background-color: #0a7a70;
}

/* Social Icons */
.social-icons {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.social-icons a {
  position: relative;
  background-color: #0d9488;
  color: white;
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  text-decoration: none;
  font-size: 18px;
  overflow: hidden;
}

.social-icons a span {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 2px;
  width: 0%;
  background: white;
  transition: width 0.4s ease;
}

/* Hover Animation - Horizontal Line */
.social-icons a:hover span {
  width: 100%;
}

.social-icons a:hover {
  background-color: #0a7a70;
}




 .faq-section {
         
            padding: 60px 0;
            position: relative;
        }
        
        .faq-container {
            background-color: var(--doctor-white);
            border-radius: 10px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .faq-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--doctor-blue);
            animation: borderTop 8s linear infinite;
        }
        
        .faq-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--doctor-blue);
            animation: borderBottom 8s linear infinite;
        }
        
        .faq-border-left {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 1px;
            background: var(--doctor-blue);
            animation: borderLeft 8s linear infinite;
        }
        
        .faq-border-right {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 1px;
            background: var(--doctor-blue);
            animation: borderRight 8s linear infinite;
        }
        
        @keyframes borderTop {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes borderBottom {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        
        @keyframes borderLeft {
            0% { transform: translateY(100%); }
            100% { transform: translateY(-100%); }
        }
        
        @keyframes borderRight {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--doctor-blue);
            font-weight: 700;
            font-size: 2.5rem;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: 'Frequently Asked Questions';
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: var(--doctor-dark);
            font-weight: 400;
            /* letter-spacing: 2px; */
        }
        
        .accordion-item {
            border: none;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 15px;
            background-color: transparent;
        }
        
        .accordion-button {
            background-color: transparent;
            font-weight: 600;
            color: var(--doctor-dark);
            padding: 15px 0;
            box-shadow: none;
        }
        
        .accordion-button:not(.collapsed) {
            color: var(--doctor-blue);
            background-color: transparent;
        }
        
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231a73e8'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        .accordion-body {
            padding: 0 0 20px 0;
            color: var(--doctor-dark);
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            
            .section-title::after {
                font-size: 0.8rem;
            }
            
            .faq-container {
                padding: 30px 20px;
            }
        }
        
        @media (max-width: 576px) {
            .section-title {
                font-size: 1.8rem;
            }
            
            .faq-section {
                padding: 40px 0;
            }
        }



        
    .footer {
        background-color: #222;
        color: #fff;
        padding: 40px 5%;
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .footer-column {
        flex: 1 1 200px;
        min-width: 180px;
    }

    .footer-column h4 {
        font-size: 18px;
        margin-bottom: 15px;
        border-bottom: 2px solid #555;
        padding-bottom: 5px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column ul li {
        margin-bottom: 8px;
        font-size: 14px;
    }

    .footer-column ul li a {
        color: #bbb;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-column ul li a:hover {
        color: #fff;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #444;
        font-size: 14px;
        color: #aaa;
    }

    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            text-align: center;
        }
    }




         :root {
            --primary-color: #0d6efd;
            --secondary-color: #28a745;
            --dark-color: #0f3d5e;
            --light-color: #f8f9fa;
            --text-color: #333;
            --text-light: #6c757d;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        /* Footer Styles */
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 0;
            position: relative;
        }
        
        .footer-logo img {
            max-width: 180px;
            margin-bottom: 20px;
        }
        
        .footer-about {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 25px;
            line-height: 1.8;
        }
        
        .footer-title {
            color: white;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: var(--secondary-color);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer-links a:hover {
            color: var(--secondary-color);
            transform: translateX(5px);
        }
        
        .footer-contact {
            list-style: none;
            padding: 0;
        }
        
        .footer-contact li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .footer-contact i {
            margin-right: 15px;
            color: var(--secondary-color);
            margin-top: 5px;
            font-size: 18px;
        }
        
        .social-icons-1 {
            display: flex;
            margin-top: 20px;
        }
        
        .social-icons-1 a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons-1 a:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
        }
        





         .footer-bottom {
    border-top: 1px solid white; /* White line on top */
    padding-top: 15px; /* Space between line & text */
    margin-top: 20px;  /* Space above the line */
}

.footer-bottom .copyright {
    margin: 0;
    color: #fff;
    font-size: 14px;
}

.footer-bottom .footer-legal a {
    color: #ccc;
    margin-left: 15px;
    text-decoration: none;
    font-size: 14px;
}

.footer-bottom .footer-legal a:hover {
    color: #f8b400; /* Hover color */
}











/* 
        .footer-bottom {
           width: 200%;
            background-color: rgba(0, 0, 0, 0.2);
            padding: 20px 0;
            margin-top: 100px;
        } */
        
        .copyright {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
        }
        
        .footer-legal {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
        }
        
        .footer-legal a {
            color: rgba(255, 255, 255, 0.7);
            margin-left: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-legal a:hover {
            color: var(--secondary-color);
        }
        
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary-color);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: #218838;
            transform: translateY(-3px);
        }
        
        /* Responsive Styles */
        @media (max-width: 991px) {
            .footer {
                padding: 40px 0 0;
            }
            
            .footer-title {
                margin-top: 30px;
            }
            
            .footer-legal {
                justify-content: flex-start;
                margin-top: 15px;
            }
            
            .footer-legal a {
                margin-left: 0;
                margin-right: 20px;
            }
        }
        
        @media (max-width: 767px) {
            .footer-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-contact li {
                justify-content: center;
            }
            
            .social-icons-1 {
                justify-content: center;
            }
            
            .footer-links a:hover {
                transform: none;
            }
        }

/* CTA Section */
        /* .cta-section {
            padding: 100px 0;
            background: var(--gradient);
            text-align: center;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .cta-text {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        .cta-btn {
            background-color: white;
            color: var(--primary-blue);
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
        } */

</style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-2 sticky-top" id="mainNavbar">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="img/logo.png" alt="Logo" height="40" class="me-2">
      <div>
        <h6>AROGYA</h6>
        <small>SATHI</small>
      </div>
    </a>

    <!-- Toggle for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
        <li class="nav-item"><a class="nav-link fw-medium" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="about-us.php">About</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Ambulance</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Buy Medicines</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Find Doctors</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Lab Tests</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Health Records</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Internship</a></li>
        <li class="nav-item">
          <a class="nav-link fw-medium" href="#">Arogya Card <span class="badge-new">New</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-medium" href="#">Check Insurance <span class="badge-new">New</span></a>
        </li>
         <li class="nav-item"><a class="nav-link fw-medium" href="contact.php">Contact</a></li>

        <!-- Login -->
        <li class="nav-item">
          <a href="#" class="btn-login">
            Login <i class="fa fa-user"></i>
          </a>
        </li>

        <!-- Chat with Doctor (only show in compact on desktop; always allowed on mobile) -->
        <li class="nav-item chat-item ms-lg-3">
          <a href="chat.php" class="btn-chat-doctor">
            <i class="fa-solid fa-user-doctor"></i>
            Chat with Doctor
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
