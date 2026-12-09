
@extends('layouts.app')

@section('title', 'خانه | آکادمی آنلاین درنیکا')

@section('content')

    <style>
        /* =========================
           General
        ========================= */

        .home-section {
            padding-top: 65px;
            padding-bottom: 65px;
        }

        .section-heading {
            font-size: 27px;
            font-weight: 900;
            color: #172554;
        }

        .section-description {
            color: #64748b;
            font-size: 14px;
            line-height: 2;
            margin-top: 10px;
        }

        .section-title-line {
            width: 65px;
            height: 4px;
            border-radius: 20px;
            background: linear-gradient(90deg, #6366f1, #06b6d4);
            margin-top: 15px;
        }

        /* =========================
           Hero Slider
        ========================= */

        .hero-slider {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            background: #0f172a;
            box-shadow: 0 25px 60px rgba(30, 41, 59, .2);
            isolation: isolate;
        }

        .hero-slider .swiper-slide {
            min-height: 440px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 55px 65px;
        }

        .hero-slide-one {
            background: linear-gradient(120deg, #172554, #4338ca, #6366f1);
        }

        .hero-slide-two {
            background: linear-gradient(120deg, #083344, #0e7490, #0891b2);
        }

        .hero-slide-three {
            background: linear-gradient(120deg, #312e81, #6d28d9, #9333ea);
        }

        .hero-slide-content {
            position: relative;
            z-index: 3;
            max-width: 650px;
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 30px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(10px);
            font-size: 12px;
            margin-bottom: 22px;
        }

        .hero-title {
            font-size: clamp(27px, 4vw, 43px);
            line-height: 1.8;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .hero-description {
            color: rgba(255,255,255,.88);
            font-size: 15px;
            line-height: 2.2;
            margin-bottom: 30px;
            max-width: 560px;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #4338ca;
            padding: 14px 25px;
            border-radius: 13px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            transition: .3s;
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }

        .hero-button:hover {
            color: #4f46e5;
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0,0,0,.2);
        }

        .hero-decoration {
            position: absolute;
            left: 8%;
            top: 50%;
            transform: translateY(-50%);
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.18);
            display: flex;
            justify-content: center;
            align-items: center;
            animation: heroFloat 5s ease-in-out infinite;
        }

        .hero-decoration::before,
        .hero-decoration::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 50%;
        }

        .hero-decoration::before {
            inset: 20px;
        }

        .hero-decoration::after {
            inset: 45px;
        }

        .hero-decoration i {
            font-size: 100px;
            color: rgba(255,255,255,.9);
            filter: drop-shadow(0 10px 20px rgba(0,0,0,.2));
        }

        @keyframes heroFloat {
            0%, 100% {
                transform: translateY(-50%) rotate(-5deg);
            }
            50% {
                transform: translateY(calc(-50% - 18px)) rotate(5deg);
            }
        }

        .hero-slider .swiper-pagination {
            bottom: 25px !important;
            text-align: right;
            padding-right: 65px;
        }

        .hero-slider .swiper-pagination-bullet {
            width: 9px;
            height: 9px;
            background: white;
            opacity: .5;
            transition: .3s;
        }

        .hero-slider .swiper-pagination-bullet-active {
            width: 27px;
            border-radius: 10px;
            opacity: 1;
        }

        .hero-slider .swiper-button-next,
        .hero-slider .swiper-button-prev {
            top: auto;
            bottom: 16px;
            width: 38px !important;
            height: 38px !important;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
        }

        .hero-slider .swiper-button-next {
            left: 20px;
            right: auto;
        }

        .hero-slider .swiper-button-prev {
            left: 68px;
            right: auto;
        }

        .hero-slider .swiper-button-next::after,
        .hero-slider .swiper-button-prev::after {
            font-size: 14px !important;
        }

        /* =========================
           Categories
        ========================= */

        .category-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 23px;
            border-radius: 18px;
            background: white;
            border: 1px solid #eef2ff;
            text-decoration: none;
            transition: .35s ease;
            overflow: hidden;
        }

        .category-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(99,102,241,.07);
            left: -40px;
            bottom: -50px;
            transition: .4s;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 35px rgba(79,70,229,.12);
            border-color: #c7d2fe;
        }

        .category-card:hover::after {
            transform: scale(2);
        }

        .category-icon {
            flex-shrink: 0;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            color: white;
            font-size: 23px;
            transition: .35s;
        }

        .category-card:hover .category-icon {
            transform: rotate(-8deg) scale(1.12);
        }

        .category-card h3 {
            color: #1e293b;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .category-card p {
            color: #94a3b8;
            font-size: 12px;
        }

        /* =========================
           Course Sections
        ========================= */

        .courses-section {
            background: rgba(255,255,255,.6);
            border-radius: 25px;
            padding: 35px;
            border: 1px solid rgba(226,232,240,.8);
        }

        .section-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6366f1;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            transition: .3s;
        }

        .section-more:hover {
            gap: 14px;
            color: #4338ca;
        }

        /* =========================
           Why Dornica
        ========================= */

        .why-card {
            background: white;
            border: 1px solid #eef2ff;
            border-radius: 20px;
            padding: 30px 25px;
            transition: .35s;
        }

        .why-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 20px 35px rgba(99,102,241,.12);
        }

        .why-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .why-card h3 {
            font-weight: 900;
            font-size: 16px;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .why-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 2.2;
        }

        /* =========================
           Learning Path
        ========================= */

        .learning-path {
            background: linear-gradient(135deg, #172554, #4338ca, #6d28d9);
            border-radius: 25px;
            padding: 45px 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .path-item {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .path-number {
            width: 65px;
            height: 65px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.25);
            font-size: 23px;
            font-weight: 900;
            transition: .3s;
        }

        .path-item:hover .path-number {
            background: white;
            color: #4f46e5;
            transform: translateY(-8px) rotate(5deg);
        }

        .path-item h3 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .path-item p {
            color: #ddd6fe;
            font-size: 12px;
            line-height: 2;
        }

        /* =========================
           Call To Action
        ========================= */

        .home-cta {
            position: relative;
            overflow: hidden;
            border-radius: 25px;
            padding: 55px 30px;
            text-align: center;
            background: linear-gradient(120deg, #0891b2, #4f46e5, #7c3aed);
            color: white;
            box-shadow: 0 20px 45px rgba(79,70,229,.2);
        }

        .home-cta::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,.1);
            border-radius: 50%;
            top: -150px;
            right: -60px;
        }

        .home-cta h2 {
            font-size: 27px;
            font-weight: 900;
            margin-bottom: 15px;
            position: relative;
        }

        .home-cta p {
            color: rgba(255,255,255,.85);
            font-size: 14px;
            line-height: 2;
            margin-bottom: 25px;
            position: relative;
        }

        /* =========================
           Reveal Animation
        ========================= */

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .hero-slider .swiper-slide {
                min-height: 440px;
                padding: 35px 25px 75px;
            }

            .hero-decoration {
                width: 130px;
                height: 130px;
                left: -30px;
                top: 75%;
                opacity: .45;
            }

            .hero-decoration i {
                font-size: 50px;
            }

            .hero-slider .swiper-pagination {
                padding-right: 25px;
            }

            .hero-slider .swiper-button-next {
                left: 15px;
            }

            .hero-slider .swiper-button-prev {
                left: 60px;
            }

            .home-section {
                padding-top: 45px;
                padding-bottom: 45px;
            }

            .section-heading {
                font-size: 22px;
            }

            .courses-section {
                padding: 20px 15px;
            }

            .learning-path {
                padding: 35px 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-decoration {
                animation: none;
            }

            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }


        /* =========================
           ANIMATED TIMELINE
        ========================= */

        .learning-timeline {
            position: relative;
            padding: 45px 10px 25px;
            direction: rtl;
        }

        .timeline-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .timeline-step {
            flex: 1;
            text-align: center;
            display: flex;
            align-items: center;
            flex-direction: column;
        }

        /* Dashed line */

        .timeline-track {
            position: absolute;
            top: 79px;
            right: 12.5%;
            width: 75%;
            height: 4px;
            border-radius: 20px;

            background: repeating-linear-gradient(
                to left,
                #818cf8 0px,
                #818cf8 9px,
                transparent 9px,
                transparent 18px
            );

            background-size: 36px 4px;
            background-repeat: repeat-x;
            z-index: 1;
        }

        .learning-timeline.is-visible .timeline-track {
            animation: timelineDash 1s linear infinite;
        }

        @keyframes timelineDash {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 36px 0;
            }
        }

        /* Timeline Node */

        .timeline-node {
            width: 72px;
            height: 72px;
            border-radius: 23px;

            display: flex;
            align-items: center;
            justify-content: center;

            position: relative;

            color: white;
            font-size: 23px;

            background: linear-gradient(
                145deg,
                #818cf8,
                #4f46e5,
                #312e81
            );

            border: 4px solid white;

            box-shadow:
                0 8px 15px rgba(79,70,229,.25),
                inset 0 2px 5px rgba(255,255,255,.4);

            transform: translateY(15px) scale(.8);
            opacity: .4;

            transition: .5s ease;
        }

        /* Number badge */

        .node-number {
            position: absolute;
            top: -13px;
            right: -12px;

            width: 25px;
            height: 25px;

            display: flex;
            justify-content: center;
            align-items: center;

            border-radius: 50%;

            background: #06b6d4;
            color: white;

            font-size: 10px;
            font-weight: 900;

            border: 2px solid white;
        }

        /* Active Node */

        .learning-timeline.is-visible .timeline-step .timeline-node {
            animation: nodeActivate .7s ease forwards;
            animation-delay: calc(var(--step-index) * .75s);
        }

        @keyframes nodeActivate {
            0% {
                opacity: .4;
                transform: translateY(15px) scale(.8);
            }

            60% {
                transform: translateY(-7px) scale(1.12);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Node Glow */

        .learning-timeline.is-visible .timeline-step .timeline-node {
            animation:
                nodeActivate .7s ease forwards,
                nodeGlow 2s ease-in-out infinite;
            animation-delay:
                calc(var(--step-index) * .75s),
                calc(var(--step-index) * .75s + .7s);
        }

        @keyframes nodeGlow {
            0%, 100% {
                box-shadow:
                    0 8px 15px rgba(79,70,229,.25),
                    0 0 0 rgba(99,102,241,0);
            }

            50% {
                box-shadow:
                    0 10px 25px rgba(79,70,229,.35),
                    0 0 22px rgba(99,102,241,.4);
            }
        }

        /* Timeline Text */

        .timeline-info {
            margin-top: 30px;
            padding: 15px 12px;
            max-width: 230px;

            opacity: 0;
            transform: translateY(20px);
        }

        .learning-timeline.is-visible .timeline-info {
            animation: infoEntrance .7s ease forwards;
            animation-delay: calc(var(--step-index) * .75s + .3s);
        }

        @keyframes infoEntrance {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .timeline-label {
            color: #6366f1;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .timeline-info h3 {
            color: #1e293b;
            font-size: 15px;
            font-weight: 900;
            margin: 10px 0;
        }

        .timeline-info p {
            color: #64748b;
            font-size: 12px;
            line-height: 2.1;
        }

        /* Hover */

        .timeline-step:hover .timeline-node {
            transform: translateY(-8px) scale(1.1);
            background: linear-gradient(145deg, #06b6d4, #6366f1);
            box-shadow: 0 15px 30px rgba(99,102,241,.4);
        }

        .timeline-step:hover .timeline-info h3 {
            color: #6366f1;
            transition: .3s;
        }

        /* Mobile Vertical Timeline */

        @media (max-width: 768px) {

            .learning-timeline {
                padding: 25px 0;
            }

            .timeline-steps {
                flex-direction: column;
                gap: 35px;
            }

            .timeline-step {
                flex-direction: row;
                text-align: right;
                gap: 20px;
                min-height: 95px;
                align-items: flex-start;
            }

            .timeline-node {
                flex-shrink: 0;
                width: 62px;
                height: 62px;
                border-radius: 19px;
                font-size: 20px;
            }

            .timeline-info {
                margin-top: 0;
                max-width: none;
                padding: 5px 0;
            }

            .timeline-track {
                top: 45px;
                right: 29px;
                width: 4px;
                height: calc(100% - 90px);

                background: repeating-linear-gradient(
                    to bottom,
                    #818cf8 0px,
                    #818cf8 9px,
                    transparent 9px,
                    transparent 18px
                );

                background-size: 4px 36px;
                background-repeat: repeat-y;
            }

            .learning-timeline.is-visible .timeline-track {
                animation: timelineDashVertical 1s linear infinite;
            }

            @keyframes timelineDashVertical {
                from {
                    background-position: 0 0;
                }

                to {
                    background-position: 0 36px;
                }
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .learning-timeline .timeline-track,
            .learning-timeline .timeline-node,
            .learning-timeline .timeline-info {
                animation: none !important;
            }

            .timeline-node,
            .timeline-info {
                opacity: 1;
                transform: none;
            }
        }

        /* Modern Academy Statistics */

        .academy-stats-section {
            padding: 75px 0;
            background: linear-gradient(135deg, #f8faff, #eef4ff);
            overflow: hidden;
        }

        .academy-stats-header {
            margin-bottom: 45px;
        }

        .academy-stats-header span {
            display: inline-block;
            color: #2563eb;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .academy-stats-header h2 {
            color: #172554;
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .academy-stats-header p {
            color: #64748b;
            font-size: 14px;
        }

        .academy-stats-track {
            display: flex;
            align-items: center;
            justify-content: space-around;
            gap: 25px;
            direction: rtl;
            animation: statsMovement 7s ease-in-out infinite;
        }

        .academy-stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 175px;
            padding: 15px 10px;
            transition: transform 0.3s ease;
        }

        .academy-stat-item:hover {
            transform: translateY(-5px);
        }

        .academy-stat-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            font-size: 21px;
        }

        .academy-stat-item h3 {
            color: #172554;
            font-size: 27px;
            font-weight: 900;
            margin: 0 0 5px;
        }

        .academy-stat-item p {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            white-space: nowrap;
        }

        .academy-stat-divider {
            width: 1px;
            height: 45px;
            background: #cbd5e1;
            flex-shrink: 0;
        }

        /* حرکت آرام، مکث و تکرار */
        @keyframes statsMovement {
            0%, 15% {
                transform: translateX(0);
            }

            35% {
                transform: translateX(-12px);
            }

            55% {
                transform: translateX(-12px);
            }

            75% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(0);
            }
        }

        @media (max-width: 768px) {
            .academy-stats-track {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                animation: none;
            }

            .academy-stat-divider {
                display: none;
            }

            .academy-stat-item {
                min-width: 0;
                gap: 10px;
            }

            .academy-stat-icon {
                width: 43px;
                height: 43px;
                font-size: 18px;
            }

            .academy-stat-item h3 {
                font-size: 23px;
            }

            .academy-stats-header h2 {
                font-size: 23px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .academy-stats-track {
                animation: none;
            }
        }

        .academy-stats-section {
            padding: 75px 0;
            background: linear-gradient(120deg, #f8fbff, #edf4ff, #f8faff);
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        /* لایه‌های موج پس‌زمینه */
        .academy-stats-section::before,
        .academy-stats-section::after {
            content: "";
            position: absolute;
            width: 150%;
            height: 280px;
            left: -25%;
            border-radius: 45%;
            pointer-events: none;
            z-index: -1;
        }

        .academy-stats-section::before {
            top: -155px;
            background: rgba(96, 165, 250, 0.10);
            transform: rotate(-5deg);
            animation: academyWaveOne 12s ease-in-out infinite alternate;
        }

        .academy-stats-section::after {
            bottom: -190px;
            background: rgba(147, 197, 253, 0.13);
            transform: rotate(5deg);
            animation: academyWaveTwo 15s ease-in-out infinite alternate;
        }

        /* موج‌های نرم و کم‌رنگ */
        @keyframes academyWaveOne {
            0% {
                transform: translateX(-35px) rotate(-5deg);
            }
            100% {
                transform: translateX(35px) rotate(3deg);
            }
        }

        @keyframes academyWaveTwo {
            0% {
                transform: translateX(30px) rotate(5deg);
            }
            100% {
                transform: translateX(-30px) rotate(-4deg);
            }
        }

        /* محتوای اصلی بالای موج‌ها */
        .academy-stats-section .container {
            position: relative;
            z-index: 1;
        }

        @media (prefers-reduced-motion: reduce) {
            .academy-stats-section::before,
            .academy-stats-section::after {
                animation: none;
            }
        }



    </style>


    <div class="container mx-auto px-4 py-8">

        {{-- =========================
             HERO SLIDER
        ========================= --}}

        <section class="hero-slider mb-8">

            <div class="swiper homeHeroSwiper" dir="rtl">

                <div class="swiper-wrapper">

                    {{-- Slide 1 --}}
                    <div class="swiper-slide hero-slide-one">

                        <div class="hero-slide-content">

                        <span class="hero-badge">
                            <i class="fas fa-star text-yellow-300"></i>
                            به آکادمی آنلاین درنیکا خوش آمدید
                        </span>

                            <h1 class="hero-title">
                                آینده خودت را با
                                <br>
                                یادگیری بساز!
                            </h1>

                            <p class="hero-description">
                                در درنیکا مهارت‌های جدید یاد بگیر،
                                دانش خودت را توسعه بده و برای آینده حرفه‌ای
                                آماده شو.
                            </p>

                            <a href="{{ route('courses.index') }}" class="hero-button">
                                مشاهده دوره‌های آموزشی
                                <i class="fas fa-arrow-left"></i>
                            </a>

                        </div>

                        <div class="hero-decoration">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                    </div>


                    {{-- Slide 2 --}}
                    <div class="swiper-slide hero-slide-two">

                        <div class="hero-slide-content">

                        <span class="hero-badge">
                            <i class="fas fa-code"></i>
                            مهارت‌آموزی در دنیای فناوری
                        </span>

                            <h2 class="hero-title">
                                مهارت‌های دیجیتال
                                <br>
                                را حرفه‌ای یاد بگیر
                            </h2>

                            <p class="hero-description">
                                از برنامه‌نویسی و طراحی وب تا پایگاه داده،
                                مسیر یادگیری خودت را در درنیکا شروع کن.
                            </p>

                            <a href="{{ route('courses.index') }}" class="hero-button">
                                شروع یادگیری
                                <i class="fas fa-arrow-left"></i>
                            </a>

                        </div>

                        <div class="hero-decoration">
                            <i class="fas fa-laptop-code"></i>
                        </div>

                    </div>


                    {{-- Slide 3 --}}
                    <div class="swiper-slide hero-slide-three">

                        <div class="hero-slide-content">

                        <span class="hero-badge">
                            <i class="fas fa-rocket"></i>
                            قدم اول برای پیشرفت
                        </span>

                            <h2 class="hero-title">
                                یادگیری را به
                                <br>
                                عادت همیشگی تبدیل کن
                            </h2>

                            <p class="hero-description">
                                دوره مورد علاقه خودت را پیدا کن،
                                آموزش ببین و قدم به قدم دانش خودت را ارتقا بده.
                            </p>

                            <a href="{{ route('courses.index') }}" class="hero-button">
                                کشف دوره‌ها
                                <i class="fas fa-arrow-left"></i>
                            </a>

                        </div>

                        <div class="hero-decoration">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                    </div>

                </div>

                {{-- Pagination --}}
                <div class="swiper-pagination"></div>

                {{-- Navigation --}}
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

            </div>

        </section>


        {{-- =========================
             CATEGORIES
        ========================= --}}

        <section class="home-section reveal">

            <div class="mb-8">

                <h2 class="section-heading">
                    دسته‌بندی آموزش‌ها
                </h2>

                <p class="section-description">
                    حوزه مورد علاقه خودت را انتخاب کن و یادگیری را شروع کن.
                </p>

                <div class="section-title-line"></div>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <a href="{{ route('courses.index') }}" class="category-card">

                    <div class="category-icon bg-indigo-600">
                        <i class="fas fa-code"></i>
                    </div>

                    <div>
                        <h3>برنامه‌نویسی</h3>
                        <p>یادگیری کدنویسی و توسعه نرم‌افزار</p>
                    </div>

                </a>


                <a href="{{ route('courses.index') }}" class="category-card">

                    <div class="category-icon bg-cyan-600">
                        <i class="fas fa-globe"></i>
                    </div>

                    <div>
                        <h3>طراحی وب</h3>
                        <p>طراحی و توسعه وب‌سایت</p>
                    </div>

                </a>


                <a href="{{ route('courses.index') }}" class="category-card">

                    <div class="category-icon bg-purple-600">
                        <i class="fas fa-database"></i>
                    </div>

                    <div>
                        <h3>پایگاه داده</h3>
                        <p>مدیریت و کار با داده‌ها</p>
                    </div>

                </a>


                <a href="{{ route('courses.index') }}" class="category-card">

                    <div class="category-icon bg-emerald-600">
                        <i class="fas fa-laptop"></i>
                    </div>

                    <div>
                        <h3>مهارت‌های دیجیتال</h3>
                        <p>توسعه مهارت‌های کاربردی</p>
                    </div>

                </a>

            </div>

        </section>


        {{-- =========================
             LATEST COURSES
        ========================= --}}

        <section class="home-section courses-section mb-10 reveal">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

                <div>
                    <h2 class="section-heading">
                        <i class="fas fa-clock text-indigo-500 ml-2"></i>
                        آخرین دوره‌ها
                    </h2>

                    <p class="section-description">
                        جدیدترین آموزش‌های منتشر شده در درنیکا
                    </p>
                </div>

                <a href="{{ route('courses.index') }}" class="section-more">
                    مشاهده همه دوره‌ها
                    <i class="fas fa-arrow-left"></i>
                </a>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($latestCourses as $course)

                    @include('partials.course-card', [
                        'course' => $course
                    ])

                @empty

                    <div class="col-span-full text-center py-12">

                        <i class="fas fa-book-open text-4xl text-gray-300 mb-4"></i>

                        <p class="text-gray-500">
                            هنوز دوره‌ای منتشر نشده است.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>


        {{-- =========================
             WHY DORNICA
        ========================= --}}

        <section class="home-section reveal">

            <div class="text-center mb-10">

                <h2 class="section-heading">
                    چرا آکادمی درنیکا؟
                </h2>

                <p class="section-description">
                    امکاناتی برای تجربه بهتر یادگیری آنلاین
                </p>

                <div class="section-title-line mx-auto"></div>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="why-card">

                    <div class="why-icon bg-indigo-100 text-indigo-600">
                        <i class="fas fa-book-open"></i>
                    </div>

                    <h3>دسترسی به آموزش‌ها</h3>

                    <p>
                        دوره‌های آموزشی را مشاهده کن و محتوای مورد علاقه خودت را انتخاب کن.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon bg-cyan-100 text-cyan-600">
                        <i class="fas fa-play-circle"></i>
                    </div>

                    <h3>یادگیری آنلاین</h3>

                    <p>
                        در هر زمان و مکانی که امکان دسترسی داری، یادگیری را ادامه بده.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon bg-purple-100 text-purple-600">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <h3>پنل کاربری</h3>

                    <p>
                        دوره‌ها و سفارش‌های خودت را در پنل کاربری مدیریت کن.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon bg-emerald-100 text-emerald-600">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <h3>مسیر پیشرفت</h3>

                    <p>
                        با دنبال کردن آموزش‌ها، دانش و مهارت‌های خودت را توسعه بده.
                    </p>

                </div>

            </div>

        </section>


        {{-- =========================
             POPULAR COURSES
        ========================= --}}

        <section class="home-section courses-section mb-10 reveal">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

                <div>

                    <h2 class="section-heading">
                        <i class="fas fa-fire text-orange-500 ml-2"></i>
                        محبوب‌ترین دوره‌ها
                    </h2>

                    <p class="section-description">
                        دوره‌هایی که در میان کاربران محبوبیت بیشتری دارند.
                    </p>

                </div>

                <a href="{{ route('courses.index') }}" class="section-more">
                    مشاهده همه دوره‌ها
                    <i class="fas fa-arrow-left"></i>
                </a>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($popularCourses as $course)

                    @include('partials.course-card', [
                        'course' => $course
                    ])

                @empty

                    <div class="col-span-full text-center py-12">

                        <i class="fas fa-heart text-4xl text-gray-300 mb-4"></i>

                        <p class="text-gray-500">
                            هنوز دوره محبوبی وجود ندارد.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>


        {{-- =========================
             LEARNING PATH
        ========================= --}}


        {{-- =========================
             ANIMATED LEARNING TIMELINE
        ========================= --}}

        <section class="home-section reveal">

            <div class="text-center mb-12">

        <span class="text-indigo-600 text-sm font-bold">
            YOUR LEARNING JOURNEY
        </span>

                <h2 class="section-heading mt-3">
                    مسیر پیشرفت شما در درنیکا
                </h2>

                <p class="section-description">
                    از اولین قدم تا تبدیل شدن به یک متخصص، همراه شما هستیم.
                </p>

                <div class="section-title-line mx-auto"></div>

            </div>

            <div class="learning-timeline" id="learningTimeline">

                {{-- Animated dashed line --}}
                <div class="timeline-track"></div>

                <div class="timeline-steps">

                    {{-- Step 1 --}}
                    <div class="timeline-step" style="--step-index: 0">

                        <div class="timeline-node">
                            <i class="fas fa-user-plus"></i>
                            <span class="node-number">01</span>
                        </div>

                        <div class="timeline-info">

                            <span class="timeline-label">STEP 01</span>

                            <h3>ثبت‌نام در درنیکا</h3>

                            <p>
                                حساب کاربری خودت را ایجاد کن و وارد آکادمی شو.
                            </p>

                        </div>

                    </div>


                    {{-- Step 2 --}}
                    <div class="timeline-step" style="--step-index: 1">

                        <div class="timeline-node">
                            <i class="fas fa-search"></i>
                            <span class="node-number">02</span>
                        </div>

                        <div class="timeline-info">

                            <span class="timeline-label">STEP 02</span>

                            <h3>انتخاب دوره آموزشی</h3>

                            <p>
                                دوره مورد علاقه خودت را از میان آموزش‌ها انتخاب کن.
                            </p>

                        </div>

                    </div>


                    {{-- Step 3 --}}
                    <div class="timeline-step" style="--step-index: 2">

                        <div class="timeline-node">
                            <i class="fas fa-play"></i>
                            <span class="node-number">03</span>
                        </div>

                        <div class="timeline-info">

                            <span class="timeline-label">STEP 03</span>

                            <h3>شروع یادگیری</h3>

                            <p>
                                جلسات آموزشی را دنبال کن و دانش خودت را افزایش بده.
                            </p>

                        </div>

                    </div>


                    {{-- Step 4 --}}
                    <div class="timeline-step" style="--step-index: 3">

                        <div class="timeline-node">
                            <i class="fas fa-trophy"></i>
                            <span class="node-number">04</span>
                        </div>

                        <div class="timeline-info">

                            <span class="timeline-label">STEP 04</span>

                            <h3>رسیدن به موفقیت</h3>

                            <p>
                                آموخته‌هایت را به مهارت واقعی تبدیل کن.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>




        <section class="home-section reveal">

            <div class="home-cta">

                <h2>
                    آماده‌ای یادگیری را شروع کنی؟
                </h2>

                <p>
                    همین حالا وارد دنیای آموزش آنلاین شو
                    و مسیر پیشرفت خودت را آغاز کن.
                </p>

                @guest

                    <a href="{{ route('register') }}" class="hero-button">
                        ایجاد حساب کاربری
                        <i class="fas fa-user-plus"></i>
                    </a>

                @else

                    <a href="{{ route('courses.index') }}" class="hero-button">
                        مشاهده دوره‌ها
                        <i class="fas fa-arrow-left"></i>
                    </a>

                @endguest

            </div>

        </section>

        {{-- آمار آکادمی درنیکا --}}
        <section class="academy-stats-section">
            <div class="container">

                <div class="academy-stats-header text-center">
                    <span>آکادمی درنیکا در یک نگاه</span>
                    <h2>یادگیری، رشد و پیشرفت</h2>
                    <p>مسیر موفقیت با یادگیری آغاز می‌شود.</p>
                </div>

                <div class="academy-stats-track">

                    <div class="academy-stat-item">
                        <div class="academy-stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <h3>{{ number_format($academyStats['courses']) }}+</h3>
                            <p>دوره آموزشی</p>
                        </div>
                    </div>

                    <div class="academy-stat-divider"></div>

                    <div class="academy-stat-item">
                        <div class="academy-stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h3>{{ number_format($academyStats['students']) }}+</h3>
                            <p>دانشجوی فعال</p>
                        </div>
                    </div>

                    <div class="academy-stat-divider"></div>

                    <div class="academy-stat-item">
                        <div class="academy-stat-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <div>
                            <h3>{{ number_format($academyStats['sessions']) }}+</h3>
                            <p>جلسه آموزشی</p>
                        </div>
                    </div>

                    <div class="academy-stat-divider"></div>

                    <div class="academy-stat-item">
                        <div class="academy-stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <h3>{{ number_format($academyStats['categories']) }}+</h3>
                            <p>دسته‌بندی آموزشی</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>

@endsection


{{-- =========================
     JavaScript & jQuery
========================= --}}

@push('scripts')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>

        $(document).ready(function () {

            // Hero Slider
            const heroSlider = new Swiper('.homeHeroSwiper', {

                direction: 'horizontal',

                loop: true,

                speed: 1000,

                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },

                effect: 'slide',

                grabCursor: true,

                pagination: {
                    el: '.hero-slider .swiper-pagination',
                    clickable: true
                },

                navigation: {
                    nextEl: '.hero-slider .swiper-button-next',
                    prevEl: '.hero-slider .swiper-button-prev'
                },

                keyboard: {
                    enabled: true
                },

                a11y: {
                    enabled: true
                }

            });


            // Reveal Animation on Scroll
            function revealSections() {

                $('.reveal').each(function () {

                    const elementTop = $(this).offset().top;

                    const windowBottom = $(window).scrollTop() + $(window).height();

                    if (windowBottom > elementTop + 60) {

                        $(this).addClass('show');

                    }

                });

            }

            $(window).on('scroll', revealSections);

            revealSections();


            // Course Card Hover
            $('.course-card').hover(

                function () {
                    $(this).css('transform', 'translateY(-8px)');
                },

                function () {
                    $(this).css('transform', 'translateY(0)');
                }

            );

        });

        /* =========================
           DORNICA LEARNING TIMELINE
        ========================= */

        document.addEventListener('DOMContentLoaded', () => {

            const timeline = document.querySelector('#learningTimeline');

            if (!timeline) return;

            const observer = new IntersectionObserver((entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        timeline.classList.add('is-visible');

                        // Animation only once
                        observer.unobserve(timeline);

                    }

                });

            }, {
                threshold: 0.25
            });

            observer.observe(timeline);

        });

    </script>

@endpush
