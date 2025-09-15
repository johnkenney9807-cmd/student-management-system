<?php
include 'config/db.php';

$msg = "";
$last_role = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $last_role = $role;

    // Now add the role check in your SQL
    $q = $conn->prepare("SELECT * FROM users WHERE email=? AND password=? AND role=?");
    $q->bind_param("sss", $email, $pass, $role);
    $q->execute();
    $res = $q->get_result();
    if ($user = $res->fetch_assoc()) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_photo'] = $user['profile_photo'];
        if ($user['role'] == 'main_admin') header("Location: dashboard_admin.php");
        elseif ($user['role'] == 'sub_admin') header("Location: dashboard_subadmin.php");
        else header("Location: dashboard_student.php");
        exit;
    } else {
        $msg = "Invalid credentials or role!";
    }
}
include 'templates/header.php';
include 'templates/navbar.php';
?>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg p-4" style="min-width:350px; max-width:400px; width:100%;">
    <div class="text-center mb-3">
      <img src="/assets/favicon.ico" alt="Logo" class="rounded-circle mb-2" style="width:56px;">
      <h2 class="text-primary font-weight-bold">Sign In</h2>
      <p class="text-muted">Student Management System</p>
    </div>
    <?php if($msg): ?>
      <div class="alert alert-danger text-center"><?= $msg ?></div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
      <div class="form-group mb-3">
        <label for="email" class="font-weight-bold">Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="form-group mb-3">
        <label for="password" class="font-weight-bold">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <div class="form-group mb-4">
        <label for="role" class="font-weight-bold">Role</label>
        <select id="role" name="role" class="form-control" required>
          <option value="" disabled <?= $last_role == "" ? "selected" : "" ?>>Select a role</option>
          <option value="main_admin" <?= $last_role == "main_admin" ? "selected" : "" ?>>Main Admin</option>
          <option value="sub_admin" <?= $last_role == "sub_admin" ? "selected" : "" ?>>Sub Admin</option>
          <option value="student" <?= $last_role == "student" ? "selected" : "" ?>>Student</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold">Login</button>
    </form>
  </div>
</div>
<?php include 'templates/footer.php'; ?>