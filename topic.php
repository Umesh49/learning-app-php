<?php
include "header-section.php";

if (!isset($_SESSION['user_id'])) {
    header('location:user-login.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM topics WHERE subject_id=?");
$stmt->bind_param("i", $_GET['subject_id']);
$stmt->execute();
$topics = $stmt->get_result();
?>

<div style="">
    <div class="container">
        <div class=" mt-1">
            <div class="page-heading mt-4">
                <center>
                    <h2 class="text-light"><?php echo htmlspecialchars($_GET["name"]) ?> - Topics</h2>
                </center>
            </div>
        </div>
        <div class="row my-5">
            <a href="topic.php?subject_id=<?php echo $_GET["subject_id"] ?>&name=<?php echo urlencode($_GET["name"]) ?>" class="btn btn-purple">View Topics</a>
            
            <?php if (mysqli_num_rows($topics) > 0) {
                while ($topic = mysqli_fetch_assoc($topics)) { ?>
                    <div class="col-12">
                    <br>
                        <a href="webpage.php?topic_id=<?php echo $topic["topic_id"] ?>&name=<?php echo urlencode($topic["name"]) ?>&subjectname=<?php echo urlencode($_GET["name"]) ?>&subject_id=<?php echo $_GET['subject_id'] ?>&page_number=1">
                            <div class="card text-dark shadow-lg p-1 bg-white rounded">
                                <div class="card-body">
                                    <h4 class="text-dark"><i></i> <?php echo htmlspecialchars($topic["name"]) ?></h4>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php }
            } else { ?>
                <div class="col-12">
                    <div class="card text-dark shadow-lg p-3 mb-5 bg-white rounded">
                        <div class="card-body">
                            <center>
                                <h4 class="text-danger">No topics found</h4>
                            </center>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "bottom-bar.php" ?>