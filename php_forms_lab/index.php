<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Course Feedback Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Course Feedback Form</h2>
        <p>We value your input to improve our curriculum.</p>
        <hr>

        <form method="POST" action="process.php">

            <label>Student ID:</label>
            <input type="text" name="student_id" placeholder="e.g., 2026-10042" required>

            <label>Evaluation Date:</label>
            <input type="date" name="eval_date" required>

            <label>Semester:</label>
            <div class="radio-group">
                <input type="radio" name="semester" value="1st" checked> 1st Sem
                <input type="radio" name="semester" value="2nd"> 2nd Sem
                <input type="radio" name="semester" value="Summer"> Summer
            </div>

            <label>Instructor Name:</label>
            <select name="instructor" required>
                <option value="">-- Choose Instructor --</option>
                <option value="prof_smith">Prof. Dianne Ocampo</option>
                <option value="prof_doe">Prof.Ronald Acob </option>
                <option value="prof_garcia">Prof. Joane Pearl Carandang</option>
            </select>

            <label>Satisfaction Level (1 to 10):</label>
            <input type="range" name="satisfaction" min="1" max="10" value="5" oninput="this.nextElementSibling.value = this.value">
            <output>5</output>

            <label>Preferred Learning Mode:</label>
            <div class="checkbox-group">
                <input type="checkbox" name="mode[]" value="Face-to-Face"> Face-to-Face
                <input type="checkbox" name="mode[]" value="Online"> Online
                <input type="checkbox" name="mode[]" value="Hybrid"> Hybrid
            </div>

            <label>Additional Comments:</label>
            <textarea name="comments" rows="4" placeholder="What can we do better?"></textarea>

            <div class="button-container">
                <input type="submit" value="Submit Feedback">
                <input type="reset" value="Clear Form" class="reset-btn">
            </div>
        </form>

        <footer>
            © 2026 Course Evaluation System | BSIT-1C Group 5
        </footer>
    </div>
</body>

</html>