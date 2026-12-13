<?php
include "header-section.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

if (isset($_POST["register"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $password = $_POST["password"];
    $user_role = $_POST["user_role"];
    
    if (empty($name) || empty($email) || empty($password) || empty($user_role)) {
        header('location:add-student.php?user_registration=failed&error=missing_fields');
        exit();
    }
    
    if (strlen($password) < 8) {
        header('location:add-student.php?user_registration=failed&error=password_too_short');
        exit();
    }
    
    $check_stmt = $conn->prepare("SELECT email FROM user WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        header('location:add-student.php?user_registration=failed&error=email_exists');
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO user(name, email, phone, address, password, user_role_id) VALUES(?, ?, ?, ?, ?, (SELECT role_id FROM user_role WHERE role=?))");
    $stmt->bind_param("ssssss", $name, $email, $phone, $address, $password, $user_role);
    
    if ($stmt->execute()) {
        header('location:add-student.php?user_registration=success');
    } else {
        header('location:add-student.php?user_registration=failed&error=database_error');
    }
    
    $stmt->close();
    $check_stmt->close();
    exit();
}
?>

<div class="container">
    <div class="page-heading mt-4">
        <center>
            <h2 class="text-light">Add Student</h2>
        </center>
    </div>
    <div class="row my-5">
        <div class="col-sm-8 col-md-6 offset-sm-2 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <?php if(isset($_GET["user_registration"])) {
                        if($_GET["user_registration"] == "success") { ?>
                            <div class="alert alert-success" role="alert">
                                User account has been created successfully
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php } elseif($_GET["user_registration"] == "failed") {
                            $error_msg = "Failed to create user account.";
                            if(isset($_GET["error"])) {
                                switch($_GET["error"]) {
                                    case "missing_fields":
                                        $error_msg = "Please fill in all required fields.";
                                        break;
                                    case "email_exists":
                                        $error_msg = "Email address already exists.";
                                        break;
                                    case "password_too_short":
                                        $error_msg = "Password must be at least 8 characters long.";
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
                    
                    <form action="#" method="post" id="studentForm">
                        <div class="form-group">
                            <label for="name">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                   required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required />
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="address">Home Address</label>
                            <textarea class="form-control" id="address" name="address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                            <small class="form-text text-muted">Password must be at least 8 characters long.</small>
                        </div>
                        <div class="form-group">
                            <label for="user_role">User Role *</label>
                            <select class="form-control" id="user_role" name="user_role" required>
                                <option value="">-- Select Role --</option>
                                <option value="Student" <?php echo (isset($_POST['user_role']) && $_POST['user_role'] == 'Student') ? 'selected' : ''; ?>>Student</option>
                                <option value="Admin" <?php echo (isset($_POST['user_role']) && $_POST['user_role'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                        <br>
                        <center>
                            <button type="submit" class="btn btn-purple" name="register"><b>Submit</b></button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('studentForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const userRole = document.getElementById('user_role').value;
    
    if (!name) {
        alert('Please enter your name.');
        e.preventDefault();
        return false;
    }
    
    if (!email) {
        alert('Please enter your email address.');
        e.preventDefault();
        return false;
    }
    
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address.');
        e.preventDefault();
        return false;
    }
    
    if (!password) {
        alert('Please enter a password.');
        e.preventDefault();
        return false;
    }
    
    if (password.length < 8) {
        alert('Password must be at least 8 characters long.');
        e.preventDefault();
        return false;
    }
    
    if (!userRole) {
        alert('Please select a user role.');
        e.preventDefault();
        return false;
    }
    
    return true;
});
</script>

<?php include "bottom-bar.php" ?>