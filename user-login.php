<?php 
include "header-section.php";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    
    if (empty($email) || empty($password) || empty($role)) {
        header('Location: user-login.php?user_login=failed&error=missing_fields');
        exit();
    }

    $stmt = $conn->prepare("
        SELECT u.user_id, u.name, u.email, u.password, ur.role 
        FROM user u 
        INNER JOIN user_role ur ON u.user_role_id = ur.role_id 
        WHERE u.email = ? AND ur.role = ?
    ");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        
        if ($password === $data["password"]) {
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $data["user_id"];
            $_SESSION['username'] = $data["name"];
            $_SESSION['email'] = $data["email"];
            $_SESSION['role'] = $data["role"];

            header('Location: index.php');
            exit();
        } else {
            header('Location: user-login.php?user_login=failed&error=invalid_password');
            exit();
        }
    } else {
        header('Location: user-login.php?user_login=failed&error=user_not_found');
        exit();
    }
}
?>

<div class="container">
    <div class="page-heading mt-4"><center><h2 class="text-light">Login</h2></center></div>
    <div class="row my-5">
        <div class="col-sm-8 col-md-6 offset-sm-2 offset-md-3">
            <div class="card">
                <div class="card-body">

                    <?php if (isset($_GET["user_login"]) && $_GET["user_login"] == "failed") {
                        $error_msg = "Login failed. Please check your credentials.";
                        if (isset($_GET["error"])) {
                            switch($_GET["error"]) {
                                case "missing_fields":
                                    $error_msg = "Please fill in all fields.";
                                    break;
                                case "invalid_password":
                                    $error_msg = "Invalid password.";
                                    break;
                                case "user_not_found":
                                    $error_msg = "User not found or role mismatch.";
                                    break;
                            }
                        } ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_msg; ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>

                    <form action="#" method="post">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required/>
                        </div>

                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">-- Select Role --</option>
                                <option value="Student" <?php echo (isset($_POST['role']) && $_POST['role'] == 'Student') ? 'selected' : ''; ?>>Student</option>
                                <option value="Admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>

                        <br>
                        <center>
                            <button type="submit" class="btn btn-purple" name="login"><b>Login</b></button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "bottom-bar.php" ?>