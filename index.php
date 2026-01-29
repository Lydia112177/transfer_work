<!DOCTYPE html>
<html>
<head>
    <title>Transfer Management System</title>
    <style>
        /* Reset & body */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        /* Topbar */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #2ecc71; /* green */
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .topbar .left {
            font-size: 20px;
            font-weight: bold;
        }

        .topbar .right {
            display: flex;
            gap: 15px;
        }

        .topbar .right a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .topbar .right a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* Slideshow wrapper */
        .slideshow-wrapper {
            position: absolute;
            top: 60px; /* below topbar */
            left: 0;
            width: 100%;
            height: calc(100vh - 60px);
            overflow: hidden;
            z-index: 0;
        }

        .slideshow {
            display: flex;
            width: 500%; /* 5 slides */
            height: 100%;
            animation: slide 25s infinite;
        }

        .slide {
            width: 20%;
            height: 100%;
            flex-shrink: 0;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: brightness(0.85); /* subtle darken for text readability */
        }

        /* Slide animation */
        @keyframes slide {
            0% { transform: translateX(0); }
            20% { transform: translateX(0); }
            25% { transform: translateX(-20%); }
            45% { transform: translateX(-20%); }
            50% { transform: translateX(-40%); }
            70% { transform: translateX(-40%); }
            75% { transform: translateX(-60%); }
            95% { transform: translateX(-60%); }
            100% { transform: translateX(-80%); }
        }

        /* Centered welcome text (optional) */
        .welcome-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 42px;
            font-weight: bold;
            text-align: center;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            z-index: 1;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="left">Transfer Management System</div>
        <div class="right">
            <a href="ministry/ministry_login.php">Ministry</a>
            <a href="../school/login_school.php?role=school">School</a>
             <a href="../Parent/parent_login.php?role=parent">Parent/Guardian</a>
        </div>
    </div>

    <div class="slideshow-wrapper">
        <div class="slideshow">
            <div class="slide"><img src="images/ministry1.jpeg" alt="Slide 1"></div>
            
            <div class="slide"><img src="images/ministry3.jpg" alt="Slide 3"></div>
            <div class="slide"><img src="images/ministry4.jpg" alt="Slide 4"></div>
            <div class="slide"><img src="images/ministry5.jpg" alt="Slide 5"></div>
        </div>
    </div>

    <!-- Optional centered welcome text -->
    <div class="welcome-text">Welcome to the Transfer Management System</div>

</body>
</html>
