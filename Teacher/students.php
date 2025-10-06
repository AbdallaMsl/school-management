<?php
session_start();
if (isset($_SESSION['teacher_id']) 
    && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Teacher") {
        include("../DB_connection.php");
        include("data/teacher.php");
        include("data/class.php");

        $teacher_id = $_SESSION['teacher_id'];
        $teacher = getTeachersById($teacher_id, $conn);
        $class_ids = str_split(trim($teacher['class']));
        

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - Class</title>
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
        
            <?php if(isset($_GET['success'])){ ?>
            <div class="alert alert-info mt-3" role="alert">
            <?= $_GET['success']?>
            </div>
            <?php   } ?>


            <?php if(isset($_GET['error'])){ ?>
               <div class="alert alert-danger mt-3" role="alert">
               <?= $_GET['error'] ?>
               </div>
            <?php   } ?>

            <div class="table-responsive">
                <table class="table table-bordered mt-3 n-table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Class</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php  
                            $i = 0;
                            foreach ($class_ids as $class_id) {
                            $i++; 
                        ?>      
                        <tr>
                            <th scope="row"><?= $i ?></th>
                            <td>
                            <?php 
                                $class = getGradeSectionByClassID($class_id,$conn);
                                $c = $class['grade_code']."-".$class['grade'].$class['section'];
                                echo "<a href='student_of_class.php?class_id=$class_id'>$c</a>";
                                ?>
                            </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                </table>
            </div>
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