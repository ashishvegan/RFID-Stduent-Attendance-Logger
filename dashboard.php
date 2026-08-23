<?php
session_start();
if(!isset($_SESSION['admin_name'])){
    header("Location: index.php");
    exit();
}
include 'title.php';
include 'db.php';

// Handle student registration
$alert = '';
if(isset($_POST['add_student'])){
    $name = $_POST['student_name'];
    $roll = $_POST['roll_no'];
    $rfid = $_POST['rfid_tag'];
    $hashid = md5(uniqid());

    // check duplicates
    $check = mysqli_query($conn, "SELECT * FROM students WHERE roll_no='$roll' OR rfid_tag='$rfid'");
    if(mysqli_num_rows($check) > 0){
        $alert = '<span class="red-text">Student Roll or RFID already exists!</span>';
    }else{
        mysqli_query($conn, "INSERT INTO students (hashid, student_name, roll_no, rfid_tag) VALUES ('$hashid','$name','$roll','$rfid')");
        $alert = '<span class="green-text">Student Registered Successfully!</span>';
    }
}

// Fetch students
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id ASC");
$student_count = mysqli_num_rows($students);

// Fetch attendance
$attendance = mysqli_query($conn, "SELECT * FROM attendance ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?> - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: #e3f2fd; }
        .card { box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .card .card-content table { font-size: 0.9rem; }
        .card .card-content h3 { font-size: 3rem; margin: 10px 0; }
        .modal { max-height: 90%; }
        .container { margin-bottom: 50px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="teal">
    <div class="nav-wrapper">
        <a href="#" class="brand-logo" style="padding-left:10px;font-size:22px;"><?php echo $title; ?></a>
        <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li>Welcome, <?php echo $_SESSION['admin_name']; ?></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        
    </div>
</nav>

<div class="container" style="margin-top:20px;">
    <?php if($alert != ''): ?>
        <div class="card-panel lighten-4 green-text"><?php echo $alert; ?></div>
    <?php endif; ?>
<a class="waves-effect waves-light btn modal-trigger teal" href="#addStudentModal" style="margin-bottom: 20px;">
    Add Student
</a>

    <!-- First Row: Students Table + Count -->
    <div class="row">
        <!-- Registered Students Table -->
        <div class="col s12 m8">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Registered Students</span>
                    <table class="striped responsive-table">
                        <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Name</th>
                            <th>RFID</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $i=1; while($row=mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row['student_name']; ?></td>
                            <td><?php echo $row['rfid_tag']; ?></td>
                            <td>
                                <a href="delete_student.php?hashid=<?php echo $row['hashid']; ?>" class="btn red small">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Student Count Card -->
        <div class="col s12 m4">
            <div class="card teal white-text center-align">
                <div class="card-content">
                    <span class="card-title">Total Students</span>
                    <h3><?php echo $student_count; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row: Attendance Table -->
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Attendance Records</span>
                    <table class="striped responsive-table">
                        <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Name</th>
                            <th>IN</th>
                            <th>OUT</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $j=1; while($att=mysqli_fetch_assoc($attendance)): ?>
                        <tr>
                            <td><?php echo $j++; ?></td>
                            <td><?php echo $att['student_name']; ?></td>
                            <td><?php echo $att['in_time']; ?></td>
                            <td><?php echo $att['out_time']; ?></td>
                            <td><?php echo $att['date']; ?></td>
                            <td>
                                <a href="delete_attendance.php?hashid=<?php echo $att['hashid']; ?>" class="btn red small">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Add Student Modal -->
<div id="addStudentModal" class="modal">
    <div class="modal-content">
        <h4>Add Student</h4>
        <form method="POST">
            <div class="input-field">
                <input type="text" name="student_name" required>
                <label>Student Name</label>
            </div>
            <div class="input-field">
                <input type="text" name="roll_no" required>
                <label>Roll No</label>
            </div>
            <div class="input-field">
                <input type="text" name="rfid_tag" required>
                <label>RFID Tag ID</label>
            </div>
            <button type="submit" name="add_student" class="btn teal">Register</button>
        </form>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn-flat">Close</a>
    </div>
</div>
<br><br><br><br><br>
<?php include 'footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.modal');
    M.Modal.init(elems);
});
</script>
</body>
</html>
