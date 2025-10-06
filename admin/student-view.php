<?php
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Admin") {
        include("../DB_connection.php");
        include("data/student.php");
        include("data/grade.php");
        include("data/section.php");




        if(isset($_GET["student_id"])){
        $student_id = $_GET["student_id"];
        $student = getStudentsById($student_id,$conn);
        
        
        


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../logo.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php
    include_once("inc/navbar.php");
    if ($student != 0) {
    ?>
            <div class="container mt-5">

            <div class="card" style="width: 22rem;">
                <img src="<?php 
                if($student['pp'] == null){
                    echo "../img/student-".$student['gender'].".jpeg";
                }else{
                    echo "../img/".$student['pp'];
                } 
                ?>"  
                class="img-fluid rounded-circle" alt="...">
                     <div class="card-body">
                            <h5 class="card-title text-center">@<?= $student['username']?></h5>
                    </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">First name: <?= $student['fname']?></li>
                    <li class="list-group-item">Last name: <?= $student['lname']?></li>
                    <li class="list-group-item">Username: <?= $student['username']?></li>
                    <li class="list-group-item">Address: <?= $student['address']?></li>
                    <li class="list-group-item">Email Address: <?= $student['email_address']?></li>
                    <li class="list-group-item">Date of birth: <?= $student['date_of_birth']?></li>
                    <li class="list-group-item">Gender: <?= $student['gender']?></li>
                    

                    
                    <li class="list-group-item">Grade:
                                    <?php   $grade = $student['grade'];
                                    $g_temp = getGradeById($grade,$conn);
                                    if($g_temp != 0)  
                                        echo $g_temp['grade_code']. '-'. $g_temp['grade'];    
                                    ?>
                    </li>
                   
                    <li class="list-group-item">Section:
                                    <?php   $section = $student['section'];
                                    $s_temp = getSectionById($section,$conn);
                                    if($s_temp != 0)  
                                        echo $s_temp['section'];    
                                    ?>

                    </li>
                    <li class="list-group-item">Date joined: <?=$student['date_of_joined']?></li>
                    <br><hr>

                    <li class="list-group-item">Parent firstname: <?= $student['parent_fname']?></li>
                    <li class="list-group-item">Parent lastname: <?=$student['parent_lname']?></li>
                    <li class="list-group-item">Parent phone: <?= $student['parent_phone_number']?></li>
                </ul>
                <div class="card-body">
                    <a href="student.php ?>" class="card-link">Go Back</a>
        
                </div>
            </div>
        </div>
        <?php
        }else{
            header("Location: student.php");
            exit;
        }
    ?>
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
        header("Location: student.php");
        exit;
    }
    } else {
        header("Location: ../login.php");
        exit;
    }
} else {
    header("Location: ../login.php");
    exit;
}

?>