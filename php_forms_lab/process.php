     <!DOCTYPE html>
     <html lang="en">

     <head>
         <meta charset="UTF-8">
         <title>Feedback Summary</title>
         <link rel="stylesheet" href="style.css">
     </head>

     <body>

         <div class="container">

             <h2>Feedback Submitted Successfully!</h2>

             <?php

                if ($_SERVER["REQUEST_METHOD"] == "POST") {

                    $student_id = htmlspecialchars($_POST['student_id']);
                    $eval_date = htmlspecialchars($_POST['eval_date']);
                    $semester = htmlspecialchars($_POST['semester']);
                    $instructor = htmlspecialchars($_POST['instructor']);
                    $satisfaction = htmlspecialchars($_POST['satisfaction']);
                    $comments = htmlspecialchars($_POST['comments']);

                    $modes = isset($_POST['mode']) ? $_POST['mode'] : [];
                    $learning_modes = !empty($modes) ? implode(", ", $modes) : "None selected";

                    echo "<p><strong>Student ID:</strong> $student_id</p>";
                    echo "<p><strong>Date:</strong> $eval_date</p>";
                    echo "<p><strong>Semester:</strong> $semester</p>";
                    echo "<p><strong>Instructor:</strong> $instructor</p>";
                    echo "<p><strong>Satisfaction Level:</strong> $satisfaction / 10</p>";
                    echo "<p><strong>Learning Modes:</strong> $learning_modes</p>";
                    echo "<p><strong>Comments:</strong><br>" . nl2br($comments) . "</p>";
                } else {

                    echo "<p style='color:red;'>Invalid Request Method</p>";
                }

                ?>

             <br>

             <a href="index.php">
                 <button>Go Back to Form</button>
             </a>

             <footer>
                 © 2026 Course Evaluation System | BSIT-1C Group 5
             </footer>

         </div>

     </body>

     </html>