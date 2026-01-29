<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">
<!DOCTYPE html>
<html>
<head>
    <title>Special Needs Education (SNE) Schools</title>
    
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
    <h2>Special Needs Education (SNE) Schools</h2>
    <p>Please select what is offered by the school.</p>

    <div class="cards-container">

        <!-- Primary School -->
        <a href="specialneeds_visually.php">
            <div class="school-card primary">
                <h3>Visually Impaired</h3>
                <p>Learners with partial or total vision loss
                 <br>Use Braille, large print, assistive technology</p>
            </div>
        </a>

        <!-- Junior Secondary -->
        <a href="specialneeds_hearing.php">
            <div class="school-card junior">
                <h3>Hearing Impaired</h3>
                <p>Learners with hearing loss<br>Use Kenyan Sign Language (KSL)</p>
            </div>
        </a>

        <!-- Senior Secondary -->
        <a href="specialneed_physical.php">
            <div class="school-card senior">
                <h3>Physical Disabilities</h3>
                <p>Learners with mobility challenges<br>Emphasis on accessibility and assistive devices</p>
            </div>
        </a>
         <a href="specialneeds_intellectual.php">
            <div class="school-card primary">
                <h3>Intellectual Disabilities</h3>
                <p>Learners with cognitive or developmental delays
                 <br>Follow functional and life-skills-based CBC pathways</p>
            </div>
        </a>
        <a href="specialneeds_autism.php">
            <div class="school-card junior">
                <h3>Autism Spectrum Disorder (ASD)</h3>
                <p>Learners with autism
                 <br>Structured learning environments and individualized programs</p>
            </div>
        </a>
        <a href="specialneeds_multiple.php">
            <div class="school-card senior">
                <h3>Multiple Disabilities</h3>
                <p>Learners with more than one disability
                 <br>Highly individualized education programs (IEPs)</p>
            </div>
        </a>


    </div>
</div>

</body>
</html>

