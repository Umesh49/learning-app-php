<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "header-section.php";
?>

<link rel="stylesheet" href="css/styles.css">

<div id="carouselExampleIndicators" class="carousel slide hero-carousel" data-ride="carousel">

    <?php if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'Admin'): ?>
        <div class="admin-toolbar">
            <a href="manage-course.php" class="btn btn-light">
                <i class="fa fa-cogs"></i> Manage
            </a>
            <button type="button" class="btn btn-light" data-toggle="modal" data-target="#createCourseModal">
                <i class="fa fa-plus"></i> Create
            </button>
        </div>
    <?php endif; ?>

    <ol class="carousel-indicators">
        <?php for ($i = 0; $i < 3; $i++): ?>
            <li data-target="#carouselExampleIndicators" data-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></li>
        <?php endfor; ?>
    </ol>

    <div class="carousel-inner">
        <?php
        $slides = [
            ["images/slide-1.jpg", "First slide"],
            ["images/slide-2.jpg", "Second slide"],
            ["images/slide-3.jpg", "Third slide"]
        ];
        
        foreach ($slides as $index => $slide):
            $activeClass = $index === 0 ? 'active' : '';
        ?>
            <div class="carousel-item <?= $activeClass ?>">
                <img src="<?= htmlspecialchars($slide[0]) ?>" alt="<?= htmlspecialchars($slide[1]) ?>">
                <div class="carousel-caption text-left">
                    <h3>Welcome to Learning App</h3>
                    <p>Explore, Learn, Grow: Your Gateway to Knowledge</p>
                    <a href="subjects.php" class="btn-hero">View All Courses</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="sr-only">Previous</span>
    </a>

    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

<div class="modal fade" id="createCourseModal" tabindex="-1" role="dialog" aria-labelledby="createCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="create-course.php" method="POST" onsubmit="return validateCourseForm()">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCourseModalLabel">Create New Subject</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="courseName">Subject Name *</label>
                        <input type="text" class="form-control" id="courseName" name="course_name" required>
                    </div>
                    <div class="form-group">
                        <label for="courseDescription">Description *</label>
                        <textarea class="form-control" id="courseDescription" name="course_description" rows="3" required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-purple">Create Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateCourseForm() {
    var name = document.getElementById('courseName').value.trim();
    var description = document.getElementById('courseDescription').value.trim();
    
    if (name === '') {
        alert('Subject name is required');
        return false;
    }
    
    if (description === '') {
        alert('Subject description is required');
        return false;
    }
    
    return true;
}
</script>

<?php
if (isset($_GET['course_created'])) {
    if ($_GET['course_created'] == '1') {
        echo '<div class="alert alert-success text-center my-3" role="alert">Subject created successfully!</div>';
    } else {
        $error_msg = 'Failed to create subject. Please try again.';
        if (isset($_GET['error'])) {
            switch($_GET['error']) {
                case 'missing_fields':
                    $error_msg = 'Please fill in all required fields.';
                    break;
                case 'name_exists':
                    $error_msg = 'A subject with this name already exists.';
                    break;
                case 'database_error':
                    $error_msg = 'Database error occurred. Please try again.';
                    break;
            }
        }
        echo '<div class="alert alert-danger text-center my-3" role="alert">' . htmlspecialchars($error_msg) . '</div>';
    }
}

if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    echo '<div class="alert alert-info text-center my-3" role="alert">You have been logged out successfully.</div>';
}
?>

<?php include "bottom-bar.php"; ?>