<?php include 'navbar.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="form-wrapper">

<form method="POST" action="list_institution.php" class="cbc-form">
<input type="hidden" name="level" value="Primary">
<input type="hidden" name="category" value="Special Needs">

    <h3>Register Primary School (Normal)</h3>

    <!-- ================= SCHOOL INFORMATION ================= -->
    <h4>School Information</h4>

    <div class="form-group">
        <label>School Name</label>
        <input type="text" name="school_name" required>
    </div>

    <div class="form-group">
        <label>Registration Number</label>
        <input type="text" name="registration_number" required>
    </div>

    <div class="form-group">
        <label>County</label>
        <input type="text" name="county">
    </div>

    <div class="form-group">
        <label>Physical Address</label>
        <textarea name="address"></textarea>
    </div>
    <div class="form-group">
        <label>Classrooms </label>
        <textarea name="classroom"></textarea>
    </div>
<div class="form-group">
        <label>Number of Teachers  </label>
        <textarea name="teachers"></textarea>
    </div>



    <!-- ================= SUBJECTS ================= -->
    <h4>Subjects Offered</h4>

    <div class="subject-list compulsory">
        <?php
        $compulsory = [
            'English (Braille / Audio)','Kiswahili (Braille / Audio)','Mathematics (Tactile & assistive methods',
            'Science & Technology','Social Studies',
            'Creative Arts','Religious Education'
        ];

        foreach($compulsory as $s){
            echo "
            <div class='subject-item'>
                <input type='checkbox' checked disabled>
                <span>$s</span>
            </div>";
        }
        ?>
    </div>

    <h4>Functional & Support Areas</h4>

    <div class="subject-list optional">
        <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Foreign Language">
            Orientation and Mobility
        </label>

        <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Indigenous Language">
            Braille Literacy
        </label>
         <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Indigenous Language">
         Assistive Technology (screen readers)
        </label>
         <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Indigenous Language">
        Daily Living Skills
        </label>
    </div>

    <!-- ================= SUBMIT ================= -->
    <button type="submit">Add Institution</button>

</form>

</div>
