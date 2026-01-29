<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Institution – Select Category</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
            margin-top:30px;
        }
        .card{
            background:#fff;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            cursor:pointer;
            transition:transform .2s, box-shadow .2s;
            text-align:center;
        }
        .card:hover{
            transform:translateY(-5px);
            box-shadow:0 6px 18px rgba(0,0,0,0.15);
        }
        .card h3{
            margin-bottom:10px;
            color:#2c3e50;
        }
        .card p{
            font-size:14px;
            color:#555;
        }
        .normal{border-top:5px solid #3498db;}
        .mixed{border-top:5px solid #27ae60;}
        .disabled{border-top:5px solid #e67e22;}
    </style>
</head>
<body>

<?php
session_start();
require '../db.php';

include 'navbar.php';
?>

<div class="main-content">
    <h2>Select Institution Category</h2>
    <p>Please choose the category of the school you want to register.</p>

    <div class="cards">

        <!-- Normal School -->
        <a href="normal_institution.php" style="text-decoration:none;">
            <div class="card normal">
                <h3>Normal School</h3>
                <p>
                    Schools that educate learners without special disabilities
                    and follow the standard national curriculum.
                </p>
            </div>
        </a>

        <!-- Normal / Disabled -->
        <a href="integrated_institution.php?type=mixed" style="text-decoration:none;">
            <div class="card mixed">
                <h3>Integrated / Inclusive Schools</h3>
                <p>
                    Inclusive schools that educate both learners with and
                    without disabilities in a shared environment.
                </p>
            </div>
        </a>

        <!-- Disabled School -->
        <a href="specialneeds.php?type=disabled" style="text-decoration:none;">
            <div class="card disabled">
                <h3>Special Needs Education (SNE) Schools</h3>
                <p>
                    Schools strictly dedicated to learners with disabilities
                    and special educational needs.
                </p>
            </div>
        </a>

    </div>
</div>

</body>
</html>