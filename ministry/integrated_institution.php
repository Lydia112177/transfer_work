<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">
<!DOCTYPE html>
<html>
<head>
    <title>Normal School – Select Level</title>
    
    <style>
        .cards-container{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
            gap:25px;
            margin-top:30px;
        }

        .school-card{
            background:#ffffff;
            padding:30px 20px;
            border-radius:14px;
            box-shadow:0 6px 15px rgba(0,0,0,0.1);
            text-align:center;
            transition:all 0.3s ease;
            cursor:pointer;
        }

        .school-card:hover{
            transform:translateY(-8px);
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .school-card h3{
            margin-bottom:10px;
            color:#2c3e50;
        }

        .school-card p{
            font-size:14px;
            color:#555;
        }

        .primary{ border-top:6px solid #3498db; }
        .junior{ border-top:6px solid #27ae60; }
        .senior{ border-top:6px solid #e67e22; }

        a{
            text-decoration:none;
        }
    </style>
    

</head>


<body>

<div class="main-content">
    <h2>Integrated – Select Level</h2>
    <p>Please select the level offered by the school.</p>

    <div class="cards-container">

        <!-- Primary School -->
        <a href="integrated_primary.php">
            <div class="school-card primary">
                <h3>Primary School</h3>
                <p>Grade 1 – Grade 6<br>Compulsory CBC subjects with optional choices</p>
            </div>
        </a>

        <!-- Junior Secondary -->
        <a href="integrated_junior.php">
            <div class="school-card junior">
                <h3>Junior Secondary</h3>
                <p>Grade 7 – Grade 9<br>Exploratory and pre-career subjects</p>
            </div>
        </a>

        <!-- Senior Secondary -->
        <a href="integrated_senior.php">
            <div class="school-card senior">
                <h3>Senior Secondary</h3>
                <p>Grade 10 – Grade 12<br>STEM, Social Sciences or Creative Arts</p>
            </div>
        </a>

    </div>
</div>

</body>
</html>

