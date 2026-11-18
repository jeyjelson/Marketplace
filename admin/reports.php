<?php
if (is_post()) {
    $report = report_find((int)($_POST['report_id'] ?? 0));
    if ($report && $report['status'] === 'open') {
        if (($_POST['action'] ?? '') === 'remove') {
            if ($report['target_type'] === 'listing') {
                listing_delete((int)$report['target_id']);
            } else {
                review_delete((int)$report['target_id']);
            }
            report_set_status((int)$report['id'], 'removed');
            flash('success', 'Content removed.');
        } else {
            report_set_status((int)$report['id'], 'dismissed');
            flash('success', 'Report dismissed.');
        }
    }
    redirect('/admin/reports');
}
render('admin/reports', ['title' => 'Reports', 'reports' => reports_all()]);
