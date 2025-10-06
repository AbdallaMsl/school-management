<?php
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Admin") {
        include("../DB_connection.php");
        include("data/grade.php");
        include("data/section.php");
        include("data/class.php");

        $class = getClassById($_GET['class_id'], $conn);
        if($class == 0){
            header("Location: class.php");
            exit;
        }


        $grades = getAllGrades($conn);
        $sections = getAllSections($conn);
    
        

?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin - Add Class</title>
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
                <a href="class.php" class="btn btn-success">Go Back</a>

                <form class="shadow p-3 mt-5 form-w" method="post" action="req/class-edit.php">
                    <h3>Edit Class</h3><hr>
                    <?php if(isset($_GET['error'])){ ?>
                        <div class="alert alert-danger" role="alert">
                        <?= $_GET['error'] ?>
                        </div>
                    <?php   } ?>
                    <?php if(isset($_GET['success'])){ ?>
                        <div class="alert alert-success" role="alert">
                        <?= $_GET['success'] ?>
                        </div>
                    <?php   } ?>
                    
                    
                        
                    <div class="mb-3">
                            <label class="form-label">Grade</label>
                            <select class="form-control"
                                name="grade" >
                              <?php foreach($grades as $grade){ 
                                    $selected = 0;
                                    if($grade['grade_id'] == $class['grade']){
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
                    <div class="mb-3">
                            <label class="form-label">Section</label>
                            <select class="form-control"
                                name="section" >
                                <?php foreach($sections as $section){ 
                                    $selected = 0;
                                    if($section['section_id'] == $class['section']){
                                        $selected = 1;
                                    }
                                ?>
                                    <option value="<?=$section['section_id']?>"
                                        <?php if($selected) echo "selected" ?>>
                                    <?=$section['section']?>
                                    </option>
                                <?php } ?>

                             </select>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" 
                         value="<?=$class['class_id']?>" 
                         name="class_id" hidden>
                    </div>        
                    
                <button type="submit" class="btn btn-primary" name="submit">Update</button>
                </form>
            </div>



            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                $(document).ready(function() {
                    $("#navLinks li:nth-child(6) a").addClass('active');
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