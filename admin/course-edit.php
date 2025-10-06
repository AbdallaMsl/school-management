<?php
session_start();
if (
    isset($_SESSION['admin_id'])
    && isset($_SESSION['role'])
    && isset($_GET['subject_id'])
) {

    if ($_SESSION['role'] == "Admin") {
        include("../DB_connection.php");
        include("data/grade.php");
        include("data/subject.php");


        $grades = getAllGrades($conn);

        $course_id = $_GET['subject_id'];
        $course = getSubjectsById($course_id,$conn);
        
        if($course == 0){
            header("Location: student.php");
            exit;
        }

?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin - Edit Course</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
            <link rel="stylesheet" href="../css/style.css">
            <link rel="icon" href="../logo.png">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        </head>

        <body>
            <?php
            include_once("inc/navbar.php");
            ?>
            <div class="container mt-5">
                <a href="course.php" class="btn btn-success">Go Back</a>

                <form class="shadow p-3 mt-5 form-w" method="post" 
                    action="req/course-edit.php">
                    <h3>Edit Course</h3>
                    <hr>
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $_GET['error'] ?>
                        </div>
                    <?php   } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success" role="alert">
                            <?= $_GET['success'] ?>
                        </div>
                    <?php   } ?>
                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <input type="text" class="form-control" 
                         value="<?= $course['subject'] ?>"
                         name="course">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Course Code</label>
                        <input type="text" class="form-control" 
                         value="<?= $course['subject_code'] ?>" 
                         name="course_code">
                    </div>
                    <input type="text" 
                            value="<?= $course['subject_id'] ?>"
                            name="subject_id" hidden> 

                    <div class="mb-3">
                            <label class="form-label">Grade</label>
                            <select class="form-control"
                                name="grade" >
                              <?php foreach($grades as $grade){ 
                                    $selected = 0;
                                    if($grade['grade_id'] == $course['grade']){
                                        $selected = 1;
                                    }
                                ?>

                                <option value="<?=$grade['grade_id']?>"
                                    <?php if($selected) echo "selected" ?>>
                                <?=$grade['grade_code']?>-<?=$grade['grade']?>      
                                </option>
                                <?php } ?> 
                             </select>
                        </div>

                    

                    <button type="submit" class="btn btn-primary" name="submit">Update</button>
                </form>
            </div>



            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                $(document).ready(function() {
                    $("#navLinks li:nth-child(8) a").addClass('active');
                });
            </script>
        </body>

        </html>
<?php
    } else {
        header("Location: course.php");
        exit;
    }
} else {
    header("Location: course.php");
    exit;
}

?>