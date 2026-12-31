<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SKUL | School Attendance Management System</title>

    <meta name="description" content="SKUL is a modern school attendance management platform designed to promote accountability, discipline and institutional progress.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --skul-burgundy: #702d40;
            --skul-burgundy-dark: #351522;
            --skul-orange: #f28a3c;
            --skul-black: #090709;
            --skul-surface: #151014;
            --skul-cream: #f8f5ef;
            --skul-white: #ffffff;
            --skul-text: #292329;
            --skul-muted: #777078;
            --skul-border: rgba(112, 45, 64, 0.12);
            --transition: all 0.35s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--skul-text);
            background: var(--skul-cream);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* =====================================
           GLOBAL ANIMATIONS
        ===================================== */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes floatGlow {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(35px, -25px) scale(1.12);
            }
        }

        @keyframes floatSecond {
            0%, 100% {
                transform: translate(0, 0);
            }
            50% {
                transform: translate(-25px, 30px);
            }
        }

        @keyframes pulseGlow {
            0%, 100% {
                opacity: 0.35;
                box-shadow: 0 0 20px rgba(242, 138, 60, 0.08);
            }
            50% {
                opacity: 0.8;
                box-shadow: 0 0 35px rgba(242, 138, 60, 0.2);
            }
        }

        @keyframes scrollLine {
            0% {
                transform: translateY(-100%);
            }
            100% {
                transform: translateY(250%);
            }
        }

        @keyframes rotateSlow {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* =====================================
           NAVIGATION
        ===================================== */

        .skul-navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 24px 7%;
            animation: fadeIn 1s ease both;
        }

        .navbar-inner {
            max-width: 1400px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .skul-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-symbol {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(242, 138, 60, 0.55);
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--skul-orange);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 800;
            background: rgba(242, 138, 60, 0.08);
            box-shadow: 0 0 25px rgba(242, 138, 60, 0.08);
        }

        .logo-name {
            color: white;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo-subtitle {
            display: block;
            font-size: 9px;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.55);
            font-weight: 600;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-links a {
            color: rgba(255,255,255,0.72);
            font-size: 13px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:not(.nav-button)::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--skul-orange);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: white;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-button {
            padding: 12px 23px;
            background: var(--skul-orange);
            color: var(--skul-black) !important;
            border-radius: 7px;
            transition: var(--transition);
        }

        .nav-button:hover {
            background: #ffa35d;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(242, 138, 60, 0.2);
        }

        .menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            font-size: 23px;
            width: 43px;
            height: 43px;
            border-radius: 8px;
            cursor: pointer;
        }

        /* =====================================
           HERO SECTION
        ===================================== */

        .hero {
            position: relative;
            min-height: 760px;
            height: 100vh;
            max-height: 950px;
            background:
                radial-gradient(ellipse at 75% 45%, rgba(112,45,64,0.23), transparent 45%),
                linear-gradient(125deg, #090709 0%, #160e14 55%, #24111c 100%);
            color: white;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 65px 65px;
            mask-image: linear-gradient(to bottom, black, transparent 95%);
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .hero-glow-one {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(112,45,64,0.34), transparent 70%);
            top: 15%;
            right: -100px;
            animation: floatGlow 12s ease-in-out infinite;
        }

        .hero-glow-two {
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(242,138,60,0.12), transparent 70%);
            bottom: -120px;
            left: -80px;
            animation: floatSecond 14s ease-in-out infinite;
        }

        .hero-glow-three {
            width: 170px;
            height: 170px;
            border: 1px solid rgba(242,138,60,0.13);
            top: 28%;
            left: 54%;
            animation: rotateSlow 35s linear infinite;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 150px 7% 100px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 60px;
        }

        .hero-text {
            animation: fadeUp 1s 0.2s ease both;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--skul-orange);
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 27px;
        }

        .hero-label::before {
            content: '';
            height: 1px;
            width: 35px;
            background: var(--skul-orange);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(43px, 5.3vw, 76px);
            line-height: 1.12;
            font-weight: 700;
            letter-spacing: -1.5px;
            max-width: 720px;
        }

        .hero h1 span {
            color: var(--skul-orange);
            display: block;
            font-style: italic;
        }

        .hero-description {
            margin-top: 27px;
            max-width: 570px;
            font-size: 15px;
            line-height: 1.9;
            color: rgba(255,255,255,0.62);
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 37px;
            flex-wrap: wrap;
        }

        .primary-button,
        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 27px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            transition: var(--transition);
        }

        .primary-button {
            background: var(--skul-orange);
            color: var(--skul-black);
            box-shadow: 0 8px 30px rgba(242,138,60,0.13);
        }

        .primary-button:hover {
            transform: translateY(-4px);
            background: #ffa35d;
            box-shadow: 0 12px 35px rgba(242,138,60,0.25);
        }

        .secondary-button {
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .secondary-button:hover {
            background: rgba(255,255,255,0.08);
            border-color: var(--skul-orange);
            transform: translateY(-4px);
        }

        .hero-note {
            margin-top: 38px;
            display: flex;
            align-items: center;
            gap: 13px;
            color: rgba(255,255,255,0.48);
            font-size: 11px;
            letter-spacing: 0.4px;
        }

        .hero-note span {
            color: var(--skul-orange);
            font-size: 17px;
        }

        /* HERO VISUAL */

        .hero-visual {
            position: relative;
            min-height: 440px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 1.4s 0.5s ease both;
        }

        .visual-ring {
            position: absolute;
            width: 370px;
            height: 370px;
            border: 1px solid rgba(242,138,60,0.18);
            border-radius: 50%;
            animation: rotateSlow 40s linear infinite;
        }

        .visual-ring::before,
        .visual-ring::after {
            content: '';
            position: absolute;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--skul-orange);
            box-shadow: 0 0 18px var(--skul-orange);
        }

        .visual-ring::before {
            top: 40px;
            left: 60px;
        }

        .visual-ring::after {
            bottom: 50px;
            right: 25px;
        }

        .dashboard-preview {
            position: relative;
            z-index: 2;
            width: min(100%, 440px);
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(255,255,255,0.09), rgba(255,255,255,0.025));
            backdrop-filter: blur(18px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.35);
            transform: rotate(-3deg);
            transition: transform 0.5s ease;
        }

        .dashboard-preview:hover {
            transform: rotate(0deg) translateY(-8px);
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
        }

        .preview-heading {
            color: white;
            font-size: 14px;
            font-weight: 700;
        }

        .preview-tag {
            color: var(--skul-orange);
            font-size: 9px;
            letter-spacing: 1px;
            font-weight: 700;
            background: rgba(242,138,60,0.1);
            padding: 7px 10px;
            border-radius: 20px;
        }

        .preview-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .preview-stat {
            padding: 17px;
            border-radius: 10px;
            background: rgba(255,255,255,0.055);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .preview-stat small {
            color: rgba(255,255,255,0.48);
            font-size: 10px;
        }

        .preview-stat strong {
            display: block;
            color: white;
            font-size: 25px;
            margin-top: 7px;
        }

        .preview-stat strong.orange {
            color: var(--skul-orange);
        }

        .preview-bottom {
            margin-top: 20px;
            padding: 16px;
            border-radius: 10px;
            background: rgba(112,45,64,0.23);
        }

        .preview-bottom p {
            color: rgba(255,255,255,0.65);
            font-size: 10px;
            margin-bottom: 12px;
        }

        .progress-track {
            width: 100%;
            height: 6px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            overflow: hidden;
        }

        .progress-fill {
            width: 82%;
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--skul-burgundy), var(--skul-orange));
            animation: pulseGlow 3s ease-in-out infinite;
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            padding: 15px 18px;
            border-radius: 10px;
            background: #21151e;
            border: 1px solid rgba(242,138,60,0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            animation: floatSecond 6s ease-in-out infinite;
        }

        .floating-card-one {
            top: 30px;
            right: -15px;
        }

        .floating-card-two {
            bottom: 28px;
            left: -25px;
            animation-delay: 1s;
        }

        .floating-card small {
            display: block;
            color: rgba(255,255,255,0.5);
            font-size: 9px;
            margin-bottom: 5px;
        }

        .floating-card strong {
            color: var(--skul-orange);
            font-size: 15px;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
            color: rgba(255,255,255,0.38);
            font-size: 9px;
            letter-spacing: 2px;
            z-index: 2;
        }

        .scroll-line {
            width: 1px;
            height: 30px;
            background: rgba(255,255,255,0.15);
            overflow: hidden;
        }

        .scroll-line::after {
            content: '';
            display: block;
            width: 100%;
            height: 40%;
            background: var(--skul-orange);
            animation: scrollLine 1.5s ease-in-out infinite;
        }

        /* =====================================
           GENERAL SECTION STYLES
        ===================================== */

        .section {
            padding: 110px 7%;
        }

        .section-container {
            max-width: 1250px;
            margin: 0 auto;
        }

        .section-heading {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 55px;
        }

        .section-label {
            display: inline-block;
            color: var(--skul-burgundy);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--skul-burgundy-dark);
            font-size: clamp(30px, 3.5vw, 45px);
            line-height: 1.25;
        }

        .section-heading p {
            margin-top: 17px;
            color: var(--skul-muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* =====================================
           INTRODUCTION
        ===================================== */

        .introduction {
            background: var(--skul-cream);
            position: relative;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 85px;
            align-items: center;
        }

        .intro-content .section-label {
            text-align: left;
        }

        .intro-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(33px, 4vw, 48px);
            color: var(--skul-burgundy-dark);
            line-height: 1.25;
            margin-bottom: 23px;
        }

        .intro-content p {
            font-size: 14px;
            line-height: 2;
            color: var(--skul-muted);
            margin-bottom: 17px;
        }

        .intro-highlight {
            border-left: 3px solid var(--skul-orange);
            padding: 15px 20px;
            background: rgba(112,45,64,0.045);
            margin-top: 25px;
            color: var(--skul-burgundy-dark);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.8;
        }

        .intro-visual {
            min-height: 400px;
            border-radius: 18px;
            background:
                radial-gradient(circle at 80% 20%, rgba(242,138,60,0.2), transparent 35%),
                linear-gradient(145deg, #351522, #130c11);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 25px 60px rgba(53,21,34,0.14);
        }

        .intro-visual::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(242,138,60,0.2);
            border-radius: 50%;
            animation: rotateSlow 40s linear infinite;
        }

        .intro-visual::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .intro-emblem {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .intro-emblem strong {
            display: block;
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 75px;
            letter-spacing: 5px;
        }

        .intro-emblem span {
            display: block;
            color: var(--skul-orange);
            font-size: 10px;
            letter-spacing: 5px;
            font-weight: 700;
            margin-top: 12px;
        }

        /* =====================================
           FEATURES
        ===================================== */

        .features {
            background: #fff;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            padding: 32px 27px;
            border: 1px solid var(--skul-border);
            border-radius: 12px;
            background: white;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--skul-orange);
            transition: width 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 20px 45px rgba(53,21,34,0.09);
            border-color: rgba(242,138,60,0.3);
        }

        .feature-card:hover::before {
            width: 100%;
        }

        .feature-icon {
            width: 53px;
            height: 53px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--skul-burgundy);
            background: rgba(112,45,64,0.08);
            font-size: 23px;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            color: white;
            background: var(--skul-burgundy);
            transform: rotate(-5deg);
        }

        .feature-card h3 {
            color: var(--skul-burgundy-dark);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--skul-muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .feature-number {
            position: absolute;
            top: 20px;
            right: 22px;
            color: rgba(112,45,64,0.1);
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
        }

        /* =====================================
           PHILOSOPHY / VALUES
        ===================================== */

        .philosophy {
            background:
                radial-gradient(circle at 10% 90%, rgba(112,45,64,0.25), transparent 35%),
                linear-gradient(120deg, #120b10, #351522);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .philosophy::before {
            content: '';
            position: absolute;
            width: 450px;
            height: 450px;
            border: 1px solid rgba(242,138,60,0.1);
            border-radius: 50%;
            right: -170px;
            top: -200px;
        }

        .philosophy-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 850px;
            margin: auto;
        }

        .philosophy .section-label {
            color: var(--skul-orange);
        }

        .philosophy h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4.5vw, 55px);
            line-height: 1.3;
            color: white;
        }

        .philosophy h2 span {
            color: var(--skul-orange);
            font-style: italic;
        }

        .philosophy p {
            max-width: 680px;
            margin: 23px auto 0;
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            line-height: 2;
        }

        .philosophy-line {
            width: 65px;
            height: 2px;
            background: var(--skul-orange);
            margin: 35px auto 0;
        }

        /* =====================================
           PLATFORM BENEFITS
        ===================================== */

        .benefits {
            background: var(--skul-cream);
        }

        .benefit-layout {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 75px;
            align-items: center;
        }

        .benefit-intro h2 {
            font-family: 'Playfair Display', serif;
            color: var(--skul-burgundy-dark);
            font-size: clamp(32px, 4vw, 45px);
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .benefit-intro p {
            color: var(--skul-muted);
            font-size: 14px;
            line-height: 1.9;
        }

        .benefit-list {
            display: grid;
            gap: 17px;
        }

        .benefit-item {
            display: flex;
            gap: 18px;
            padding: 22px;
            background: white;
            border-radius: 10px;
            border: 1px solid var(--skul-border);
            transition: var(--transition);
        }

        .benefit-item:hover {
            transform: translateX(8px);
            border-color: rgba(242,138,60,0.4);
            box-shadow: 0 10px 30px rgba(53,21,34,0.05);
        }

        .benefit-check {
            flex-shrink: 0;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(242,138,60,0.13);
            color: var(--skul-burgundy);
            font-weight: 800;
        }

        .benefit-item h3 {
            font-size: 14px;
            color: var(--skul-burgundy-dark);
            margin-bottom: 5px;
        }

        .benefit-item p {
            color: var(--skul-muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* =====================================
           CALL TO ACTION
        ===================================== */

        .cta-section {
            padding: 90px 7%;
            background: white;
        }

        .cta-box {
            max-width: 1250px;
            margin: auto;
            padding: 65px 45px;
            border-radius: 17px;
            background:
                radial-gradient(circle at 90% 10%, rgba(242,138,60,0.15), transparent 30%),
                linear-gradient(125deg, #351522, #160e14);
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-box::after {
            content: '';
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(242,138,60,0.13);
            border-radius: 50%;
            right: -100px;
            bottom: -130px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 2;
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 45px);
            line-height: 1.3;
        }

        .cta-box p {
            position: relative;
            z-index: 2;
            max-width: 620px;
            margin: 17px auto 28px;
            color: rgba(255,255,255,0.62);
            font-size: 13px;
            line-height: 1.9;
        }

        .cta-box .primary-button {
            position: relative;
            z-index: 2;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .footer {
            background: #090709;
            color: white;
            padding: 65px 7% 25px;
        }

        .footer-container {
            max-width: 1250px;
            margin: auto;
        }

        .footer-main {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 65px;
            padding-bottom: 50px;
        }

        .footer-about p {
            max-width: 360px;
            color: rgba(255,255,255,0.48);
            font-size: 12px;
            line-height: 2;
            margin-top: 20px;
        }

        .footer-column h3 {
            color: white;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .footer-column a {
            display: block;
            color: rgba(255,255,255,0.5);
            font-size: 12px;
            margin-bottom: 14px;
            transition: var(--transition);
        }

        .footer-column a:hover {
            color: var(--skul-orange);
            transform: translateX(4px);
        }

        .footer-bottom {
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            color: rgba(255,255,255,0.38);
            font-size: 10px;
        }

        .footer-bottom span {
            color: var(--skul-orange);
        }

        /* =====================================
           SCROLL REVEAL ANIMATION
        ===================================== */

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-1 {
            transition-delay: 0.12s;
        }

        .delay-2 {
            transition-delay: 0.24s;
        }

        .delay-3 {
            transition-delay: 0.36s;
        }

        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */

        @media (max-width: 1050px) {
            .hero-content {
                gap: 25px;
            }

            .hero h1 {
                font-size: 55px;
            }

            .hero-visual {
                transform: scale(0.9);
            }

            .intro-grid,
            .benefit-layout {
                gap: 45px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 760px) {
            .skul-navbar {
                padding: 17px 5%;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                position: absolute;
                top: 76px;
                left: 5%;
                right: 5%;
                padding: 22px;
                border-radius: 12px;
                background: #1b1118;
                border: 1px solid rgba(255,255,255,0.1);
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 22px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            }

            .nav-links.show {
                display: flex;
                animation: fadeUp 0.3s ease both;
            }

            .nav-links a {
                font-size: 13px;
            }

            .nav-button {
                text-align: center;
            }

            .hero {
                min-height: auto;
                height: auto;
                max-height: none;
            }

            .hero-content {
                grid-template-columns: 1fr;
                padding: 145px 7% 100px;
                text-align: center;
            }

            .hero-label {
                justify-content: center;
            }

            .hero h1 {
                font-size: clamp(42px, 10vw, 62px);
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-note {
                justify-content: center;
            }

            .hero-visual {
                min-height: 390px;
                transform: scale(0.9);
                margin-top: -10px;
            }

            .visual-ring {
                width: 320px;
                height: 320px;
            }

            .scroll-indicator {
                display: none;
            }

            .section {
                padding: 80px 7%;
            }

            .intro-grid,
            .benefit-layout {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .intro-visual {
                min-height: 310px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                margin-bottom: 38px;
            }

            .footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }

            .footer-about {
                grid-column: 1 / -1;
            }

            .cta-section {
                padding: 65px 5%;
            }

            .cta-box {
                padding: 50px 22px;
            }
        }

        @media (max-width: 480px) {
            .hero-content {
                padding-left: 6%;
                padding-right: 6%;
            }

            .hero h1 {
                font-size: 40px;
            }

            .hero-actions {
                flex-direction: column;
                width: 100%;
            }

            .primary-button,
            .secondary-button {
                width: 100%;
            }

            .hero-visual {
                min-height: 350px;
                transform: scale(0.83);
                margin-left: -15px;
                margin-right: -15px;
            }

            .floating-card-one {
                right: -5px;
            }

            .floating-card-two {
                left: -5px;
            }

            .footer-main {
                grid-template-columns: 1fr;
            }

            .footer-about {
                grid-column: auto;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- =====================================
         NAVIGATION
    ====================================== -->

    <header class="skul-navbar">
        <div class="navbar-inner">

            <a href="#home" class="skul-logo">
                <div class="logo-symbol">S</div>

                <div>
                    <div class="logo-name">SKUL</div>
                    <span class="logo-subtitle">SCHOOL MANAGEMENT</span>
                </div>
            </a>

            <button class="menu-toggle"
                    id="menuToggle"
                    aria-label="Toggle navigation"
                    aria-expanded="false">
                ☰
            </button>

            <nav class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#features">Features</a>
                <a href="#benefits">Our Approach</a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-button">
                            Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}">Login</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-button">
                                Get Started →
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>

        </div>
    </header>


    <!-- =====================================
         HERO SECTION
    ====================================== -->

    <section class="hero" id="home">

        <div class="hero-glow hero-glow-one"></div>
        <div class="hero-glow hero-glow-two"></div>
        <div class="hero-glow hero-glow-three"></div>

        <div class="hero-content">

            <div class="hero-text">

                <div class="hero-label">
                    A SMARTER SCHOOL EXPERIENCE
                </div>

                <h1>
                    Great institutions
                    are built on
                    <span>discipline.</span>
                </h1>

                <p class="hero-description">
                    Every presence matters. Every learner counts.
                    Every day is an opportunity to make progress.

                    SKUL brings structure, accountability and clarity
                    to the way schools manage student attendance
                    and institutional records.
                </p>

                <div class="hero-actions">

                    @auth
                        <a href="{{ url('/dashboard') }}" class="primary-button">
                            Go to Dashboard <span>→</span>
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="primary-button">
                                Access Your Account <span>→</span>
                            </a>
                        @endif
                    @endauth

                    <a href="#about" class="secondary-button">
                        Discover SKUL <span>↓</span>
                    </a>

                </div>

                <div class="hero-note">
                    <span>✦</span>
                    STRUCTURE. ACCOUNTABILITY. PROGRESS.
                </div>

            </div>


            <!-- Decorative dashboard preview -->

            <div class="hero-visual">

                <div class="visual-ring"></div>

                <div class="dashboard-preview">

                    <div class="preview-header">
                        <div class="preview-heading">
                            Institutional Overview
                        </div>

                        <div class="preview-tag">
                            SKUL SYSTEM
                        </div>
                    </div>

                    <div class="preview-stats">

                        <div class="preview-stat">
                            <small>Student Records</small>
                            <strong>01</strong>
                        </div>

                        <div class="preview-stat">
                            <small>School Classes</small>
                            <strong class="orange">01</strong>
                        </div>

                        <div class="preview-stat">
                            <small>Attendance</small>
                            <strong>Daily</strong>
                        </div>

                        <div class="preview-stat">
                            <small>Management</small>
                            <strong class="orange">Active</strong>
                        </div>

                    </div>

                    <div class="preview-bottom">
                        <p>ACCOUNTABILITY THROUGH CONSISTENCY</p>

                        <div class="progress-track">
                            <div class="progress-fill"></div>
                        </div>
                    </div>

                </div>

                <div class="floating-card floating-card-one">
                    <small>THE SKUL PRINCIPLE</small>
                    <strong>Every Presence Matters.</strong>
                </div>

                <div class="floating-card floating-card-two">
                    <small>OUR PURPOSE</small>
                    <strong>Progress Through Discipline.</strong>
                </div>

            </div>

        </div>

        <div class="scroll-indicator">
            SCROLL TO EXPLORE
            <div class="scroll-line"></div>
        </div>

    </section>


    <!-- =====================================
         ABOUT / INTRODUCTION
    ====================================== -->

    <section class="section introduction" id="about">

        <div class="section-container intro-grid">

            <div class="intro-content reveal">

                <span class="section-label">
                    ABOUT SKUL
                </span>

                <h2>
                    Bringing order to the business of education.
                </h2>

                <p>
                    A well-managed institution is built upon more
                    than academic instruction. It requires reliable
                    records, responsible administration and a
                    consistent understanding of student participation.
                </p>

                <p>
                    SKUL is a school attendance management system
                    designed to simplify essential administrative
                    processes and support a more organised school
                    environment.
                </p>

                <div class="intro-highlight">
                    "The strength of an institution is reflected
                    in the consistency of its everyday practices."
                </div>

            </div>

            <div class="intro-visual reveal delay-2">

                <div class="intro-emblem">
                    <strong>SKUL</strong>
                    <span>DISCIPLINE & PROGRESS</span>
                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         FEATURES
    ====================================== -->

    <section class="section features" id="features">

        <div class="section-container">

            <div class="section-heading reveal">

                <span class="section-label">
                    THE PLATFORM
                </span>

                <h2>
                    Essential tools for organised institutions.
                </h2>

                <p>
                    A centralised approach to student information,
                    school administration and attendance management.
                </p>

            </div>


            <div class="features-grid">

                <div class="feature-card reveal">

                    <span class="feature-number">01</span>

                    <div class="feature-icon">♙</div>

                    <h3>Student Management</h3>

                    <p>
                        Maintain organised student information
                        and keep essential learner records
                        accessible within one system.
                    </p>

                </div>


                <div class="feature-card reveal delay-1">

                    <span class="feature-number">02</span>

                    <div class="feature-icon">▦</div>

                    <h3>Class Management</h3>

                    <p>
                        Organise school classes, maintain
                        class information and establish
                        a structured learning directory.
                    </p>

                </div>


                <div class="feature-card reveal delay-2">

                    <span class="feature-number">03</span>

                    <div class="feature-icon">✓</div>

                    <h3>Attendance Management</h3>

                    <p>
                        Support consistent attendance recording
                        and make student participation easier
                        to monitor.
                    </p>

                </div>


                <div class="feature-card reveal">

                    <span class="feature-number">04</span>

                    <div class="feature-icon">♙</div>

                    <h3>User Management</h3>

                    <p>
                        Provide organised access for authorised
                        administrators and teachers through
                        role-based accounts.
                    </p>

                </div>


                <div class="feature-card reveal delay-1">

                    <span class="feature-number">05</span>

                    <div class="feature-icon">▤</div>

                    <h3>Records & Organisation</h3>

                    <p>
                        Keep important institutional information
                        structured and easier to manage
                        through a central platform.
                    </p>

                </div>


                <div class="feature-card reveal delay-2">

                    <span class="feature-number">06</span>

                    <div class="feature-icon">◈</div>

                    <h3>Administrative Oversight</h3>

                    <p>
                        Give authorised users a clearer overview
                        of essential school management
                        activities and information.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         PHILOSOPHY
    ====================================== -->

    <section class="section philosophy">

        <div class="section-container">

            <div class="philosophy-content reveal">

                <span class="section-label">
                    THE SKUL PHILOSOPHY
                </span>

                <h2>
                    Discipline is not merely a practice.
                    It is the foundation of
                    <span>lasting progress.</span>
                </h2>

                <p>
                    Meaningful progress begins with consistency.
                    Through organised records, responsible
                    participation and effective administration,
                    institutions can create an environment where
                    every learner has the opportunity to thrive.
                </p>

                <div class="philosophy-line"></div>

            </div>

        </div>

    </section>


    <!-- =====================================
         BENEFITS
    ====================================== -->

    <section class="section benefits" id="benefits">

        <div class="section-container benefit-layout">

            <div class="benefit-intro reveal">

                <span class="section-label">
                    WHY SKUL
                </span>

                <h2>
                    Simplicity in administration. Clarity in records.
                </h2>

                <p>
                    School administration should be organised,
                    accessible and purposeful. SKUL brings
                    essential management activities together
                    in a structured digital environment.
                </p>

            </div>


            <div class="benefit-list">

                <div class="benefit-item reveal">

                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Centralised Information</h3>
                        <p>
                            Keep essential student and school
                            information within one organised platform.
                        </p>
                    </div>

                </div>


                <div class="benefit-item reveal delay-1">

                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Structured Administration</h3>
                        <p>
                            Support organised administrative
                            processes and role-based responsibilities.
                        </p>
                    </div>

                </div>


                <div class="benefit-item reveal delay-2">

                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Improved Record Accessibility</h3>
                        <p>
                            Make essential school information
                            easier for authorised users to access.
                        </p>
                    </div>

                </div>


                <div class="benefit-item reveal delay-3">

                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Consistency & Accountability</h3>
                        <p>
                            Encourage reliable record keeping
                            and responsible institutional practices.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         CALL TO ACTION
    ====================================== -->

    <section class="cta-section">

        <div class="cta-box reveal">

            <h2>
                Every day counts.<br>
                Every presence matters.
            </h2>

            <p>
                Take a more organised approach to school attendance
                and institutional management with SKUL.
            </p>

            @auth

                <a href="{{ url('/dashboard') }}" class="primary-button">
                    Enter Your Dashboard →
                </a>

            @else

                @if (Route::has('login'))

                    <a href="{{ route('login') }}" class="primary-button">
                        Access SKUL →
                    </a>

                @endif

            @endauth

        </div>

    </section>


    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="footer">

        <div class="footer-container">

            <div class="footer-main">

                <div class="footer-about">

                    <a href="#home" class="skul-logo">

                        <div class="logo-symbol">S</div>

                        <div>
                            <div class="logo-name">SKUL</div>
                            <span class="logo-subtitle">
                                SCHOOL MANAGEMENT
                            </span>
                        </div>

                    </a>

                    <p>
                        A structured approach to school attendance,
                        student information and institutional
                        administration. Built around discipline,
                        accountability and progress.
                    </p>

                </div>


                <div class="footer-column">

                    <h3>EXPLORE</h3>

                    <a href="#home">Home</a>
                    <a href="#about">About SKUL</a>
                    <a href="#features">Features</a>
                    <a href="#benefits">Our Approach</a>

                </div>


                <div class="footer-column">

                    <h3>ACCOUNT</h3>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}">
                                Login
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif

                    <a href="#home">Back to top ↑</a>

                </div>

            </div>


            <div class="footer-bottom">

                <p>
                    © {{ date('Y') }} SKUL. All rights reserved.
                </p>

                <p>
                    Built on the principles of
                    <span>Discipline & Progress.</span>
                </p>

            </div>

        </div>

    </footer>


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Mobile navigation
            const menuToggle = document.getElementById('menuToggle');
            const navLinks = document.getElementById('navLinks');

            menuToggle.addEventListener('click', function () {

                const isOpen = navLinks.classList.toggle('show');

                menuToggle.setAttribute('aria-expanded', isOpen);
                menuToggle.textContent = isOpen ? '✕' : '☰';

            });

            // Close navigation after clicking a link
            navLinks.querySelectorAll('a').forEach(function (link) {

                link.addEventListener('click', function () {

                    navLinks.classList.remove('show');

                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.textContent = '☰';

                });

            });


            // Scroll reveal animation
            const revealElements = document.querySelectorAll('.reveal');

            const prefersReducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            if (prefersReducedMotion || !('IntersectionObserver' in window)) {

                revealElements.forEach(function (element) {
                    element.classList.add('active');
                });

            } else {

                const observer = new IntersectionObserver(
                    function (entries, observer) {

                        entries.forEach(function (entry) {

                            if (entry.isIntersecting) {

                                entry.target.classList.add('active');

                                observer.unobserve(entry.target);

                            }

                        });

                    },
                    {
                        threshold: 0.12,
                        rootMargin: '0px 0px -35px 0px'
                    }
                );

                revealElements.forEach(function (element) {
                    observer.observe(element);
                });

            }

        });
    </script>

</body>
</html>
