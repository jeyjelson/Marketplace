<?php
if (is_post()) {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon'] ?? '') ?: '📦';

    if ($action === 'create') {
        if ($name === '') {
            flash('error', 'Category name is required.');
        } else {
            category_create($name, $icon);
            audit('admin_category_create', "name=$name");
            flash('success', "Category \"$name\" created.");
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        if ($name !== '' && category_find($id)) {
            category_update($id, $name, $icon);
            audit('admin_category_update', "category #$id name=$name");
            flash('success', 'Category updated.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (!category_delete($id)) {
            flash('error', 'That category still has listings in it — move or delete them first.');
        } else {
            audit('admin_category_delete', "category #$id");
            flash('success', 'Category deleted.');
        }
    }
    redirect('/admin/categories');
}
render('admin/categories', ['title' => 'Manage categories', 'categories' => categories_with_counts()]);
