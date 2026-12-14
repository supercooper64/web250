# Assignment 12 - Member Administration

## Student

Daniel Joseph Filz

## Project Overview

This project extends the WNC Birds application by implementing authentication, authorization, role-based navigation, and member administration.

The application supports three user roles:

- Visitor
- Member
- Administrator

Visitors can browse bird records. Members can create, edit, and delete bird records. Administrators can manage both bird records and member accounts.

---

## Setup

1. Clone the repository.
2. Run:

```bash
composer install
```

3. Create a `.env` file and configure your database credentials:

```env
DB_HOST=
DB_PORT=
DB_NAME=
DB_USER=
DB_PASS=
```

4. Import the database schema.
5. Start Apache and MySQL.
6. Open the application in your browser.

The `.env` file is excluded from GitHub using `.gitignore`.

---

## User Roles

### Visitor

Can:

- View bird directory
- View bird details
- Register (`register.php`)
- Login

Cannot:

- Create birds
- Edit birds
- Delete birds
- Access administrative pages

### Member

Can:

- View birds
- Create birds
- Edit birds
- Delete birds
- Logout

Cannot:

- Access member administration pages

### Administrator

Can:

- Perform all member actions
- View members
- Create members
- Edit members
- Delete members
- Access all administrative pages

---

## Administrator Pages

- `admin/index.php`
- `admin/members.php`
- `admin/member.php`
- `admin/new_member.php`
- `admin/edit_member.php`
- `admin/delete_member.php`

---

## Features

### Authentication

- Member registration (`register.php`)
- Member login
- Member logout
- Session-based authentication
- Password hashing using `password_hash()`
- Password verification using `password_verify()`

### Authorization

- Visitor, Member, and Administrator roles
- Bird write pages (`bird_new.php`, `bird_edit.php`, `bird_delete.php`) guarded by `require_member()` before output or processing, verifying a current `Member` record with role `member` or `admin` and clearing stale sessions for deleted accounts
- Administrator-only member management guarded by `require_admin()`

### Bird Management

- View bird records
- Create bird records
- Edit bird records
- Delete bird records

### Member Administration

- View all members (`admin/members.php`)
- View member details (`admin/member.php`)
- Create members (`admin/new_member.php`)
- Edit members (`admin/edit_member.php`) while keeping existing password hashes unchanged
- Delete members (`admin/delete_member.php`)
- Server-side email validation (`filter_var()`) and strict role validation (`member` or `admin`) on Create and Update
- Duplicate username and email rejection on Update while excluding the member record being edited
- Self-delete protection
- Self-demotion protection preventing a signed-in administrator from changing their own role to `member`

### Security

- PDO prepared statements
- Session-backed CSRF tokens (`csrf_field()` and `require_valid_csrf()` using `hash_equals()`) on administrator Create, Update, and Delete forms and `POST` handlers
- HTML output escaping using `h()` on member names, usernames, email addresses, and roles
- Environment variables using `vlucas/phpdotenv`

---

## Testing

Replace each pending entry below with the exact behavior observed after running the checks locally and on the webhost:

| Check | Local Result | Webhost Result |
| --- | --- | --- |
| Deleted member session blocked on `bird_new.php`, `bird_edit.php`, and `bird_delete.php` (`GET` and `POST`) | Pending retest | Pending retest |
| Shared `public/nav.php` shown on public and admin pages, Register links to `register.php`, and first name appears beside Logout | Pending retest | Pending retest |
| Server-side rejection of invalid email and role values outside `member`/`admin` on admin Create and Update | Pending retest | Pending retest |
| Duplicate username/email rejected for other accounts on Update while allowing unchanged values for the edited member and preserving password hash | Pending retest | Pending retest |
| Signed-in admin blocked from changing own role to `member` and blocked from self-deletion | Pending retest | Pending retest |
| Missing or altered `csrf_token` rejected with HTTP `403` on admin Create, Update, and Delete `POST` requests | Pending retest | Pending retest |
| HTML characters in member fields escaped with `h()` on `admin/members.php` and `admin/member.php` | Pending retest | Pending retest |

---

## Assignment Questions

### Why do we need `require_admin()` when the Admin link is hidden?

Hiding a navigation link only removes it from the user interface. A user can still manually enter the URL. The `require_admin()` function protects administrative pages on the server and prevents unauthorized access.

### What does `from_row()` return, and how does the member list use it?

The `from_row()` method converts a database row into a `Member` object. The member list uses these objects to loop through each account and display properties such as `id`, `first_name`, `last_name`, `username`, `email`, and `role` (escaped with `h()`), along with links to view, edit, or delete each member.
