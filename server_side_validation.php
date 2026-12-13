<?php
$errors = [];
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$age = trim($_POST["age"] ?? "");
$successMessage = "";

if (isset($_POST['button']) && $_SERVER['REQUEST_METHOD'] === "POST") {
    // 1. Validate Name (required + length 3 to 10)
    if ($name === "") {
        $errors[] = "Name should not be empty.";
    } elseif (strlen($name) < 3 || strlen($name) > 10) {
        $errors[] = "Name must be between 3 and 10 characters.";
    }

    // 2. Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email should be valid.";
    }

    // 3. Validate Age (integer between 10 and 60)
    $ageOptions = [
        "options" => ["min_range" => 10, "max_range" => 60]
    ];
    if (filter_var($age, FILTER_VALIDATE_INT, $ageOptions) === false) {
        $errors[] = "Age must be a valid number between 10 and 60.";
    }

    // 4. Safe Output (Escaped against XSS)
    if (empty($errors)) {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safeAge = htmlspecialchars($age, ENT_QUOTES, 'UTF-8');
        $successMessage = "Your name is $safeName, email is $safeEmail, and you are $safeAge years old.";
    }
}
?>

<!DOCTYPE html>
<html>
    <body>
        <!-- Display Validation Errors -->
        <?php if (!empty($errors)): ?>
            <ul style="color: red;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- Display Success Message -->
        <?php if ($successMessage): ?>
            <p style="color: green;"><?= $successMessage ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <label for="name">Name</label>
            <input type="text" id="name" required minlength="3" maxlength="10" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"><br>

            <label for="email">Email</label>
            <input type="email" id="email" required minlength="3" maxlength="30" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"><br>

            <label for="age">Age</label>
            <input type="number" id="age" required min="10" max="60" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>"><br>

            <button type="submit" name="button">Submit</button>
        </form>
    </body>
</html>