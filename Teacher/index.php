<?php
session_start();
if (isset($_SESSION['teacher_id']) 
    && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Teacher") {
        include("../DB_connection.php");
        include("data/teacher.php");
        include("data/subject.php");
        include("data/class.php");
        


        $teacher_id = $_SESSION['teacher_id'];
        $teacher = getTeachersById($teacher_id,$conn);
        
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../logo.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php
    include_once("inc/navbar.php");
    if ($teacher != 0) {
    ?>
        <div class="container mt-5">
            <div class="row">  
           <div class="col-md-4">
            <div class="card" style="width: 22rem;">
                <img src="<?php 
                if($teacher['pp'] == null){
                    echo "../img/teacher-".$teacher['gender'].".jpeg";
                }else{
                    echo "../img/".$teacher['pp'];
                } 
                ?>"  
                class="img-fluid rounded-circle" alt="...">
                     <div class="card-body">
                            <h5 class="card-title text-center">@<?= $teacher['username']?></h5>
                    </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">First name: <?= $teacher['fname']?></li>
                    <li class="list-group-item">Last name: <?= $teacher['lname']?></li>
                    <li class="list-group-item">Username: <?= $teacher['username']?></li>
                    <li class="list-group-item">Employee Number: <?= $teacher['employee_number']?></li>
                    <li class="list-group-item">Address: <?= $teacher['address']?></li>
                    <li class="list-group-item">Date of birth: <?= $teacher['date_of_birth']?></li>
                    <li class="list-group-item">Phone number: <?= $teacher['phone_number']?></li>
                    <li class="list-group-item">Qualification: <?= $teacher['qualification']?></li>
                    <li class="list-group-item">Email Address: <?= $teacher['email_address']?></li>
                    <li class="list-group-item">Gender: <?= $teacher['gender']?></li>
                    <li class="list-group-item">Subject:
                                    <?php 
                                    $s = '';
                                    $subjects = str_split(trim($teacher['subjects']));
                                    $size = sizeof($subjects);
                                    $counter = 0; // needed this to skip the last comma in printing
                                    foreach($subjects as $subject){
                                        $counter++;
                                       $s_temp = getSubjectsById($subject,$conn);
                                       if($s_temp != 0) {
                                            $s .= $s_temp['subject_code'];
                                            if($counter == $size) //Skipping last comma
                                            break;
                                            $s .= ', ';
                                       }             
                                    }
                                    echo $s;
                                ?>

                    </li>
                    <li class="list-group-item">Class:
                                    <?php 
                                    $c = '';
                                    $classes = str_split(trim($teacher['class']));
                                    $size = sizeof($classes);
                                    $counter = 0; // needed this to skip the last comma in printing
                                    foreach($classes as $class){
                                        $counter++;
                                       $c_temp = getGradeSectionByClassID($class,$conn);
                                       if($c_temp != 0) {
                                            $c .= $c_temp['grade_code'].'-'.$c_temp['grade'].$c_temp['section'];
                                            if($counter == $size) //Skipping last comma
                                            break;
                                            $c .= ', ';
                                       }             
                                    }
                                    echo $c;
                                ?>

                    </li>
                    <li class="list-group-item">Date joined: <?=$teacher['date_of_joined']?></li>
                </ul>
            </div>
        </div>
        <div class="col-md-6" style="width:300px;">
        <form action="req/profile.php" method="post" class="shadow p-3 mt-5" enctype="multipart/form-data">
                <legend>Change Profile</legend>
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
                    <input type="file" class="form-control"
                    name="pp">
                </div>

                <button class="btn btn-primary">Change</button>
                <a href="req/profile-delete.php" class="btn btn-danger">Remove</a>
                </fieldset>
            </form>
          </div>
        </div>
     </div>
     <?php
        }else{
            header("Location: teacher.php");
            exit;
        }
    ?>



 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                $("#navLinks li:nth-child(1) a").addClass('active');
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