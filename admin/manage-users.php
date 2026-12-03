<?php

require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];
$currentAdminId = (int) ($_SESSION['user_id'] ?? 0);

    
$search = trim($_POST['q'] ?? $_GET['q'] ?? '');
$roleFilter = $_POST['roleFilter'] ?? $_GET['role'] ?? '';
$page = (int) ($_POST['page'] ?? $_GET['page'] ?? 1);

if (!in_array($roleFilter, ['Admin', 'Member'], true)) {
    $roleFilter = '';
}

if ($page < 1) {
    $page = 1;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $targetId = (int) ($_POST['userId'] ?? 0);

    if ($targetId <= 0) {
        $errors[] = 'Invalid user selected.';
    }

    if (empty($errors) && $action === 'update_role') {

        $newRole = $_POST['role'] ?? '';

        if (!in_array($newRole, ['Admin', 'Member'], true)) {
            $errors[] = 'Please select a valid role.';
        } elseif ($targetId === $currentAdminId) {
            $errors[] = 'You cannot change your own role.';
        }

        if (empty($errors)) {

            try {

                $checkUser = $pdo->prepare(
                    "SELECT id, role FROM Users WHERE id = :id"
                );
                $checkUser->execute(['id' => $targetId]);
                $targetUser = $checkUser->fetch(PDO::FETCH_ASSOC);

                if (!$targetUser) {
                    $errors[] = 'User not found.';
                } elseif ($targetUser['role'] === $newRole) {
                    $_SESSION['manage_users_flash'] = 'Role is already set to ' . $newRole . '.';
                } else {

                    if ($targetUser['role'] === 'Admin') {

                        $adminCount = (int) $pdo->query(
                            "SELECT COUNT(*) FROM Users WHERE role = 'Admin'"
                        )->fetchColumn();

                        if ($adminCount <= 1) {
                            $errors[] = 'At least one admin account must remain.';
                        }
                    }

                    if (empty($errors)) {

                        $updateRole = $pdo->prepare(
                            "UPDATE Users SET role = :role WHERE id = :id"
                        );
                        $updateRole->execute([
                            'role' => $newRole,
                            'id' => $targetId
                        ]);

                        $_SESSION['manage_users_flash'] = 'User role updated successfully.';
                    }
                }

            } catch (PDOException $e) {

                error_log($e->getMessage());
                $errors[] = 'Failed to update user role.';
            }
        }
    }

    if (empty($errors) && $action === 'delete_user') {

        if ($targetId === $currentAdminId) {
            $errors[] = 'You cannot delete your own account.';
        } else {

            try {

                $checkUser = $pdo->prepare(
                    "SELECT id, role FROM Users WHERE id = :id"
                );
                $checkUser->execute(['id' => $targetId]);
                $targetUser = $checkUser->fetch(PDO::FETCH_ASSOC);

                if (!$targetUser) {
                    $errors[] = 'User not found.';
                } else {

                    if ($targetUser['role'] === 'Admin') {

                        $adminCount = (int) $pdo->query(
                            "SELECT COUNT(*) FROM Users WHERE role = 'Admin'"
                        )->fetchColumn();

                        if ($adminCount <= 1) {
                            $errors[] = 'At least one admin account must remain.';
                        }
                    }

                    if (empty($errors)) {

                        $deleteUser = $pdo->prepare(
                            "DELETE FROM Users WHERE id = :id"
                        );
                        $deleteUser->execute(['id' => $targetId]);

                        $_SESSION['manage_users_flash'] = 'User deleted successfully.';
                    }
                }

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    $errors[] = 'This user cannot be deleted because they still have rental history or items in their cart.';
                } else {
                    error_log($e->getMessage());
                    $errors[] = 'Failed to delete user.';
                }
            }
        }
    }

    if (empty($errors)) {

        $redirectQuery = array_filter([
            'q' => $search !== '' ? $search : null,
            'role' => $roleFilter !== '' ? $roleFilter : null,
            'page' => $page > 1 ? $page : null
        ], static function ($value) {
            return $value !== null;
        });

        $redirectUrl = 'manage-users.php';

        if (!empty($redirectQuery)) {
            $redirectUrl .= '?' . http_build_query($redirectQuery);
        }

        header('Location: ' . $redirectUrl);
        exit;
    }
}

$flash = $_SESSION['manage_users_flash'] ?? '';
unset($_SESSION['manage_users_flash']);


$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(role = 'Admin'), 0) AS admins,
        COALESCE(SUM(role = 'Member'), 0) AS members
     FROM Users"
)->fetch(PDO::FETCH_ASSOC);


$perPage = 10;
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(u.username LIKE :search OR u.email LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

if ($roleFilter !== '') {
    $where[] = "u.role = :role";
    $params['role'] = $roleFilter;
}

$whereSql = empty($where) ? '' : 'WHERE ' . implode(' AND ', $where);

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM Users u $whereSql"
);
$countStmt->execute($params);
$totalUsers = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalUsers / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$sql = "SELECT
            u.id,
            u.username,
            u.email,
            u.gender,
            u.dateOfBirth,
            u.role,
            u.createdAt,
            COUNT(DISTINCT r.id) AS rental_count,
            COUNT(DISTINCT c.filmId) AS cart_count
        FROM Users u
        LEFT JOIN Rentals r ON r.userId = u.id
        LEFT JOIN CartItems c ON c.userId = u.id
        $whereSql
        GROUP BY
            u.id, u.username, u.email, u.gender,
            u.dateOfBirth, u.role, u.createdAt
        ORDER BY u.id ASC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$buildPageUrl = static function (int $targetPage) use ($search, $roleFilter): string {
    $query = array_filter([
        'q' => $search !== '' ? $search : null,
        'role' => $roleFilter !== '' ? $roleFilter : null,
        'page' => $targetPage > 1 ? $targetPage : null
    ], static function ($value) {
        return $value !== null;
    });

    return 'manage-users.php' . (empty($query) ? '' : '?' . http_build_query($query));
};

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineRent - Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main>
        <h1>Manage Users</h1>
        <p class="backToDashboard">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>
        <hr>

        <div class="user-summary">
            <div class="summary-card">
                <span>Total Users</span>
                <strong><?= (int) $stats['total'] ?></strong>
            </div>
            <div class="summary-card">
                <span>Admins</span>
                <strong><?= (int) $stats['admins'] ?></strong>
            </div>
            <div class="summary-card">
                <span>Members</span>
                <strong><?= (int) $stats['members'] ?></strong>
            </div>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="success-message">
                <?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p>
                        <?= htmlspecialchars($error) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="genre-list user-list">
            <div class="user-toolbar">
                <h3>All Users</h3>
                <form action="manage-users.php" method="GET" class="user-search-form">
                    <input type="text" name="q" placeholder="Search username or email"
                        value="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
                    <select name="role">
                        <option value="">All Roles</option>
                        <option value="Admin" <?= $roleFilter === 'Admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="Member" <?= $roleFilter === 'Member' ? 'selected' : '' ?>>Member</option>
                    </select>
                    <button type="submit">Filter</button>
                    <?php if ($search !== '' || $roleFilter !== ''): ?>
                        <a href="manage-users.php" class="reset-filter">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Role</th>
                            <th>Rentals</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="9">No users found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <?php
                                $isSelf = (int) $user['id'] === $currentAdminId;
                                $roleClass = $user['role'] === 'Admin' ? 'admin' : 'member';
                                ?>
                                <tr>
                                    <td>
                                        <?= (int) $user['id'] ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($user['username']) ?>
                                        <?php if ($isSelf): ?>
                                            <span class="self-tag">(you)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($user['gender']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(date('d M Y', strtotime($user['dateOfBirth']))) ?>
                                    </td>
                                    <td>
                                        <span class="role-pill <?= $roleClass ?>">
                                            <?= htmlspecialchars($user['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= (int) $user['rental_count'] ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(date('d M Y', strtotime($user['createdAt']))) ?>
                                    </td>
                                    <td>
                                        <div class="user-actions">
                                            <?php if ($isSelf): ?>
                                                <span class="self-note">Current account</span>
                                            <?php else: ?>
                                                <form action="manage-users.php" method="POST" class="role-form">
                                                    <input type="hidden" name="action" value="update_role">
                                                    <input type="hidden" name="userId" value="<?= (int) $user['id'] ?>">
                                                    <input type="hidden" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
                                                    <input type="hidden" name="roleFilter" value="<?= htmlspecialchars($roleFilter, ENT_QUOTES) ?>">
                                                    <input type="hidden" name="page" value="<?= (int) $page ?>">
                                                    <select name="role" aria-label="Role for <?= htmlspecialchars($user['username'], ENT_QUOTES) ?>">
                                                        <option value="Member" <?= $user['role'] === 'Member' ? 'selected' : '' ?>>Member</option>
                                                        <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                                                    </select>
                                                    <button type="submit" class="editUserBtn">Save</button>
                                                </form>

                                                <form action="manage-users.php" method="POST" class="delete-form"
                                                    onsubmit="return confirm('Delete user <?= htmlspecialchars($user['username'], ENT_QUOTES) ?>? This cannot be undone.');">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="userId" value="<?= (int) $user['id'] ?>">
                                                    <input type="hidden" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
                                                    <input type="hidden" name="roleFilter" value="<?= htmlspecialchars($roleFilter, ENT_QUOTES) ?>">
                                                    <input type="hidden" name="page" value="<?= (int) $page ?>">
                                                    <button type="submit" class="deleteUserBtn">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($page - 1)) ?>">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($buildPageUrl($i)) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($page + 1)) ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>