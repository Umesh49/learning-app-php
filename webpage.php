<?php
include "header-section.php";

if (!isset($_SESSION['user_id'])) {
    header('location:user-login.php');
    exit();
}

$topic_id = isset($_GET['topic_id']) ? intval($_GET['topic_id']) : 0;
$page_number = isset($_GET['page_number']) ? intval($_GET['page_number']) : 1;
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$topic_name = isset($_GET['name']) ? $_GET['name'] : '';
$subject_name = isset($_GET['subjectname']) ? $_GET['subjectname'] : '';

$stmt = $conn->prepare("SELECT * FROM webpages WHERE topic_id=? AND page_number=?");
$stmt->bind_param("ii", $topic_id, $page_number);
$stmt->execute();
$webpages = $stmt->get_result();

$course_details = [];
if ($subject_id > 0) {
    $course_stmt = $conn->prepare("SELECT course_id FROM courses WHERE name = (SELECT name FROM subject WHERE subject_id = ?)");
    $course_stmt->bind_param("i", $subject_id);
    $course_stmt->execute();
    $course_result = $course_stmt->get_result();
    
    if ($course_result && $course_result->num_rows > 0) {
        $course = $course_result->fetch_assoc();
        
        $details_stmt = $conn->prepare("SELECT * FROM course_details WHERE course_id = ? ORDER BY detail_id");
        $details_stmt->bind_param("i", $course['course_id']);
        $details_stmt->execute();
        $details_result = $details_stmt->get_result();
        
        while ($detail = $details_result->fetch_assoc()) {
            $course_details[] = $detail;
        }
    }
}

$nav_stmt = $conn->prepare("SELECT COUNT(*) as total_pages FROM webpages WHERE topic_id = ?");
$nav_stmt->bind_param("i", $topic_id);
$nav_stmt->execute();
$nav_result = $nav_stmt->get_result();
$total_pages = $nav_result->fetch_assoc()['total_pages'];
?>

<div style="">
    <div class="container">
        <div class=" mt-1">
            <div class="page-heading mt-4">
                <center>
                    <h2 class="text-light"><?php echo htmlspecialchars($topic_name) ?></h2>
                </center>
            </div>
        </div>
        <div class="row my-5">
            <div class="col-12 mb-3">
                <a href="view-content.php?course_name=<?php echo urlencode($subject_name) ?>" class="btn btn-purple">
                    <i class="fa fa-arrow-left"></i> Back to Course
                </a>
            </div>
            
            <?php if (mysqli_num_rows($webpages) > 0) {
                while ($webpage = mysqli_fetch_assoc($webpages)) { ?>
                    <div class="col-12">
                        <div class="card text-dark shadow-lg p-1 bg-white rounded">
                            <div class="card-body">
                                <h5 class="text-dark"><?php echo htmlspecialchars($webpage["content"]) ?></h5>
                            </div>
                        </div>
                    </div>
                <?php }
            } else { ?>
                <div class="col-12">
                    <div class="card text-dark shadow-lg p-3 mb-5 bg-white rounded">
                        <div class="card-body">
                            <center>
                                <h4 class="text-danger">No content found</h4>
                            </center>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <?php if ($total_pages > 1) { ?>
                <div class="col-12 mt-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="btn-group" role="group">
                                <?php if ($page_number > 1) { ?>
                                    <a href="webpage.php?topic_id=<?php echo $topic_id; ?>&name=<?php echo urlencode($topic_name); ?>&subjectname=<?php echo urlencode($subject_name); ?>&subject_id=<?php echo $subject_id; ?>&page_number=<?php echo ($page_number - 1); ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fa fa-chevron-left"></i> Previous
                                    </a>
                                <?php } ?>
                                
                                <span class="btn btn-primary disabled">
                                    Page <?php echo $page_number; ?> of <?php echo $total_pages; ?>
                                </span>
                                
                                <?php if ($page_number < $total_pages) { ?>
                                    <a href="webpage.php?topic_id=<?php echo $topic_id; ?>&name=<?php echo urlencode($topic_name); ?>&subjectname=<?php echo urlencode($subject_name); ?>&subject_id=<?php echo $subject_id; ?>&page_number=<?php echo ($page_number + 1); ?>" 
                                       class="btn btn-outline-primary">
                                        Next <i class="fa fa-chevron-right"></i>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <?php if (!empty($course_details)) { ?>
                <div class="col-12 mt-4">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fa fa-external-link"></i> Additional Learning Resources</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($course_details as $index => $detail) { ?>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100 border-left-primary">
                                            <div class="card-body">
                                                <h6 class="card-title text-primary">
                                                    <i class="fa fa-bookmark"></i> Resource #<?php echo ($index + 1); ?>
                                                </h6>
                                                <p class="card-text small"><?php echo htmlspecialchars($detail['description']); ?></p>
                                                <a href="<?php echo htmlspecialchars($detail['link']); ?>" 
                                                   target="_blank" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fa fa-external-link"></i> Visit Resource
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "bottom-bar.php" ?>