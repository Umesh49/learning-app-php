<?php
include "header-section.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

$message = '';

$course_options = '';
$result = $conn->query("SELECT course_id, name FROM courses ORDER BY name");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $course_options .= '<option value="' . intval($row['course_id']) . '">' . htmlspecialchars($row['name']) . '</option>';
    }
}

if (isset($_POST['manage'])) {
    $course_id = intval($_POST['course_id']);
    $links = $_POST['links'] ?? [];
    $descriptions = $_POST['descriptions'] ?? [];

    if ($course_id <= 0) {
        $message = '<div class="alert alert-danger" role="alert">Please select a valid course.</div>';
    } elseif (count($links) == 0 || count($links) !== count($descriptions)) {
        $message = '<div class="alert alert-danger" role="alert">Please provide equal number of links and descriptions.</div>';
    } else {
        $course_check = $conn->prepare("SELECT course_id FROM courses WHERE course_id = ?");
        $course_check->bind_param("i", $course_id);
        $course_check->execute();
        
        if ($course_check->get_result()->num_rows == 0) {
            $message = '<div class="alert alert-danger" role="alert">Selected course does not exist.</div>';
        } else {
            $stmt = $conn->prepare("INSERT INTO course_details (course_id, link, description) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $course_id, $link, $description);

            $all_success = true;
            $valid_entries = 0;
            
            for ($i = 0; $i < count($links); $i++) {
                $link = trim($links[$i]);
                $description = trim($descriptions[$i]);

                if (empty($link) || empty($description)) {
                    continue;
                }
                
                if (!filter_var($link, FILTER_VALIDATE_URL)) {
                    $all_success = false;
                    $message = '<div class="alert alert-danger" role="alert">Invalid URL format in link ' . ($i + 1) . '</div>';
                    break;
                }

                if (!$stmt->execute()) {
                    $all_success = false;
                    break;
                }
                $valid_entries++;
            }
            $stmt->close();

            if ($all_success && $valid_entries > 0) {
                $message = '<div class="alert alert-success" role="alert">Course details added successfully! (' . $valid_entries . ' entries added)</div>';
            } elseif ($valid_entries == 0) {
                $message = '<div class="alert alert-warning" role="alert">No valid entries provided. Please fill all links and descriptions properly.</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert">Failed to add some course details. Please check your inputs.</div>';
            }
        }
    }
}
?>

<div class="container">
    <div class="page-heading mt-4">
        <center>
            <h2 class="text-light">Manage Course Details</h2>
        </center>
    </div>
    <div class="row my-5">
        <div class="col-sm-10 col-md-8 offset-sm-1 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <?php if (!empty($message)) echo $message; ?>
                    
                    <form action="#" method="post">
                        <div class="form-group">
                            <label for="courseSelect">Select Course *</label>
                            <select class="form-control" id="courseSelect" name="course_id" required>
                                <option value="">-- Select a course --</option>
                                <?= $course_options ?>
                            </select>
                        </div>

                        <div id="details-container">
                            <h5>Course Resources:</h5>
                            <div class="detail-item">
                                <div class="form-group">
                                    <label>Resource Link *</label>
                                    <input type="url" name="links[]" class="form-control" required placeholder="https://example.com/resource">
                                </div>
                                <div class="form-group">
                                    <label>Description *</label>
                                    <textarea name="descriptions[]" class="form-control" rows="2" required placeholder="Brief description of this resource"></textarea>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <button type="button" id="addDetail" class="btn btn-secondary mb-3">
                            <i class="fa fa-plus"></i> Add More Resource
                        </button>

                        <center>
                            <button type="submit" class="btn btn-purple" name="manage">
                                <b><i class="fa fa-save"></i> Save Resources</b>
                            </button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addDetail').addEventListener('click', function() {
    const container = document.getElementById('details-container');
    const newDetail = document.createElement('div');
    newDetail.classList.add('detail-item');
    newDetail.innerHTML = `
        <div class="form-group">
            <label>Resource Link *</label>
            <input type="url" name="links[]" class="form-control" required placeholder="https://example.com/resource">
        </div>
        <div class="form-group">
            <label>Description *</label>
            <textarea name="descriptions[]" class="form-control" rows="2" required placeholder="Brief description of this resource"></textarea>
        </div>
        <button type="button" class="btn btn-danger btn-sm remove-detail">
            <i class="fa fa-trash"></i> Remove
        </button>
        <hr>
    `;
    container.appendChild(newDetail);

    newDetail.querySelector('.remove-detail').addEventListener('click', function() {
        newDetail.remove();
    });
});
</script>

<?php include "bottom-bar.php"; ?>