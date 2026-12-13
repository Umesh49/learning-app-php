<?php
include "header-section.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

if (isset($_POST["delete"])) {
    $student_id = intval($_POST["user_id"]);
    
    if ($student_id <= 0) {
        header('location:delete-student.php?user_deletion=failed&error=invalid_id');
        exit();
    }
    
    $check_stmt = $conn->prepare("SELECT u.user_id FROM user u INNER JOIN user_role ur ON u.user_role_id = ur.role_id WHERE u.user_id = ? AND ur.role = 'Student'");
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows == 0) {
        header('location:delete-student.php?user_deletion=failed&error=student_not_found');
        exit();
    }

    $conn->begin_transaction();
    
    try {
        $stmt = $conn->prepare("DELETE FROM subject_enrollment WHERE student_id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM user WHERE user_id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $conn->commit();
            header('location:delete-student.php?user_deletion=success');
        } else {
            $conn->rollback();
            header('location:delete-student.php?user_deletion=failed&error=no_deletion');
        }
    } catch (Exception $e) {
        $conn->rollback();
        header('location:delete-student.php?user_deletion=failed&error=database_error');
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
?>

<div class="container">
    <div class="page-heading mt-4">
        <center><h2 class="text-light">Delete Student</h2></center>
    </div>
    <div class="row my-5">
        <div class="col-sm-8 col-md-6 offset-sm-2 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <?php if (isset($_GET["user_deletion"])) {
                        if ($_GET["user_deletion"] == "success") { ?>
                            <div class="alert alert-success">
                                Selected user account and all associated enrollments have been deleted successfully
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php } elseif ($_GET["user_deletion"] == "failed") {
                            $error_msg = "Failed to delete user account.";
                            if(isset($_GET["error"])) {
                                switch($_GET["error"]) {
                                    case "invalid_id":
                                        $error_msg = "Invalid student ID provided.";
                                        break;
                                    case "student_not_found":
                                        $error_msg = "Student not found or user is not a student.";
                                        break;
                                    case "no_deletion":
                                        $error_msg = "No records were deleted.";
                                        break;
                                    case "database_error":
                                        $error_msg = "Database error occurred. Please try again.";
                                        break;
                                }
                            } ?>
                            <div class="alert alert-danger">
                                <?php echo $error_msg; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php }
                    } ?>

                    <?php if ($students->num_rows > 0) { ?>
                        <form action="" method="post" onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                            <div class="form-group">
                                <label>Select Student</label>
                                <select class="form-control" name="user_id" required>
                                    <option value="">-- Select a student --</option>
                                    <?php while ($student = $students->fetch_assoc()) { ?>
                                        <option value="<?php echo $student["user_id"]; ?>">
                                            <?php echo htmlspecialchars($student["name"]) . " (" . htmlspecialchars($student["email"]) . ")"; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <br>
                            <center>
                                <button type="submit" class="btn btn-danger" name="delete"><b>Delete Student</b></button>
                            </center>
                        </form>
                    <?php } else { ?>
                        <div class="alert alert-info">No students found in the system.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "bottom-bar.php"; ?>