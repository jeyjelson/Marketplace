<?php
$user = current_user();
$errors = [];

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    if ($name === '') $errors[] = 'Name cannot be empty.';

    $avatar = null;
    if (!empty($_FILES['avatar']['name'])) {
        $avatar = save_image($_FILES['avatar']);
        if (!$avatar) $errors[] = 'Avatar must be a JPG, PNG, GIF or WebP image.';
    }
    if (!$errors) {
        if ($avatar) delete_upload($user['avatar']);
        user_update_profile((int)$user['id'], $name, $bio, $avatar);
        flash('success', 'Profile updated.');
        redirect('/profile');
    }
}
render('auth/profile', ['title' => 'Your profile', 'user' => $user, 'errors' => $errors]);
