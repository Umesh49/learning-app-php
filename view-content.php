<?php
include "header-section.php";

if (!isset($_SESSION['user_id'])) {
    header('location:user-login.php');
    exit();
}

$course_name = isset($_GET['course_name']) ? trim($_GET['course_name']) : '';
$course = null;
$course_details = [];

if ($course_name !== '') {
    $stmt = $conn->prepare("SELECT subject_id as course_id, name, description FROM subject WHERE name = ?");
    $stmt->bind_param("s", $course_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $course = $result->fetch_assoc();
        $course_stmt = $conn->prepare("SELECT cd.* FROM course_details cd 
                                      INNER JOIN courses c ON cd.course_id = c.course_id 
                                      WHERE c.name = ? OR c.name LIKE ?");
        $like_name = '%' . $course_name . '%';
        $course_stmt->bind_param("ss", $course_name, $like_name);
        $course_stmt->execute();
        $details_result = $course_stmt->get_result();
        
        while ($detail = $details_result->fetch_assoc()) {
            $course_details[] = $detail;
        }
    }
}

$is_enrolled = false;
if ($course) {
    $enroll_stmt = $conn->prepare("SELECT 1 FROM subject_enrollment WHERE subject_id = ? AND student_id = ?");
    $enroll_stmt->bind_param("ii", $course['course_id'], $_SESSION['user_id']);
    $enroll_stmt->execute();
    $is_enrolled = $enroll_stmt->get_result()->num_rows > 0;
}
?>

<div style="background: linear-gradient(135deg, rgba(83, 15, 78, 0.1), rgba(0, 0, 0, 0.05)); min-height: 100vh;">
    <div class="container">
        <div class="page-heading mt-4">
            <center><h2 class="text-light">Course Content</h2></center>
        </div>
        
        <div class="row my-5">
            <div class="col-sm-12 col-md-10 offset-md-1">
            <?php if ($course) { ?>
                <div class="card mb-4 shadow-lg">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, rgb(83, 15, 78), rgb(106, 25, 101));">
                        <h3 class="mb-0"><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($course['name']); ?></h3>
                    </div>
                    <div class="card-body bg-white">
                        <div class="alert alert-light border-left-purple">
                            <i class="fa fa-info-circle text-purple"></i>
                            <strong> Course Description:</strong><br>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </div>
                        <?php if ($is_enrolled) { ?>
                            <div class="alert alert-success">
                                <i class="fa fa-check-circle"></i> You are enrolled in this course
                            </div>
                        <?php } else { ?>
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i> Enrollment required to access content
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="card mb-4 shadow-lg">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #28a745, #20c997);">
                        <h5 class="mb-0"><i class="fa fa-list"></i> Course Topics & Content</h5>
                    </div>
                    <div class="card-body bg-white">
                        <?php 
                        $topics_stmt = $conn->prepare("SELECT * FROM topics WHERE subject_id = ? ORDER BY order_number");
                        $topics_stmt->bind_param("i", $course['course_id']);
                        $topics_stmt->execute();
                        $topics_result = $topics_stmt->get_result();
                        
                        if ($topics_result->num_rows > 0) {
                            $count = 1;
                            while ($topic = $topics_result->fetch_assoc()) { ?>
                                <div class="topic-item d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-left: 4px solid #28a745;">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-success mr-3"><?php echo $count; ?></span>
                                        <span class="font-weight-bold"><?php echo htmlspecialchars($topic['name']); ?></span>
                                    </div>
                                    <?php if ($is_enrolled) { ?>
                                        <a href="webpage.php?topic_id=<?php echo $topic['topic_id']; ?>&name=<?php echo urlencode($topic['name']); ?>&subjectname=<?php echo urlencode($course['name']); ?>&subject_id=<?php echo $course['course_id']; ?>&page_number=1" 
                                           class="btn btn-success btn-sm">
                                            <i class="fa fa-play"></i> Start Learning
                                        </a>
                                    <?php } else { ?>
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            <i class="fa fa-lock"></i> Locked
                                        </button>
                                    <?php } ?>
                                </div>
                            <?php $count++; }
                        } else { ?>
                            <div class="text-center py-4">
                                <i class="fa fa-info-circle fa-2x text-muted mb-3"></i>
                                <p class="text-muted">No topics available for this course</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <?php if (!empty($course_details)) { ?>
                    <div class="card shadow-lg">
                        <div class="card-header text-white" style="background: linear-gradient(135deg, #17a2b8, #20c997);">
                            <h5 class="mb-0"><i class="fa fa-external-link"></i> External Learning Resources</h5>
                        </div>
                        <div class="card-body bg-white">
                            <div class="row">
                                <?php foreach ($course_details as $index => $detail) { ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100 shadow-sm" style="border-left: 4px solid #17a2b8;">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center mr-2" style="width: 30px; height: 30px;">
                                                        <small><?php echo $index + 1; ?></small>
                                                    </div>
                                                    <h6 class="text-info mb-0">Resource Link</h6>
                                                </div>
                                                <p class="card-text"><?php echo htmlspecialchars($detail['description']); ?></p>
                                                <a href="<?php echo htmlspecialchars($detail['link']); ?>" 
                                                   target="_blank" class="btn btn-info btn-sm btn-block">
                                                    <i class="fa fa-external-link"></i> Visit Resource
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="card shadow-lg">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0"><i class="fa fa-info-circle"></i> External Resources</h5>
                        </div>
                        <div class="card-body text-center bg-white">
                            <i class="fa fa-search fa-2x text-warning mb-3"></i>
                            <h6 class="text-muted">No external resources available for this course</h6>
                        </div>
                    </div>
                <?php } ?>
                
            <?php } else { ?>
                <div class="card shadow-lg">
                    <div class="card-body text-center bg-white">
                        <div class="error-page py-4">
                            <i class="fa fa-search fa-4x mb-4" style="color: rgb(83, 15, 78);"></i>
                            <h3 style="color: rgb(83, 15, 78);">Course Not Found!</h3>
                            <p class="lead text-muted">The requested course "<?php echo htmlspecialchars($course_name); ?>" does not exist.</p>
                            <div class="mt-4">
                                <a href="subjects.php" class="btn btn-purple">
                                    <i class="fa fa-arrow-left"></i> Back to Subjects
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary ml-2">
                                    <i class="fa fa-home"></i> Go Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "bottom-bar.php"; ?>