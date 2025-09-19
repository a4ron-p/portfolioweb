<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Aaron Mansueto Portfolio</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    /* GLOBAL STYLES */
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap');
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    html,
    body {
      overflow-x: hidden;
      scroll-behavior: smooth;
    }
    body {
      font-family: 'Open Sans', sans-serif;
      background: #000;
      color: #fff;
    }

    section {
      padding: 6rem 1rem;
      max-width: 1200px;
      margin: auto;
      position: relative;
      z-index: 1;
    }

    h2 {
      text-align: center;
      color: #00f;
      text-shadow: 0 0 10px #00f;
      margin-bottom: 2rem;
    }

    img {
      max-width: 100%;
      height: auto;
      display: block;
    }

    /* === NAVIGATION BAR === */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: rgba(0, 0, 0, 0.8);
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      backdrop-filter: blur(5px);
    }

    .logo {
      display: flex;
      align-items: center;
      text-decoration: none;
      gap: 1rem;
    }

    .logo-text {
        font-family: 'Open Sans', sans-serif;
        font-size: 1.5rem;
        font-weight: bold;
        color: #00f;
        text-shadow: 0 0 10px #00f;
        transition: color 0.3s;
    }

    .logo:hover .logo-text {
        color: #fff;
        text-shadow: 0 0 5px #fff;
    }

    .logo-icon {
      height: 30px;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 2rem;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-size: 1rem;
      transition: color 0.3s, text-shadow 0.3s, border-bottom 0.3s;
      padding-bottom: 5px;
    }

    .nav-links a:hover {
      color: #00f;
      text-shadow: 0 0 5px #00f;
    }
    
    .nav-links a.active-link {
      color: #00f;
      text-shadow: 0 0 5px #00f;
      border-bottom: 2px solid #00f;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .bar {
      width: 25px;
      height: 3px;
      background-color: #fff;
      transition: all 0.3s ease;
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
        flex-direction: column;
        width: 100%;
        text-align: center;
        background: rgba(0, 0, 0, 0.9);
        position: absolute;
        top: 100%;
        left: 0;
        gap: 0;
      }
      .nav-links.active {
        display: flex;
      }
      .nav-links li {
        width: 100%;
        padding: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
      }
      .nav-links li a {
        display: block;
        width: 100%;
      }
      .hamburger {
        display: flex;
      }

      .hero-text .subtitle {
        font-size: 1.2rem;
      }
      .typed-text {
        font-size: 1.8rem;
      }
      .cursor {
        height: 1.8rem;
      }
      
      .logo-text {
        display: none;
      }
    }

    /* === HERO SECTION === */
    .hero {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
      min-height: 100vh;
      padding-top: 5rem;
    }

    .hero-text {
      flex: 1 1 400px;
    }

    .hero-text .subtitle {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        text-shadow: none;
    }

    .hero-text .subtitle .blue-text {
        color: #00f;
        text-shadow: 0 0 10px #00f;
    }
    
    .hero-text .subtitle .white-text {
        color: #fff;
    }

    .typed-text-container {
        display: flex;
        align-items: center;
        min-height: 3rem;
    }

    .typed-text {
      font-size: 2rem;
      font-weight: bold;
      color: #fff; 
      text-shadow: 0 0 10px #fff;
    }

    .cursor {
      display: inline-block;
      width: 3px;
      height: 2rem;
      background-color: #fff;
      margin-left: 5px;
      animation: blink 1s step-end infinite;
    }

    @keyframes blink {
      from, to {
        background-color: transparent;
      }
      50% {
        background-color: #fff;
      }
    }

    .hero-text .new-hero-title {
      color: #fff;
      font-size: 1.2rem;
      margin-top: 1rem;
      text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
      font-weight: 300;
    }
    
    .hero-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 2px solid transparent;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: -1px;
        left: -1px;
        width: calc(100% + 2px);
        height: calc(100% + 2px);
        background: radial-gradient(circle at center, #00f 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
    }

    .btn:hover::before {
        opacity: 0.6;
        animation: glow-pulse 2s infinite;
    }

    @keyframes glow-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .btn-primary {
        background: #00f;
        color: #fff;
        box-shadow: 0 0 10px #00f;
    }

    .btn-primary:hover {
        background: transparent;
        color: #00f;
        box-shadow: 0 0 20px #00f;
    }

    .btn-secondary {
        background: transparent;
        color: #00f;
        border: 2px solid #00f;
    }

    .btn-secondary:hover {
        background: #00f;
        color: #fff;
        box-shadow: 0 0 10px #00f;
    }

    .hero-img {
      flex: 1 1 300px;
      display: flex;
      justify-content: center;
      position: relative;
      max-width: 350px;
    }

    .hero-img img {
      border-radius: 20px;
      box-shadow: none;
      transform: rotate(5deg);
      transition: transform 0.5s ease-in-out;
    }

    .hero-img:hover img {
        transform: rotate(0deg);
    }

    /* ABOUT SECTION */
    .about {
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2rem;
    }

    .about-content {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 4rem;
    }

    .about-text {
      flex: 1 1 400px;
      text-align: left;
    }

    .about-text h4 {
        color: #00f;
        text-shadow: 0 0 10px #00f;
        margin-bottom: 0.5rem;
        font-size: 1.5rem;
    }

    .about-text p {
      font-size: 1.1rem;
      line-height: 1.6;
      max-width: 700px;
      margin: auto;
      text-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
    }

    .about-img {
      flex: 1 1 200px;
      max-width: 250px;
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      border: 3px solid #00f;
      box-shadow: 0 0 20px #00f;
      opacity: 0;
      transform: translateX(-50px);
      transition: opacity 1s ease-out, transform 1s ease-out;
    }
    
    .about-img.is-visible {
      opacity: 1;
      transform: translateX(0);
    }
    
    .about-img img {
      border-radius: 17px;
      box-shadow: none;
    }

    /* CAROUSEL */
    .carousel-wrapper {
      perspective: 1200px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .carousel {
      width: 100%;
      max-width: 300px;
      min-height: 400px;
      height: auto;
      position: relative;
      transform-style: preserve-3d;
      transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      overflow: visible;
    }
    .card {
      width: 100%;
      max-width: 240px;
      height: auto;
      position: absolute;
      top: 20px;
      left: 30px;
      transform-style: preserve-3d;
      z-index: 1;
      transition: transform 0.5s ease-in-out; /* The 3D position transition */
    }
    .card-inner {
      background: rgba(0, 0, 255, 0.1);
      border: 2px solid #00f;
      box-shadow: 0 0 20px #00f;
      border-radius: 20px;
      overflow: hidden;
      transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out, z-index 0.5s ease-in-out;
    }
    .card-inner:hover {
      transform: scale(1.15) translateZ(20px); /* The zoom and bring-to-front effect */
      box-shadow: 0 0 30px #00f;
      z-index: 10;
    }
    .card img {
      width: 100%;
      height: auto;
      object-fit: contain;
    }
    .controls {
      margin-top: 0;
    }
    .controls button {
      background: #00f;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      cursor: pointer;
      margin: 0 10px;
    }
    .controls button:hover {
      background: white;
      color: #00f;
    }

    /* SLIDER */
    .slider-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 2rem;
    }

    .slider-wrapper {
      display: grid;
      grid-template-columns: 1fr 60px; /* Reduced width for the dot column */
      gap: 1rem;
      max-width: 1000px;
      width: 100%;
    }

    .image-container {
      position: relative;
      border-radius: 20px;
      border: 2px solid #00f;
      box-shadow: 0 0 20px #00f;
      overflow: hidden;
      width: 100%;
      height: 100%; 
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto;
      transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out, width 0.5s ease-in-out, height 0.5s ease-in-out;
      transform-origin: center center;
    }

    .image-container:hover {
        transform: scale(1.15);
        box-shadow: 0 0 30px #00f;
    }

    .slider-img {
      max-width: 100%;
      width: auto;
      height: auto;
      object-fit: contain;
      opacity: 0;
      position: absolute;
      top: 0;
      left: 0;
      transition: opacity 0.5s ease-in-out;
    }

    .slider-img.active {
      opacity: 1;
      position: relative;
      transform: scale(1);
    }

    .curve-nav {
      position: relative;
      min-height: 200px;
      width: 100%;
    }

    .curve-line {
      position: absolute;
      height: 100%;
      width: 100%;
      border-right: 3px solid #00f;
      border-radius: 100px;
      transform: rotate(10deg);
      opacity: 0.3;
      transition: transform 0.5s ease-in-out;
    }

    .dots {
      position: absolute;
      z-index: 1;
      height: 100%;
      width: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: flex-end;
      padding-right: 10px; /* Reduced padding to bring dots closer */
      top: 50%;
      transform: translateY(-50%);
    }

    .dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: gray;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .dot.active {
      background: #00f;
      transform: scale(1.3);
      box-shadow: 0 0 10px #00f;
    }
    
    .image-container:hover .slider-img.active {
        transform: scale(1);
    }

    /* CONTACT SECTION */
    .contact-section {
      max-width: 1100px;
      margin: auto;
      background: #111;
      border-radius: 20px;
      padding: 2rem 4rem;
      box-shadow: 0 0 20px #00f;
      position: relative;
      z-index: 0;
    }

    .contact-title {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 2rem;
      color: #00f;
    }

    .contact-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
    }

    .contact-left,
    .contact-right {
      flex: 1 1 300px;
    }

    .contact-left h3,
    .contact-right h3 {
      margin-bottom: 1.2rem;
      color: #00f;
      font-size: 1.5rem;
    }

    .social {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.2rem;
      font-size: 1rem;
      color: #fff;
      text-decoration: none;
      transition: transform 0.3s;
      word-break: break-word;
    }

    .social i {
      font-size: 1.4rem;
      color: #00f;
      min-width: 24px;
    }

    .social:hover {
      transform: translateX(6px);
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    input,
    textarea {
      width: 100%;
      padding: 0.8rem;
      background: #111;
      border: 1px solid #00f;
      border-radius: 8px;
      color: #fff;
      font-size: 1rem;
    }

    button {
      background: #00f;
      color: white;
      border: none;
      padding: 0.7rem;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: white;
      color: #00f;
    }

    /* ANIMATION CLASSES */
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 1s ease-out, transform 1s ease-out;
    }

    .animate-on-scroll.fadeInLeft {
      transform: translateX(-50px);
    }

    .animate-on-scroll.fadeInRight {
      transform: translateX(50px);
    }

    .animate-on-scroll.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .animate-on-scroll.is-visible.fadeInLeft,
    .animate-on-scroll.is-visible.fadeInRight {
      transform: translateX(0);
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <a href="#hero" class="logo">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs4ATX_7yS2sZ7T47NvssL1gJSWD7Rwl7xTH4mRTfLEA&s" alt="Logo" class="logo-icon">
      <span class="logo-text">Portfolio</span>
    </a>
    <ul class="nav-links">
      <li><a href="#hero">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#portfolio">Portfolio</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="hamburger">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
    </div>
  </nav>

  <section id="hero" class="hero">
    <div class="hero-text animate-on-scroll fadeInLeft">
      <p class="subtitle"><span class="white-text">Hello,</span> <span class="blue-text">I am</span></p>
      <div class="typed-text-container">
        <h1 class="typed-text"></h1>
        <span class="cursor"></span>
      </div>
      <h3 class="new-hero-title">BSIT Student Major in Multimedia Specialization</h3>
      <div class="hero-buttons">
        <a href="#contact" class="btn btn-primary">Contact Me</a>
        <a href="#" class="btn btn-secondary">Download CV</a>
      </div>
    </div>
    <div class="hero-img animate-on-scroll fadeInRight">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7tz6GzHRh2tdtVHIyXu_ZsPvuGDALF5SfPdJYrzGvn8FU8cuDlK1MJIwJ&s=10" alt="Hero image">
    </div>
  </section>

  <section id="about" class="about">
    <div class="about-content">
      <div class="about-img animate-on-scroll fadeInLeft">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR0JNOaEiVRMKIe5xcX1GAI9lrw5IO6IkesAu841Df6swp_Qtylr6R6vhef&s=10" alt="Aaron Mansueto Profile Image">
      </div>
      <div class="about-text animate-on-scroll fadeInRight">
        <h4>About</h4>
        <p>Hi, I'm Aaron Mansueto, and this portfolio is a collection of my creative work from my multimedia elective classes. Over the past four years, I’ve explored various aspects of design, from logo creation, typography, photography, and rendering 3D to more experimental concepts. This space is a showcase of my journey and the skills I've developed along the way. I'm excited to share these projects and the lessons I've learned from each one.</p>
      </div>
    </div>
  </section>

  <div id="portfolio">
    <section id="carousel-section">
      <h2>Logo Designs (3D Carousel)</h2>
      <div class="carousel-wrapper animate-on-scroll fadeInRight">
        <div class="carousel" id="carousel"></div>
        <div class="controls">
          <button onclick="manualRotateCarousel(-1)">⟵ Prev</button>
          <button onclick="manualRotateCarousel(1)">Next ⟶</button>
        </div>
      </div>
    </section>

    <section id="slider-section">
      <h2>Typography Layouts (Curve Dot Slider)</h2>
      <div class="slider-container animate-on-scroll fadeInUp">
        <div class="slider-wrapper">
          <div class="image-container" id="slider-image-container"></div>
          <div class="curve-nav">
            <div class="curve-line"></div>
            <div class="dots"></div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <section id="contact" class="contact-section animate-on-scroll fadeInLeft">
    <h2 class="contact-title">Get in Touch</h2>
    <div class="contact-grid">
      <div class="contact-left">
        <h3>Connect with Me</h3>
        <a class="social" href="https://facebook.com/yourprofile" target="_blank">
          <i class="fab fa-facebook-square"></i>
          Aaron Mansueto
        </a>
        <a class="social" href="https://instagram.com/yourprofile" target="_blank">
          <i class="fab fa-instagram"></i>
          deron.zz
        </a>
        <a class="social" href="mailto:aaronmansueto9@gmail.com">
          <i class="fas fa-envelope"></i>
          aaronmansueto9@gmail.com
        </a>
      </div>
      <div class="contact-right">
        <h3>Send a Message</h3>
        <form id="contactForm">
          <input type="text" id="name" placeholder="Your Name" required />
          <input type="email" id="email" placeholder="Your Email" required />
          <input type="text" id="subject" placeholder="Subject" />
          <textarea id="message" rows="5" placeholder="Your Message" required></textarea>
          <button type="submit">Send</button>
        </form>
      </div>
    </div>
  </section>

  <script>
    // Navigation functionality
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const navBar = document.querySelector('.navbar');

    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });

    // Typing and Deleting animation
    const typedTextElement = document.querySelector('.typed-text');
    const nameToType = "Aaron Paul C. Mansueto";
    const typingSpeed = 100;
    const deletingSpeed = 50;
    const delayBeforeDelete = 2000;
    let charIndex = 0;
    let isDeleting = false;

    function typeAndDelete() {
      const currentText = typedTextElement.textContent;

      if (isDeleting) {
        if (currentText.length > 0) {
          typedTextElement.textContent = currentText.slice(0, -1);
          setTimeout(typeAndDelete, deletingSpeed);
        } else {
          isDeleting = false;
          charIndex = 0;
          setTimeout(typeAndDelete, typingSpeed);
        }
      } else {
        if (charIndex < nameToType.length) {
          typedTextElement.textContent += nameToType.charAt(charIndex);
          charIndex++;
          setTimeout(typeAndDelete, typingSpeed);
        } else {
          isDeleting = true;
          setTimeout(typeAndDelete, delayBeforeDelete);
        }
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(typeAndDelete, 1000); 
    });


    // DYNAMIC 3D Carousel
    const carousel = document.getElementById('carousel');
    const carouselWrapper = document.querySelector('.carousel-wrapper');
    const carouselImages = [
      "logo1.png",
      "logo2.png",
      "logo3.png"
    ];

    function createCarouselCards() {
      carouselImages.forEach(src => {
        const card = document.createElement('div');
        card.classList.add('card');
        
        const cardInner = document.createElement('div');
        cardInner.classList.add('card-inner');

        const img = document.createElement('img');
        img.src = src;
        
        cardInner.appendChild(img);
        card.appendChild(cardInner);
        carousel.appendChild(card);
      });
    }

    createCarouselCards();
    const cards = carousel.querySelectorAll('.card');
    const numCards = cards.length;
    const radius = 500;
    let rotationAngle = 0;

    function arrangeCards() {
      const angleStep = 360 / numCards;
      cards.forEach((card, i) => {
        const angle = i * angleStep;
        card.style.transform = `rotateY(${angle}deg) translateZ(${radius}px)`;
      });
    }

    let carouselInterval = null;

    function rotateCarousel(direction) {
      const angleStep = 360 / numCards;
      rotationAngle += direction * angleStep;
      carousel.style.transform = `translateZ(-${radius}px) rotateY(-${rotationAngle}deg)`;
    }

    function startAutoRotate() {
        if (carouselInterval === null) {
            carouselInterval = setInterval(() => rotateCarousel(1), 3000);
        }
    }

    function stopAutoRotate() {
        clearInterval(carouselInterval);
        carouselInterval = null;
    }

    function manualRotateCarousel(direction) {
        stopAutoRotate();
        rotateCarousel(direction);
        startAutoRotate();
    }
    
    arrangeCards();
    rotateCarousel(0);
    
    const carouselObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startAutoRotate();
            } else {
                stopAutoRotate();
            }
        });
    });
    carouselObserver.observe(carouselWrapper);
    
    // Pause and resume carousel on hover
    carouselWrapper.addEventListener('mouseenter', stopAutoRotate);
    carouselWrapper.addEventListener('mouseleave', startAutoRotate);


    // DYNAMIC Typography Slider
    const imageContainer = document.getElementById('slider-image-container');
    const dotsContainer = document.querySelector('.dots');
    const curveLine = document.querySelector('.curve-line');
    const sliderImages = [
        "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQa5XyoA-2NoRccEQ-tf51mGjfM1g7S4_jIROHhNeDejg&s",
        "https://t4.ftcdn.net/jpg/02/76/32/38/240_F_276323880_D2EaXyS5o6739qXv2I21dFp2T9sWj9aB.jpg",
        "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuNqaNs6btLfnmNt0TOgAX9DKjArB4iVduyoNCz3Svyw&s"
    ];
    let slides = [];
    let dots = [];
    let current = 0;
    let sliderInterval = null;
    const sliderWrapper = document.querySelector('.slider-wrapper');

    function createSliderElements() {
      sliderImages.forEach(src => {
        const img = document.createElement('img');
        img.src = src;
        img.classList.add('slider-img');
        imageContainer.appendChild(img);
        
        const dot = document.createElement('div');
        dot.classList.add('dot');
        dotsContainer.appendChild(dot);
      });
      slides = document.querySelectorAll('.slider-img');
      dots = document.querySelectorAll('.dot');

      dots.forEach((dot, index) => {
        dot.onclick = () => manualShowSlide(index);
      });
    }

    function showSlide(index) {
        if (slides.length === 0) return;
        
        const activeImg = slides[index];

        imageContainer.style.width = activeImg.naturalWidth + 'px';
        imageContainer.style.height = activeImg.naturalHeight + 'px';

        slides.forEach(img => img.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        activeImg.classList.add('active');
        dots[index].classList.add('active');
        
        const dotPosition = dots[index].getBoundingClientRect().top - dotsContainer.getBoundingClientRect().top;
        const totalHeight = dotsContainer.getBoundingClientRect().height;
        const angle = (dotPosition / totalHeight) * 45;
        curveLine.style.transform = `rotate(${angle}deg)`;
        
        current = index;
    }

    function startAutoSlide() {
        if (sliderInterval === null) {
            sliderInterval = setInterval(nextSlide, 5000);
        }
    }

    function stopAutoSlide() {
        clearInterval(sliderInterval);
        sliderInterval = null;
    }

    function manualShowSlide(index) {
        stopAutoSlide();
        showSlide(index);
        setTimeout(startAutoSlide, 5000);
    }

    function nextSlide() {
      const nextIndex = (current + 1) % slides.length;
      showSlide(nextIndex);
    }
    
    window.addEventListener('load', () => {
        createSliderElements();
        if (slides.length > 0 && dots.length > 0) {
            let imagesLoaded = 0;
            const imageLoadHandler = () => {
                imagesLoaded++;
                if (imagesLoaded === slides.length) {
                    showSlide(0);
                }
            };
            slides.forEach(img => {
                if (img.complete) {
                    imageLoadHandler();
                } else {
                    img.addEventListener('load', imageLoadHandler);
                }
            });
        }
    });

    const sliderObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startAutoSlide();
            } else {
                stopAutoSlide();
            }
        });
    });

    sliderObserver.observe(document.querySelector('#slider-section'));

    // Pause and resume slider on hover
    sliderWrapper.addEventListener('mouseenter', stopAutoSlide);
    sliderWrapper.addEventListener('mouseleave', startAutoSlide);

    // Scroll-triggered animations
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        } else {
          entry.target.classList.remove('is-visible');
        }
      });
    }, {
      rootMargin: "0px",
      threshold: 0.1
    });

    document.querySelectorAll('.animate-on-scroll').forEach(element => {
      observer.observe(element);
    });

    // Intersection Observer for Active Nav Links
    const sections = document.querySelectorAll('section, #portfolio');
    const navLinksList = document.querySelectorAll('.nav-links a');

    const navObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        const id = entry.target.id;
        const navLink = document.querySelector(`.nav-links a[href="#${id}"]`);

        if (entry.isIntersecting) {
          navLinksList.forEach(link => link.classList.remove('active-link'));
          if (navLink) {
            navLink.classList.add('active-link');
          }
        }
      });
    }, {
      rootMargin: "-20% 0px -80% 0px"
    });

    sections.forEach(section => {
      navObserver.observe(section);
    });

    // Custom form handler for mailto
    const contactForm = document.getElementById('contactForm');

    contactForm.addEventListener('submit', function(event) {
      event.preventDefault();

      const message = document.getElementById('message').value;
      const subject = document.getElementById('subject').value || "Inquiry from your Portfolio";

      const mailtoLink = `mailto:aaronmansueto9@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(message)}`;
      
      window.location.href = mailtoLink;
    });
  </script>
</body>
</html>
