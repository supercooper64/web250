<?php

declare(strict_types=1);

require_once '../../private/initialize.php';

require_admin();

$admin_nav = true;

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if ($id === null || $id === false) {
    http_response_code(400);
    exit('Invalid member ID.');
}

$member = Member::find_by_id($id);

if ($member === null) {
    http_response_code(404);
    exit('Member not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_valid_csrf();

    $first_name = trim((string) ($_POST['first_name'] ?? ''));
    $last_name = trim((string) ($_POST['last_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $role = trim((string) ($_POST['role'] ?? ''));

    $member->first_name = $first_name;
    $member->last_name = $last_name;
    $member->email = $email;
    $member->username = $username;
    $member->role = $role;

    $acting_admin = current_member();
    $existing_by_username = Member::find_by_username($username);
    $existing_by_email = Member::find_by_email($email);

    if (
        $first_name === ''
        || $last_name === ''
        || $email === ''
        || $username === ''
    ) {
        $error = 'All fields are required.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $error = 'Please enter a valid email address.';
    } elseif (!in_array($role, ['member', 'admin'], true)) {
        $error = 'Role must be member or admin.';
    } elseif (
        $acting_admin !== null
        && (int) $acting_admin->id === (int) $member->id
        && $role !== 'admin'
    ) {
        $error = 'You cannot change your own role to member.';
    } elseif (
        $existing_by_username !== null
        && (int) $existing_by_username->id !== (int) $member->id
    ) {
        $error = 'Username already exists.';
    } elseif (
        $existing_by_email !== null
        && (int) $existing_by_email->id !== (int) $member->id
    ) {
        $error = 'Email already exists.';
    } elseif ($member->update()) {

        header('Location: members.php');
        exit;
    } else {
        $error = 'Unable to save changes.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Member</title>
</head>
<body>

<?php require __DIR__ . '/../nav.php'; ?>

<h1>Edit Member</h1>

<p>
    <a href="members.php">
        Back to Members
    </a>
</p>

<?php if ($error !== '') { ?>

    <p>
        <?php print h($error); ?>
    </p>

<?php } ?>

<form method="post">

    <?php print csrf_field(); ?>

    <p>
        First Name<br>
        <input
            type="text"
            name="first_name"
            value="<?php print h($member->first_name); ?>"
            required
        >
    </p>

    <p>
        Last Name<br>
        <input
            type="text"
            name="last_name"
            value="<?php print h($member->last_name); ?>"
            required
        >
    </p>

    <p>
        Email<br>
        <input
            type="email"
            name="email"
            value="<?php print h($member->email); ?>"
            required
        >
    </p>

    <p>
        Username<br>
        <input
            type="text"
            name="username"
            value="<?php print h($member->username); ?>"
            required
        >
    </p>

    <p>
        Role<br>

        <select name="role">

            <option
                value="member"
                <?php if ($member->role === 'member') { print 'selected'; } ?>
            >
                member
            </option>

            <option
                value="admin"
                <?php if ($member->role === 'admin') { print 'selected'; } ?>
            >
                admin
            </option>

        </select>

    </p>

    <p>
        <button type="submit">
            Save Changes
        </button>
    </p>

</form>

</body>
</html>
