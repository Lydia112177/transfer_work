<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-wrapper">

    <form method="POST" action="list_institution.php" class="cbc-form">
        <!-- Hidden field for school level -->
        <input type="hidden" name="level" value="Junior">
        <input type="hidden" name="category" value="Integrated">

        <h3>Register Junior Secondary School (Integrated/Inclusive)</h3>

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
            <label>Classrooms</label>
            <textarea name="classroom"></textarea>
        </div>

        <div class="form-group">
            <label>Number of Teachers</label>
            <textarea name="teachers"></textarea>
        </div>

        <!-- ================= SUBJECTS ================= -->
        <h4>Compulsory Subjects</h4>
        <div class="subject-list compulsory">
            <?php
            $compulsory = [
                'English', 'Kiswahili', 'Mathematics',
                'Integrated Science', 'Social Studies',
                'Pre-Technical Studies'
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

        <h4>Optional Subjects</h4>
        <div class="subject-list optional">
            <label class="subject-item">
                <input type="checkbox" name="optional[]" value="Computer Science">
                Computer Science
            </label>

            <label class="subject-item">
                <input type="checkbox" name="optional[]" value="Agriculture">
                Agriculture
            </label>
        </div>
        <div class="form-group">
        <label>Supports Learners With:</label>

        <label><input type="checkbox" name="support[]" value="Visual"> Visual Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Hearing"> Hearing Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Physical"> Physical Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Intellectual"> Intellectual Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Autism"> Autism</label>
    </div>


        <!-- ================= SUBMIT ================= -->
        <button type="submit">Add Institution</button>

    </form>
</div>
