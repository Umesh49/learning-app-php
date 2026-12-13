<?php 
include "header-section.php";

if (!isset($_SESSION['user_id'])) {
    header('location:user-login.php');
    exit();
}

if (isset($_SESSION['role']) && ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Librarian')) {
    $stmt = $conn->prepare("SELECT * FROM subject ORDER BY name");
    $stmt->execute();
    $enrolled_subjects = $stmt->get_result();
    $is_admin = true;
} else {
    $stmt = $conn->prepare("
        SELECT s.* 
        FROM subject s 
        INNER JOIN subject_enrollment se ON s.subject_id = se.subject_id 
        WHERE se.student_id = ?
        ORDER BY s.name
    ");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $enrolled_subjects = $stmt->get_result();
    $is_admin = false;
}
?>

<div class="container">
    <div class="page-heading mt-4">
        <center>
            <h2 class="text-light">
                <?php echo $is_admin ? 'All Subjects' : 'Enrolled Subjects'; ?>
            </h2>
        </center>
    </div>
    
    <div class="row my-5">
        <?php if (mysqli_num_rows($enrolled_subjects) > 0) {
            while ($subject = mysqli_fetch_assoc($enrolled_subjects)) { ?>
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card text-dark shadow-lg bg-white rounded h-100">
                        <div class="card-body d-flex flex-column">
                            <h4 class="text-dark mb-3">
                                <?php echo htmlspecialchars($subject["name"]) ?>
                            </h4>
                            <h6 class="text-muted mb-3">
                                <?php echo htmlspecialchars($subject["description"]) ?>
                            </h6>
                            <div class="mt-auto">
                                <a href="view-content.php?course_name=<?php echo urlencode($subject["name"]); ?>"
                                   class="btn btn-purple">View Resources</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
        } else { ?>
            <div class="col-12">
                <div class="card text-dark shadow-lg p-3 mb-5 bg-white rounded">
                    <div class="card-body text-center">
                        <?php if ($is_admin) { ?>
                            <h4 class="text-info">No subjects found</h4>
                        <?php } else { ?>
                            <h4 class="text-danger">No Subjects Enrolled</h4>
                            <p>Contact an administrator to enroll.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "bottom-bar.php"; ?>