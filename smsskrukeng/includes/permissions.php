<?php

declare(strict_types=1);

function hasPermission(int $userId, string $moduleCode, string $actionCode): bool
{
    $stmt = db()->prepare(
        'SELECT p.is_allowed
         FROM users u
         JOIN roles r ON r.role_id = u.role_id
         JOIN permissions p ON p.role_id = r.role_id
         JOIN modules m ON m.module_id = p.module_id
         JOIN actions a ON a.action_id = p.action_id
         WHERE u.user_id = :user_id
           AND u.is_active = 1
           AND r.is_active = 1
           AND m.is_active = 1
           AND a.is_active = 1
           AND m.module_code = :module_code
           AND a.action_code = :action_code
         LIMIT 1'
    );
    $stmt->execute([
        'user_id' => $userId,
        'module_code' => $moduleCode,
        'action_code' => $actionCode,
    ]);
    $row = $stmt->fetch();

    return $row !== null && (int) $row['is_allowed'] === 1;
}

function requirePermission(string $moduleCode, string $actionCode): void
{
    $user = requireLogin();
    if (!hasPermission((int) $user['user_id'], $moduleCode, $actionCode)) {
        http_response_code(403);
        exit('Permission denied');
    }
}

function adminPermissionSummary(): array
{
    $stmt = db()->query(
        "SELECT
            m.module_code,
            m.module_name,
            COUNT(a.action_id) AS total_actions,
            SUM(CASE WHEN p.is_allowed = 1 THEN 1 ELSE 0 END) AS allowed_actions
         FROM modules m
         CROSS JOIN actions a
         JOIN roles r ON r.role_code = 'admin'
         LEFT JOIN permissions p
            ON p.role_id = r.role_id
           AND p.module_id = m.module_id
           AND p.action_id = a.action_id
         WHERE m.is_active = 1 AND a.is_active = 1
         GROUP BY m.module_id, m.module_code, m.module_name, m.sort_order
         ORDER BY m.sort_order"
    );

    return $stmt->fetchAll();
}
