<?php 
	<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

if ($u = current_user()) {
    redirect($u['role'] . '/index.php');
}

if (is_post()) {
    csrf_check();
    $username = post('username');
    $password = $_POST['password'] ?? '';
    try {
        $row = call_one('sp_login', [$username, is_string($password) ? $password : '']);
    } catch (PDOException $ex) {
        $row = null;
        error_log($ex->getMessage());
    }
    if ($row) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'username'  => $row['username'],
            'role'      => $row['role'],
            'person_id' => $row['person_id'] !== null ? (int)$row['person_id'] : null,
        ];
        redirect($row['role'] . '/index.php');
    }
    flash('err', 'Incorrect user or password.');
    redirect('index.php');
} 

/* 
<form action="login.php" method="post">
Username: <input type="text" name="username"><br>
Password: <input type="text" name="password"><br>
<input type="submit">
</form> 
*/