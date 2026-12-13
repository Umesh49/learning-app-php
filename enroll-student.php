<?php
include "header-section.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

if (isset($_POST["enroll"])) {
    $student_id = intval($_POST["user_id"]);
    $subject_id = intval($_POST["subject_id"]);

    if ($student_id <= 0 || $subject_id <= 0) {
        header('location:enroll-student.php?enrollment=failed&error=invalid_data');
        exit();
    }

    $student_check = $conn->prepare("SELECT u.user_id FROM user u INNER JOIN user_role ur ON u.user_role_id = ur.role_id WHERE u.user_id = ? AND ur.role = 'Student'");
    $student_check->bind_param("i", $student_id);
    $student_check->execute();
    if ($student_check->get_result()->num_rows == 0) {
        header('location:enroll-student.php?enrollment=failed&error=student_not_found');
        exit();
    }

    $subject_check = $conn->prepare("SELECT subject_id FROM subject WHERE subject_id = ?");
    $subject_check->bind_param("i", $subject_id);
    $subject_check->execute();
    if ($subject_check->get_result()->num_rows == 0) {
        header('location:enroll-student.php?enrollment=failed&error=subject_not_found');
        exit();
    }

    $check = $conn->prepare("SELECT enrollment_id FROM subject_enrollment WHERE student_id = ? AND subject_id = ?");
    $check->bind_param("ii", $student_id, $subject_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        header('location:enroll-student.php?enrollment=exists');
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO subject_enrollment (student_id, subject_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $student_id, $subject_id);
    
    if ($stmt->execute()) {
        header('location:enroll-student.php?enrollment=success');
    } else {
        header('location:enroll-student.php?enrollment=failed&error=database_error');
    }
    exit();
}

$stmt = $conn->prepare("
    SELECT u.user_id, u.name, u.email 
    FROM user u 
    INNER JOIN user_role ur ON u.user_role_id = ur.role_id 
    WHERE ur.role = 'Student'
    ORDER BY u.name
");
$stmt->execute();
$students = $stmt->get_result();

$stmt = $conn->prepare("SELECT subject_id, name FROM subject ORDER BY name");
$stmt->execute();
$subjects = $stmt->get_result();
?>

<div class="container">
    <div class="page-heading mt-4">
        <center><h2 class="text-light">Enroll Student</h2></center>
    </div>
    <div class="row my-5">
        <div class="col-sm-8 col-md-6 offset-sm-2 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <?php if (isset($_GET["enrollment"])) {
                        if ($_GET["enrollment"] == "success") { ?>
                            <div class="alert alert-success">Student enrolled successfully</div>
                        <?php } elseif ($_GET["enrollment"] == "exists") { ?>
                            <div class="alert alert-warning">Student is already enrolled in this subject</div>
                        <?php } elseif ($_GET["enrollment"] == "failed") {
                            $error_msg = "Failed to enroll student.";
                            if(isset($_GET["error"])) {
                                switch($_GET["error"]) {
                                    case "invalid_data":
                                        $error_msg = "Invalid student or subject data.";
                                        break;
                                    case "student_not_found":
                                        $error_msg = "Student not found.";
                                        break;
                                    case "subject_not_found":
                                        $error_msg = "Subject not found.";
                                        break;
                                    case "database_error":
                                        $error_msg = "Database error occurred.";
                                        break;
                                }
                            } ?>
                            <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                        <?php }
                    } ?>

                    <form action="" method="post">
                        <div class="form-group">
                            <label>Select Student</label>
                            <select class="form-control" name="user_id" required>
                                <option value="">-- Select a student --</option>
                                <?php if ($students->num_rows > 0) {
                                    while ($student = $students->fetch_assoc()) { ?>
                                        <option value="<?php echo $student["user_id"]; ?>">
                                            <?php echo htmlspecialchars($student["name"]) . " (" . htmlspecialchars($student["email"]) . ")"; ?>
                                        </option>
                                <?php }
                                } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Select Subject</label>
                            <select class="form-control" name="subject_id" required>
                                <option value="">-- Select a subject --</option>
                                <?php if ($subjects->num_rows > 0) {
                                    while ($subject = $subjects->fetch_assoc()) { ?>
                                        <option value="<?php echo $subject["subject_id"]; ?>">
                                            <?php echo htmlspecialchars($subject["name"]); ?>
                                        </option>
                                <?php }
                                } ?>
                            </select>
                        </div>

                        <br>
                        <center>
                            <button type="submit" class="btn btn-purple" name="enroll"><b>Enroll Student</b></button>
                        </center>
                    </form>

                    <br><hr>
                    <p>Student account does not exist? 
                        <a href="add-student.php" style="color:blue;">Create New Account</a>
                    </p>
                    <p>Want to revoke subject access? 
                        <a href="unenroll-student.php" style="color:blue;">Unenroll Student</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "bottom-bar.php"; ?>