<?php
session_start();
if (isset($_SESSION['teacher_id']) 
    && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Teacher") {
        include("../DB_connection.php");
        include("data/student.php");
        include("data/grade.php");
        include("data/class.php");


        $class_id = $_GET['class_id'];
        $class = getClassById($class_id, $con);
        $students = getStudentByGradeSectionID($grade_id, $section_id, $con);
        $students = getAllStudents($conn);
       
        
        


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../logo.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php
    include_once("inc/navbar.php");
    if ($students != 0) {
    ?>
    <div class="container mt-5">

            <?php if(isset($_GET['success'])){ ?>
            <div class="alert alert-info mt-3 n-table" role="alert">
            <?= $_GET['success'] ?>
            </div>
            <?php   } ?>


            <?php if(isset($_GET['error'])){ ?>
               <div class="alert alert-danger mt-3 n-table" role="alert">
               <?= $_GET['error'] ?>
               </div>
            <?php   } ?>

            <div class="table-responsive">
                <table class="table table-bordered mt-3 n-table" style="max-width: 800px;">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">ID</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Username</th>
                            <th scope="col">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; foreach ($students as $student) { 
                            $i++ ?>
                                
                        <tr>
                            <th scope="row"><?= $i ?></th>
                            <td><?= $student['student_id'] ?></td>
                            <td><?= $student['fname'] ?></td>
                            <td><?= $student['lname'] ?></td>
                            <td><?= $student['username'] ?></td>
                            <td>
                            <?php   $grade = $student['grade'];
                                    $g_temp = getGradeById($grade,$conn);
                                    if($g_temp != 0)  
                                        echo $g_temp['grade_code']. '-'. $g_temp['grade'];    
                            ?>
                            </td>
                        </tr>
                      <?php }?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="container m-5">
                <div class="alert alert-info mt-3" role="alert">
                Empty!
                </div> 
            </div>
        <?php        } ?>
        </div>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                $("#navLinks li:nth-child(3) a").addClass('active');
            });
        </script>
</body>

</html>
<?php
    } else {
        header("Location: ../login.php");
        exit;
    }
} else {
    header("Location: ../login.php");
    exit;
}

?>