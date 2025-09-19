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
      /* Pure black background, no gradients */
      background: #000000;
      color: #ffffff;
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
      color: #ffffff;
      text-shadow: none;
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
      /* Pure black navbar background */
      background: rgba(0, 0, 0, 0.95);
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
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
        /* Pure white logo text */
        color: #ffffff;
        text-shadow: none;
        transition: color 0.3s;
    }

    .logo:hover .logo-text {
        color: #ffffff;
        text-shadow: none;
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
      color: #ffffff;
      text-decoration: none;
      font-size: 1rem;
      transition: color 0.3s, text-shadow 0.3s, border-bottom 0.3s;
      padding-bottom: 5px;
    }

    .nav-links a:hover {
      color: #ffffff;
      text-shadow: none;
    }
    
    .nav-links a.active-link {
      color: #ffffff;
      text-shadow: none;
      border-bottom: 2px solid #ffffff;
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
      background-color: #ffffff;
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
      
      /* Section padding adjustments for mobile */
      section {
        padding: 4rem 1rem;
      }
      
      /* Hero section mobile adjustments - keep text left aligned */
      .hero {
        min-height: 80vh;
        padding-top: 4rem;
        text-align: left; /* Changed from center to left */
        flex-direction: column;
        align-items: flex-start; /* Align items to the left */
      }
      
      .hero-text {
        flex: 1 1 100%;
        text-align: left; /* Ensure text stays left aligned */
      }
      
      .hero-buttons {
        flex-direction: column;
        align-items: flex-start; /* Changed from center to flex-start */
        gap: 0.8rem;
      }
      
      .btn {
        width: 200px;
        text-align: center;
      }
      
      /* Making hero image much smaller and removing frame */
      .hero-img img {
        max-width: 150px; /* Reduced from 250px */
        border: none; /* Removed frame */
        border-radius: 0; /* Removed rounded corners */
        box-shadow: none; /* Removed shadow */
      }
      
      /* About section mobile adjustments - fix photo height */
      .about-content {
        gap: 2rem;
        flex-direction: column;
      }
      
      .about-text {
        flex: 1 1 100%;
        text-align: center;
      }
      
      .about-text p {
        font-size: 1rem;
      }
      
      .about-img {
        max-width: 200px;
        height: auto; /* Allow natural height */
        min-height: 300px; /* Maintain minimum height */
      }
      
      .about-img img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Maintain aspect ratio without cutting */
        object-position: center; /* Center the image */
      }
      
      /* Carousel mobile adjustments */
      .carousel {
        max-width: 250px;
        min-height: 350px;
      }
      
      .card {
        width: 200px;
        height: 280px;
      }
      
      .card img {
        width: 180px;
        height: 240px;
      }
      
      /* Typography slider mobile adjustments - making images much smaller to show dots */
      .slider-container {
        max-width: 100%;
        height: auto;
        position: relative;
        padding: 0 5px;
      }
      
      .slider-wrapper {
        /* Making slider much smaller with more space for dots */
        grid-template-columns: 1fr 80px; /* Much more space for dots */
        gap: 0.5rem;
        max-width: 140px; /* Reduced from 180px to 140px */
        margin: 0 auto;
      }
      
      .image-container {
        /* Making images tiny to ensure dots are visible */
        max-width: 60px; /* Reduced from 120px to 60px */
        max-height: 60px; /* Reduced from 100px to 60px */
      }
      
      .slide img {
        max-width: 100%;
        /* Making image height very small */
        max-height: 50px; /* Reduced from 80px to 50px */
        object-fit: contain;
      }
      
      .dots {
        gap: 15px; /* More gap for better visibility */
        padding-right: 15px; /* More padding for more space */
        position: relative;
        right: 0;
        top: 0;
        transform: none;
        height: 100%;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      
      .dot {
        /* Making dots bigger and more visible */
        width: 16px; /* Increased dot size */
        height: 16px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        border: 4px solid #ffffff; /* Even thicker border */
        cursor: pointer;
        transition: all 0.3s ease;
      }
      
      .dot.active {
        background: #ffffff;
        transform: scale(1.4); /* Larger scale for active state */
      }
    }

    @media (max-width: 480px) {
      section {
        padding: 3rem 0.5rem;
      }
      
      /* Further reducing hero image size for very small screens */
      .hero-img img {
        max-width: 120px;
      }
      
      /* Even smaller slider for very small screens to ensure dots are visible */
      .slider-wrapper {
        /* Making slider extremely small for tiny screens */
        max-width: 120px; /* Much smaller from 160px to 120px */
        grid-template-columns: 1fr 90px; /* Even more space for dots */
      }
      
      .image-container {
        /* Making images extremely tiny */
        max-width: 50px; /* Much smaller - reduced from 90px to 50px */
        max-height: 50px; /* Reduced height */
      }
      
      .slide img {
        /* Making image height extremely small */
        max-height: 40px; /* Much smaller height from 60px to 40px */
      }
      
      .dots {
        padding-right: 20px; /* Even more padding for dots */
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

    /* Removing frame styling from hero image */
    .hero-img img {
      width: 100%;
      max-width: 500px;
      height: auto;
      border-radius: 0; /* Removed rounded corners */
      border: none; /* Removed border */
      box-shadow: none; /* Removed shadow */
      transition: none; /* Removed hover effects */
    }

    .hero-text .subtitle {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        text-shadow: none;
    }

    .hero-text .subtitle .blue-text {
        /* Pure white accent text */
        color: #ffffff;
        text-shadow: none;
    }
    
    .hero-text .subtitle .white-text {
        color: #ffffff;
    }

    .typed-text-container {
        display: flex;
        align-items: center;
        min-height: 3rem;
    }

    .typed-text {
      font-size: 2rem;
      font-weight: bold;
      color: #ffffff; 
      text-shadow: none;
    }

    .cursor {
      display: inline-block;
      width: 3px;
      height: 2rem;
      background-color: #ffffff;
      margin-left: 5px;
      animation: blink 1s step-end infinite;
    }

    @keyframes blink {
      from, to {
        background-color: transparent;
      }
      50% {
        background-color: #ffffff;
      }
    }

    .hero-text .new-hero-title {
      color: #ffffff;
      font-size: 1.2rem;
      margin-top: 1rem;
      text-shadow: none;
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
        /* Removed gradient, using solid black */
        background: #000000;
        background-size: 300% 300%;
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
    }

    .btn:hover::before {
        opacity: 0.8;
        animation: glow-pulse 2s infinite, gradient-shift 1.5s ease infinite;
    }

    @keyframes glow-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    @keyframes gradient-shift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .btn-primary {
        /* Pure white button background */
        background: #ffffff;
        color: #000000;
        box-shadow: none;
    }

    .btn-primary:hover {
        background: #000000;
        color: #ffffff;
        box-shadow: none;
    }

    .btn-secondary {
        background: transparent;
        color: #ffffff;
        border: 2px solid #ffffff;
    }

    .btn-secondary:hover {
        background: #ffffff;
        color: #000000;
        box-shadow: none;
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
        color: #ffffff;
        text-shadow: none;
        margin-bottom: 0.5rem;
        font-size: 1.5rem;
    }

    .about-text p {
      font-size: 1.1rem;
      line-height: 1.6;
      max-width: 700px;
      margin: auto;
      text-shadow: none;
    }

    .about-img {
      flex: 1 1 200px;
      max-width: 250px;
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      /* Pure white border */
      border: 3px solid #ffffff;
      box-shadow: none;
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
      background: rgba(255, 255, 255, 0.1);
      /* Pure white border */
      border: 2px solid #ffffff;
      box-shadow: none;
      border-radius: 20px;
      overflow: hidden;
      transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out, z-index 0.5s ease-in-out;
    }
    .card-inner:hover {
      transform: scale(1.15) translateZ(20px);
      box-shadow: none;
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
      /* Pure white button background */
      background: #ffffff;
      color: #000000;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      cursor: pointer;
      margin: 0 10px;
    }
    .controls button:hover {
      background: #000000;
      color: #ffffff;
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
      max-width: 800px;
      width: 100%;
    }

    .image-container {
      position: relative;
      border-radius: 20px;
      border: 2px solid #ffffff;
      box-shadow: none;
      overflow: hidden;
      width: 100%;
      height: 100%; 
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto;
      transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out, width 0.5s ease-in-out, height 0.5s ease-in-out;
      transform-origin: center center;
      /* Further reducing max dimensions to ensure dots are visible */
      max-width: 500px;
      max-height: 400px;
    }

    .image-container:hover {
        transform: scale(1.15);
        box-shadow: none;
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
      /* Pure white curve line */
      border-right: 3px solid #ffffff;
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
      /* Pure white active dot */
      background: #ffffff;
      transform: scale(1.3);
      box-shadow: none;
    }
    
    .image-container:hover .slider-img.active {
        transform: scale(1);
    }

    /* FILM TAPE PHOTOGRAPHY SECTION */
    .film-tape-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 2rem;
      overflow: hidden;
      position: relative;
    }

    .film-strip {
      position: relative;
      width: 100%;
      max-width: 900px;
      height: 300px;
      background: #000000;
      border: 2px solid #ffffff;
      border-radius: 15px;
      overflow: hidden;
      /* Film perforations using pseudo-elements */
    }

    .film-strip::before,
    .film-strip::after {
      content: '';
      position: absolute;
      top: 0;
      width: 20px;
      height: 100%;
      background: repeating-linear-gradient(
        to bottom,
        transparent 0px,
        transparent 15px,
        #ffffff 15px,
        #ffffff 25px
      );
      z-index: 2;
    }

    .film-strip::before {
      left: 0;
    }

    .film-strip::after {
      right: 0;
    }

    .film-frames {
      display: flex;
      height: 100%;
      transition: transform 0.5s ease-in-out;
      padding: 0 30px;
      align-items: center;
      gap: 20px;
    }

    .film-frame {
      flex: 0 0 200px;
      height: 250px;
      position: relative;
      border: 2px solid #ffffff;
      border-radius: 8px;
      overflow: hidden;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .film-frame:hover {
      transform: scale(1.05) translateY(-5px);
      box-shadow: 0 10px 20px rgba(255, 255, 255, 0.2);
    }

    .film-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: opacity 0.3s ease;
    }

    .film-frame:hover img {
      opacity: 0.9;
    }

    .film-controls {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-top: 2rem;
    }

    .film-nav-btn {
      background: #ffffff;
      color: #000000;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: bold;
    }

    .film-nav-btn:hover {
      background: #000000;
      color: #ffffff;
      transform: translateY(-2px);
    }

    .film-nav-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: none;
    }

    @media (max-width: 768px) {
      .film-strip {
        height: 250px;
      }
      
      .film-frame {
        flex: 0 0 150px;
        height: 200px;
      }
      
      .film-frames {
        gap: 15px;
        padding: 0 25px;
      }
    }

    /* CONTACT SECTION */
    .contact-section {
      max-width: 1100px;
      margin: auto;
      background: rgba(0, 0, 0, 0.8);
      border-radius: 20px;
      padding: 2rem 4rem;
      box-shadow: none;
      border: 1px solid rgba(255, 255, 255, 0.2);
      position: relative;
      z-index: 0;
    }

    .contact-title {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 2rem;
      color: #ffffff;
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
      color: #ffffff;
      font-size: 1.5rem;
    }

    .social {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.2rem;
      font-size: 1rem;
      color: #ffffff;
      text-decoration: none;
      transition: transform 0.3s;
      word-break: break-word;
    }

    .social i {
      font-size: 1.4rem;
      color: #ffffff;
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
      background: rgba(0, 0, 0, 0.8);
      border: 1px solid #ffffff;
      border-radius: 8px;
      color: #ffffff;
      font-size: 1rem;
    }

    button {
      /* Pure white button background */
      background: #ffffff;
      color: #000000;
      border: none;
      padding: 0.7rem;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #000000;
      color: #ffffff;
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

    h1, h2, h3 {
        /* Pure white headings, no gradients */
        color: #ffffff;
        background: none;
        -webkit-background-clip: unset;
        -webkit-text-fill-color: unset;
        background-clip: unset;
    }

    .card, .project-card, .skill-card {
        /* Pure black background with white border */
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
    }

    /* Timeline Animation Styles */
    #timeline-section {
      padding: 80px 20px;
      background: #000;
      position: relative;
      overflow: hidden;
    }

    #timeline-section h2 {
      color: #fff;
      text-align: center;
      margin-bottom: 60px;
      font-size: 2.5rem;
      font-weight: 300;
      letter-spacing: 2px;
    }

    .timeline-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      position: relative;
    }

    .timeline-line {
      position: absolute;
      left: 50%;
      top: 0;
      bottom: 0;
      width: 2px;
      background: #ffffff;
      transform: translateX(-50%);
    }

    .timeline-items {
      display: flex;
      flex-direction: column;
      gap: 60px;
      position: relative;
    }

    .timeline-item {
      display: flex;
      align-items: center;
      position: relative;
      opacity: 1;
      transition: all 0.5s ease;
    }

    .timeline-item:nth-child(odd) {
      flex-direction: row;
    }

    .timeline-item:nth-child(even) {
      flex-direction: row-reverse;
    }

    .timeline-node {
      width: 20px;
      height: 20px;
      background: #ffffff;
      border-radius: 50%;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      transition: all 0.3s ease;
    }

    .timeline-item.active .timeline-node {
      background: #ff6b35;
      transform: translateX(-50%) scale(1.2);
    }

    .timeline-image {
      width: 300px;
      height: 200px;
      border-radius: 15px;
      border: 2px solid #ffffff;
      object-fit: cover;
      margin: 0 40px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .timeline-image:hover {
      transform: scale(1.1);
      box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
    }

    .timeline-connecting-line {
      width: 40px;
      height: 2px;
      background: #ffffff;
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translateY(-50%);
    }

    .timeline-item:nth-child(odd) .timeline-connecting-line {
      transform: translateY(-50%) translateX(-100%);
    }

    .timeline-item:nth-child(even) .timeline-connecting-line {
      transform: translateY(-50%) translateX(0%);
    }

    @media (max-width: 768px) {
      .timeline-items {
        gap: 40px;
      }
      
      .timeline-image {
        width: 250px;
        height: 170px;
        margin: 0 20px;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <a href="#hero" class="logo">
      <img src="navigation_logo.png" alt="Logo" class="logo-icon">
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
        <!-- Making download CV button functional -->
        <a href="cv.pdf" class="btn btn-secondary" download="AaronMansueto_CV.pdf">Download CV</a>
      </div>
    </div>
    <div class="hero-img animate-on-scroll fadeInRight">
      <img src="hero.png" alt="Hero image">
    </div>
  </section>

  <section id="about" class="about">
    <div class="about-content">
      <div class="about-img animate-on-scroll fadeInLeft">
        <img src="about.png" alt="Aaron Mansueto Profile Image">
      </div>
      <div class="about-text animate-on-scroll fadeInRight">
        <h4>About</h4>
        <p>Hi, I'm Aaron Mansueto, and this portfolio is a collection of my creative work from my multimedia elective classes. Over the past four years, I've explored various aspects of design, from logo creation, typography, photography, and rendering 3D to more experimental concepts. This space is a showcase of my journey and the skills I've developed along the way. I'm excited to share these projects and the lessons I've learned from each one.</p>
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

    <!-- FILM TAPE PHOTOGRAPHY SECTION -->
    <section id="photography-section">
      <h2>Photography Collection (Film Tape)</h2>
      <div class="film-tape-container animate-on-scroll fadeInUp">
        <div class="film-strip">
          <div class="film-frames" id="film-frames"></div>
        </div>
      </div>
      <div class="film-controls">
        <button class="film-nav-btn" id="film-prev">⟵ Previous</button>
        <button class="film-nav-btn" id="film-next">Next ⟶</button>
      </div>
    </section>

    <!-- Timeline Animation Section -->
    <section id="timeline-section">
      <h2>Picture Timeline (Blend Animation)</h2>
      <div class="timeline-container animate-on-scroll fadeInUp">
        <div class="timeline-line"></div>
        <div class="timeline-items">
          <div class="timeline-item active">
            <div class="timeline-node"></div>
            <div class="timeline-connecting-line"></div>
            <img src="blend2.jpg" alt="Timeline Image 1" class="timeline-image">
          </div>
          <div class="timeline-item">
            <div class="timeline-node"></div>
            <div class="timeline-connecting-line"></div>
            <img src="blendd1.jpg" alt="Timeline Image 2" class="timeline-image">
          </div>
          <div class="timeline-item">
            <div class="timeline-node"></div>
            <div class="timeline-connecting-line"></div>
            <img src="blend3.jpg" alt="Timeline Image 3" class="timeline-image">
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
        <a class="social" href="https://www.facebook.com/deron.skie" target="_blank">
          <i class="fab fa-facebook-square"></i>
          Aaron Mansueto
        </a>
        <a class="social" href="https://www.instagram.com/4rpaul" target="_blank">
          <i class="fab fa-instagram"></i>
          4rpaul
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
        "typo1.png",
        "typo2.png",
        "typo3.jpg",
        "typo4.jpg",
        "typo5.jpg"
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

        const maxWidth = 600;
        const maxHeight = 450;
        const maxViewportHeight = Math.min(450, window.innerHeight * 0.6);
        
        let newWidth = activeImg.naturalWidth;
        let newHeight = activeImg.naturalHeight;
        
        const widthRatio = maxWidth / newWidth;
        const heightRatio = maxHeight / newHeight;
        const viewportHeightRatio = maxViewportHeight / newHeight;
        const scaleFactor = Math.min(widthRatio, heightRatio, viewportHeightRatio, 1);
        
        newWidth = newWidth * scaleFactor;
        newHeight = newHeight * scaleFactor;

        imageContainer.style.width = newWidth + 'px';
        imageContainer.style.height = newHeight + 'px';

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

    // Film Tape Photography functionality
    const filmFrames = document.getElementById('film-frames');
    const filmPrevBtn = document.getElementById('film-prev');
    const filmNextBtn = document.getElementById('film-next');
    const photographyImages = [
      "p1.jpg",
      "p2.jpg", 
      "p3.jpg",
      "p4.jpg",
      "p5.jpg",
      "p6.jpg",
      "p7.jpg"
    ];

    let filmCurrentIndex = 0;
    const filmVisibleFrames = 3;

    function createFilmFrames() {
      filmFrames.innerHTML = '';
      
      photographyImages.forEach(src => {
        const frame = document.createElement('div');
        frame.classList.add('film-frame');
        
        const img = document.createElement('img');
        img.src = src;
        img.alt = `Photography ${src}`;
        
        frame.appendChild(img);
        filmFrames.appendChild(frame);
      });
    }

    function updateFilmPosition() {
      const frameWidth = 220;
      const translateX = -filmCurrentIndex * frameWidth;
      filmFrames.style.transform = `translateX(${translateX}px)`;
      
      filmPrevBtn.disabled = filmCurrentIndex === 0;
      filmNextBtn.disabled = filmCurrentIndex >= photographyImages.length - filmVisibleFrames;
    }

    function initFilmTape() {
      createFilmFrames();
      updateFilmPosition();
      
      filmPrevBtn.addEventListener('click', () => {
        if (filmCurrentIndex > 0) {
          filmCurrentIndex--;
          updateFilmPosition();
        }
      });
      
      filmNextBtn.addEventListener('click', () => {
        if (filmCurrentIndex < photographyImages.length - filmVisibleFrames) {
          filmCurrentIndex++;
          updateFilmPosition();
        }
      });
    }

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

    // Timeline Animation Functionality
    let currentTimelineStep = 0;
    const timelineItems = document.querySelectorAll('.timeline-item');
    const timelineBackground = document.getElementById('timeline-bg');
    const timelinePrevBtn = document.getElementById('timeline-prev');
    const timelineNextBtn = document.getElementById('timeline-next');

    function showTimelineStep(step) {
        timelineItems.forEach((item, index) => {
            if (index === step) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    }

    function nextTimelineStep() {
        if (currentTimelineStep < timelineItems.length - 1) {
            currentTimelineStep++;
            showTimelineStep(currentTimelineStep);
        }
    }

    function prevTimelineStep() {
        if (currentTimelineStep > 0) {
            currentTimelineStep--;
            showTimelineStep(currentTimelineStep);
        }
    }

    // Timeline event listeners
    if (timelineNextBtn) {
        timelineNextBtn.addEventListener('click', nextTimelineStep);
    }
    if (timelinePrevBtn) {
        timelinePrevBtn.addEventListener('click', prevTimelineStep);
    }

    // Auto-advance timeline
    setInterval(() => {
        nextTimelineStep();
        if (currentTimelineStep === timelineItems.length - 1) {
            setTimeout(() => {
                currentTimelineStep = -1;
                timelineItems.forEach(item => item.classList.remove('active'));
            }, 2000);
        }
    }, 3000);

    // Initialize timeline
    showTimelineStep(0);

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(typeAndDelete, 1000);
        initFilmTape();
    });

    window.addEventListener('resize', arrangeCards);
  </script>
</body>
</html>
