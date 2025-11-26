<?php
// register.php
session_start();

// File where we store users
$usersFile = "users.txt";

$errors = [];
$success = "";

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // -------- VALIDATION --------

    // 1) Username required + only alphabets
    if ($username === '') {
        $errors[] = "Username is required.";
    } elseif (!preg_match("/^[A-Za-z]+$/", $username)) {
        $errors[] = "Username must contain only alphabets (A-Z or a-z).";
    }

    // 2) Password required + must contain alphabets and numbers
    if ($password === '') {
        $errors[] = "Password is required.";
    } else {
        $hasLetter = preg_match("/[A-Za-z]/", $password);
        $hasDigit  = preg_match("/\d/", $password);
        if (!$hasLetter || !$hasDigit) {
            $errors[] = "Password must contain both alphabets and numbers.";
        }
    }

    // 3) Check for duplicate username in text file
    if (empty($errors)) {
        if (!file_exists($usersFile)) {
            // create file if it doesn't exist
            file_put_contents($usersFile, "");
        }

        $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $duplicate = false;

        foreach ($lines as $line) {
            list($storedUser, $storedPass) = explode("|", $line);
            if (strcasecmp($storedUser, $username) === 0) { // case-insensitive
                $duplicate = true;
                break;
            }
        }

        if ($duplicate) {
            $errors[] = "Username already exists. Please choose another one.";
        } else {
            // 4) Save new user to file: username|password
            // (Plain text is okay for this lab, but not for real projects.)
            $newLine = $username . "|" . $password . PHP_EOL;
            file_put_contents($usersFile, $newLine, FILE_APPEND);
            $success = "Registration successful! You can now go to login page.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration - Task 1</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Registration Form</h3>
                </div>
                <div class="card-body">

                    <!-- Show errors -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Show success -->
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" onsubmit="return validateForm();">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input
                              type="text"
                              name="username"
                              id="username"
                              class="form-control"
                              required
                            >
                            <div class="form-text">
                                Only alphabets allowed (e.g. Sana, Ahmed).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input
                              type="password"
                              name="password"
                              id="password"
                              class="form-control"
                              required
                            >
                            <div class="form-text">
                                Must contain both letters and numbers (e.g. sana123).
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Updated JavaScript code (client-side validation) -->
<script>
    function validateForm() {
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();

        // Username must contain only alphabets
        const usernameRegex = /^[A-Za-z]+$/;
        if (!usernameRegex.test(username)) {
            alert("Username must contain only alphabets (A-Z or a-z).");
            return false;
        }

        // Password must contain both alphabets and numbers
        const hasLetter = /[A-Za-z]/.test(password);
        const hasNumber = /\d/.test(password);

        if (!hasLetter || !hasNumber) {
            alert("Password must contain both alphabets and numbers.");
            return false;
        }

        return true; // allow submit if valid
    }
</script>

</body>
</html>
