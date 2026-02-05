<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">

        <h2>Register</h2>

        <?php if (isset($error)) : ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($validation)) : ?>
            <div class="error">
                <?= $validation->listErrors() ?> 
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="mobile" placeholder="Mobile Number" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Register</button>
        </form>

        <a href="/login">Already have an account? Login</a>

    </div>
</div>

</body>
</html>
