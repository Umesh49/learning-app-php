<?php
include "header-section.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

if (isset($_POST["unenroll"])) {
    $student_id = intval($_POST["user_id"]);
    $subject_id = intval($_POST["subject_id"]);
    
    if ($student_id <= 0 || $subject_id <= 0) {
        header('location:unenroll-student.php?unenrollment=failed&error=invalid_data');
        exit();
    }
    
    $check_stmt = $conn->prepare("SELECT enrollment_id FROM subject_enrollment WHERE student_id = ? AND subject_id = ?");
    $check_stmt->bind_param("ii", $student_id, $subject_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows == 0) {
        header('location:unenroll-student.php?unenrollment=not_enrolled');
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM subject_enrollment WHERE student_id = ? AND subject_id = ?");
    $stmt->bind_param("ii", $student_id, $subject_id);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        header('location:unenroll-student.php?unenrollment=success');
    } else {
        header('location:unenroll-student.php?unenrollment=failed&error=database_error');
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
        <center>
            <h2 class="text-light">Un-Enroll Student</h2>
        </center>
    </div>
    <div class="row my-5">
        <div class="col-sm-8 col-md-6 offset-sm-2 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <?php if (isset($_GET["unenrollment"])) {
                        if ($_GET["unenrollment"] == "success") { ?>
                            <div class="alert alert-success" role="alert">
                                Student un-enrolled from subject successfully
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php } elseif ($_GET["unenrollment"] == "not_enrolled") { ?>
                            <div class="alert alert-warning" role="alert">
                                Student is not enrolled in this subject
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php } elseif ($_GET["unenrollment"] == "failed") {
                            $error_msg = "Failed to un-enroll student.";
                            if(isset($_GET["error"])) {
                                switch($_GET["error"]) {
                                    case "invalid_data":
                                        $error_msg = "Invalid student or subject data.";
                                        break;
                                    case "database_error":
                                        $error_msg = "Database error occurred. Please try again.";
                                        break;
                                }
                            } ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_msg; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php }
                    } ?>

                    <form action="#" method="post">
                        <div class="form-group">
                            <label for="studentSelect">Select Student</label>
                            <select class="form-control" id="studentSelect" name="user_id" required>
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
                            <label for="subjectSelect">Select Subject</label>
                            <select class="form-control" id="subjectSelect" name="subject_id" required>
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
                            <button type="submit" class="btn btn-purple" name="unenroll"><b>Un-enroll Student</b></button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "bottom-bar.php"; ?>