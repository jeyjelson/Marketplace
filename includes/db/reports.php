<?php
function report_create(int $reporterId, string $type, int $targetId, string $reason): void
{
    q('INSERT INTO reports (reporter_id, target_type, target_id, reason) VALUES (?,?,?,?)',
        [$reporterId, $type, $targetId, $reason]);
}

function reports_all(): array
{
    return q_all("SELECT r.*, u.name AS reporter_name,
            CASE r.target_type
                WHEN 'listing' THEN (SELECT title FROM listings WHERE id = r.target_id)
                ELSE (SELECT body FROM reviews WHERE id = r.target_id)
            END AS target_summary
        FROM reports r JOIN users u ON u.id = r.reporter_id
        ORDER BY (r.status = 'open') DESC, r.created_at DESC, r.id DESC");
}

function report_find(int $id): ?array
{
    return q_one('SELECT * FROM reports WHERE id=?', [$id]);
}

function report_set_status(int $id, string $status): void
{
    q('UPDATE reports SET status=? WHERE id=?', [$status, $id]);
}

function reports_open_count(): int
{
    return (int)q_val("SELECT COUNT(*) FROM reports WHERE status='open'");
}
