<?php
include 'navbar.php';
$pathway = $_GET['pathway'] ?? '';
?>

<link rel="stylesheet" href="style.css">


<div class="main-content">

<?php if(!$pathway): ?>

    <!-- ================= PATHWAY CARDS ================= -->
    <h2>Senior Secondary School(Integrated/Inclusive) – Select Pathway</h2>

    <div class="dashboard-cards">

        <a href="?pathway=STEM" class="dashboard-card primary">
            <h3>STEM</h3>
            <p>Science, Technology, Engineering & Mathematics</p>
        </a>

        <a href="?pathway=Social Sciences" class="dashboard-card junior">
            <h3>Social Sciences</h3>
            <p>Humanities & Social Studies</p>
        </a>

        <a href="?pathway=Creative Arts" class="dashboard-card senior">
            <h3>Creative Arts</h3>
            <p>Arts, Music, Theatre & Sports</p>
        </a>

    </div>

<?php else: ?>

    <!-- ================= FORM AFTER CARD CLICK ================= -->
    <div class="form-wrapper">

    <form method="POST" action="list_institution.php" class="cbc-form">
<input type="hidden" name="level" value="Senior">
<input type="hidden" name="category" value="Integrated">

        <h3>Register Senior Secondary School (<?= htmlspecialchars($pathway) ?>)</h3>

        <!-- ===== BACK BUTTON ===== -->
        <a href="normal_senior.php" style="display:inline-block;margin-bottom:15px;">
            ← Back to Pathways
        </a>

        <!-- ===== SCHOOL INFO ===== -->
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
        <label>Supports Learners With:</label>

        <label><input type="checkbox" name="support[]" value="Visual"> Visual Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Hearing"> Hearing Impairment</label><br>
        <label><input type="checkbox" name="support[]" value="Physical"> Physical Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Intellectual"> Intellectual Disability</label><br>
        <label><input type="checkbox" name="support[]" value="Autism"> Autism</label>
    </div>

        <input type="hidden" name="pathway" value="<?= htmlspecialchars($pathway) ?>">

        <!-- ===== SUBJECTS BY PATHWAY ===== -->

        <?php if($pathway === 'STEM'): ?>
            <h4>STEM Subjects</h4>
            <div class="subject-list optional">
                <?php
                $subjects = ['Mathematics','Physics','Chemistry','Biology','Computer Science'];
                foreach($subjects as $s){
                    echo "<label class='subject-item'>
                            <input type='checkbox' name='subjects[]' value='$s'> $s
                          </label>";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if($pathway === 'Social Sciences'): ?>
            <h4>Social Sciences Subjects</h4>
            <div class="subject-list optional">
                <?php
                $subjects = ['History','Geography','Business Studies','Religious Education'];
                foreach($subjects as $s){
                    echo "<label class='subject-item'>
                            <input type='checkbox' name='subjects[]' value='$s'> $s
                          </label>";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if($pathway === 'Creative Arts'): ?>
            <h4>Creative Arts Subjects</h4>
            <div class="subject-list optional">
                <?php
                $subjects = ['Visual Arts','Music','Theatre Arts','Sports Science'];
                foreach($subjects as $s){
                    echo "<label class='subject-item'>
                            <input type='checkbox' name='subjects[]' value='$s'> $s
                          </label>";
                }
                ?>
            </div>
        <?php endif; ?>

        <button type="submit">Add Institution</button>

    </form>
    </div>

<?php endif; ?>

</div>
