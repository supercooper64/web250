<?php

declare(strict_types=1);

require_once '../../private/initialize.php';

require_admin();

$admin_nav = true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin</title>
</head>
<body>

<?php require __DIR__ . '/../nav.php'; ?>

<h1>Administration</h1>

<ul>
    <li>
        <a href="members.php">
            Manage Members
        </a>
    </li>

    <li>
        <a href="../birds.php">
            View Birds
        </a>
    </li>

    <li>
        <a href="../index.php">
            Home
        </a>
    </li>
</ul>

</body>
</html>
