<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include '../db/dbcon.php';
    include 'top.php';
    include 'side.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <!-- Bootstrap Card Box -->
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">ስውር ቁጥር ቀይር</h5>
                </div>
                <div class="card-body">

                    <?php
                    $user = $_SESSION['kpadminserssession'];
                    $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
                    $user_data = mysqli_fetch_array($query1);
                    $userlist = $user_data['AssetUList'];
                    $user_pass = $user_data['pwd'];
                    $date = date('Y-m-d');

                    if (isset($_POST['update'])) {
                        $old_password = mysqli_real_escape_string($dbcon, $_POST['password']);
                        $new_password = mysqli_real_escape_string($dbcon, $_POST['pass']);
                        $confirm_password = mysqli_real_escape_string($dbcon, $_POST['cpass']);

                        $uppercase = preg_match('@[A-Z]@', $new_password);
                        $lowercase = preg_match('@[a-z]@', $new_password);
                        $number = preg_match('@[0-9]@', $new_password);
                        $specialChars = preg_match('@[^\w]@', $new_password);

                        if ($new_password !== $confirm_password) {
                            echo "<div class='alert alert-danger'>የአዲሱ ስውር ቁጥር ማረጋገጫ አልተመሳሰለም</div>";
                        } elseif (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($new_password) < 8) {
                            echo "<div class='alert alert-warning'>Password must be 8+ characters and include upper/lowercase letters, a number, and a special character.</div>";
                        } else {
                            if (password_verify($old_password, $user_pass)) {
                                $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                                mysqli_query($dbcon, "UPDATE assetusers SET pwd='$new_password_hashed', date='$date' WHERE AssetUList = $userlist;");
                                echo "<div class='alert alert-success'>Password changed successfully!</div>";
                            } else {
                                echo "<div class='alert alert-danger'>Old password is incorrect.</div>";
                            }
                        }
                    }
                    ?>

                    <!-- Password Form -->
                    <form method="post" action="">
                        <div class="form-group">
                            <label>አሮጌ ስውር ቁጥር</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>አዲስ ስውር ቁጥር</label>
                            <input type="password" name="pass" class="form-control" minlength="8" required>
                        </div>

                        <div class="form-group">
                            <label>ማረጋገጫ ስውር ቁጥር</label>
                            <input type="password" name="cpass" class="form-control" minlength="8" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="update" class="btn btn-primary">ስውር ቁጥር ቀይር</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
} else {
    header("Location: ../index.php");
    exit();
}
?>
