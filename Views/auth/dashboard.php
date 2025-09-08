<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome <?= esc($user['username']) ?>!</h2>
    <p>You are successfully authenticated.</p>
    <p>Email: <?= esc($user['email']) ?></p>

    <a href="<?= base_url('auth/logout') ?>">Logout</a>
</body>
</html>
