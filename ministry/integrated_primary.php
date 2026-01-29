<?php include 'navbar.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="form-wrapper">

<form method="POST" action="list_institution.php" class="cbc-form">

    <!-- Fixed values -->
    <input type="hidden" name="level" value="Primary">
    <input type="hidden" name="curriculum" value="CBC">
    <input type="hidden" name="category" value="Integrated">
    <h3>Register Primary School (Integrated/Inclusive)</h3>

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
        <label>Number of Classrooms</label>
        <input type="number" name="classrooms" min="1">
    </div>

    <div class="form-group">
        <label>Number of Teachers</label>
        <input type="number" name="teachers" min="1">
    </div>

    <!-- ================= PRIMARY CBC SUBJECTS ================= -->
    <h4>Compulsory Subjects (Primary CBC)</h4>

    <div class="subject-list compulsory">
        <?php
        $compulsory = [
            'English',
            'Kiswahili',
            'Mathematics',
            'Science & Technology',
            'Social Studies',
            'Creative Arts',
            'Religious Education'
        ];

        foreach ($compulsory as $subject) {
            echo "
            <div class='subject-item'>
                <input type='checkbox' checked disabled>
                <span>$subject</span>
            </div>";
        }
        ?>
    </div>

    <!-- ================= OPTIONAL SUBJECTS ================= -->
    <h4>Optional Subjects</h4>

    <div class="subject-list optional">
        <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Foreign Language">
            Foreign Language
        </label>

        <label class="subject-item">
            <input type="checkbox" name="optional[]" value="Indigenous Language">
            Indigenous Language
        </label>
    </div>
    <h4>Inclusive Education Support</h4>

    <div class="form-group">
        <label>Supports Learners With:</label>

        <label><input type="checkbox" name="support[]" value="Visual"> Visual Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Hearing"> Hearing Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Physical"> Physical Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Intellectual"> Intellectual Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Autism"> Autism</label>
    </div>

    <!-- ================= SUBMIT ================= -->
    <button type="submit">Add Primary School</button>

</form>

</div>
