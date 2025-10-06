<?php
session_start();
if (isset($_SESSION['student_id']) 
    && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Student") {
        include("../DB_connection.php");
        include("data/student.php");
        include("data/grade.php");
        include("data/section.php");


        $student_id = $_SESSION["student_id"];
        $student = getStudentsById($student_id,$conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student - Grade Summary</title>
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
            <div class="d-flex justify-content-center align-items-center flex-column pt-5">
                <h6>Year <?= date('Y')?> - Semester I </h6>
                <div class="table-responsive">
                <table class="table table-bordered mt-1 mb-4 n-table" style="max-width: 800px;">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Course Code</th>
                            <th scope="col">Course Title</th>
                            <th scope="col">Grade</th>
                            <th scope="col">Result</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>MAT343</td>
                            <td>Numerical Analysis</td>
                            <td>A+</td>
                            <td><small class="border p-1">29/30</small>&nbsp;
                                <small class="border p-1">19/20</small>&nbsp;
                                <small class="border p-1">50/50</small>  </td>
                            <td>98</td>
                        <tr> 
                           
                           
                    </tbody>
                </table>
            </div><br>

            <h6>Year <?= date('Y')?> - Semester I </h6>
                <div class="table-responsive">
                <table class="table table-bordered mt-1 mb-5 n-table" style="max-width: 800px;">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Course Code</th>
                            <th scope="col">Course Title</th>
                            <th scope="col">Grade</th>
                            <th scope="col">Result</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>MAT343</td>
                            <td>Numerical Analysis</td>
                            <td>A+</td>
                            <td><small class="border p-1">29/30</small>&nbsp;
                                <small class="border p-1">19/20</small>&nbsp;
                                <small class="border p-1">50/50</small>  </td>
                            <td>98</td>
                        <tr> 
                           
                           
                    </tbody>
                </table>
            </div>
            </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                $("#navLinks li:nth-child(2) a").addClass('active');
            });

            // random button

                function makePass(length) {
                    let result = '';
                    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                    const charactersLength = characters.length;
                    let counter = 0;
                    while (counter < length) {
                        result += characters.charAt(Math.floor(Math.random() * charactersLength));
                        counter += 1;

                    }
                    var passInput = document.getElementById('passInput');
                    var passInput2 = document.getElementById('passInput2');
                    passInput.value = result;
                    passInput2.value = result;
                }

                var gBtn = document.getElementById('gBtn');
                gBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    makePass(4);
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