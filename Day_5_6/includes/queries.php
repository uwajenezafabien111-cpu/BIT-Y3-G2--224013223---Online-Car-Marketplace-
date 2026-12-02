<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

/* Day 5 — verify the four tables exist and count rows */
function table_counts(): array {
    $out = [];
    foreach (['students','supervisors','categories','projects'] as $t) {
        $out[$t] = (int)db()->query("SELECT COUNT(*) FROM {$t}")->fetchColumn();
    }
    return $out;
}

/* Day 6 — SELECT + ORDER BY */
function all_categories(): array {
    return db()->query("
        SELECT category_id, category_name, description
        FROM categories
        ORDER BY category_name
    ")->fetchAll();
}

/* Day 6 — INNER JOIN + WHERE + bound parameters */
function filtered_projects(string $search = '', string $status = ''): array {
    $sql = "
        SELECT  p.project_id, p.title, p.description, p.status, p.created_at,
                s.first_name  AS student_first,
                s.last_name   AS student_last,
                s.registration_number,
                sv.first_name AS supervisor_first,
                sv.last_name  AS supervisor_last,
                c.category_name
        FROM projects p
        INNER JOIN students    s  ON s.student_id     = p.student_id
        INNER JOIN supervisors sv ON sv.supervisor_id = p.supervisor_id
        INNER JOIN categories  c  ON c.category_id    = p.category_id
        WHERE 1 = 1
    ";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (p.title LIKE :search OR p.description LIKE :search
                       OR s.first_name LIKE :search OR s.last_name LIKE :search)";
        $params['search'] = "%{$search}%";
    }
    if ($status !== '') {
        $sql .= " AND p.status = :status";
        $params['status'] = $status;
    }

    $sql .= " ORDER BY p.created_at DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/* Day 6 — aggregates without GROUP BY */
function project_stats(): array {
    return db()->query("
        SELECT COUNT(*)                  AS total,
               SUM(status = 'active')    AS active,
               SUM(status = 'completed') AS completed,
               SUM(status = 'pending')   AS pending
        FROM projects
    ")->fetch();
}

/* Day 6 — GROUP BY on category, LEFT JOIN so empty categories still show */
function projects_per_category(): array {
    return db()->query("
        SELECT c.category_name,
               COUNT(p.project_id) AS project_count
        FROM categories c
        LEFT JOIN projects p ON p.category_id = c.category_id
        GROUP BY c.category_id, c.category_name
        ORDER BY project_count DESC, c.category_name
    ")->fetchAll();
}

/* Day 6 — GROUP BY on supervisor */
function projects_per_supervisor(): array {
    return db()->query("
        SELECT sv.supervisor_id,
               sv.first_name, sv.last_name, sv.department, sv.email,
               COUNT(p.project_id) AS project_count
        FROM supervisors sv
        LEFT JOIN projects p ON p.supervisor_id = sv.supervisor_id
        GROUP BY sv.supervisor_id, sv.first_name, sv.last_name, sv.department, sv.email
        ORDER BY project_count DESC, sv.last_name
    ")->fetchAll();
}

/* Day 6 — LEFT JOIN proves a student with 0 projects still appears */
function students_with_project_counts(): array {
    return db()->query("
        SELECT s.student_id, s.registration_number,
               s.first_name, s.last_name, s.email, s.phone,
               COUNT(p.project_id) AS project_count
        FROM students s
        LEFT JOIN projects p ON p.student_id = s.student_id
        GROUP BY s.student_id, s.registration_number, s.first_name, s.last_name, s.email, s.phone
        ORDER BY s.last_name, s.first_name
    ")->fetchAll();
}