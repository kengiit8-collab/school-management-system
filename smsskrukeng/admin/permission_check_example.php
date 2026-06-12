<?php

/**
 * Example permission checker for SMSS Krukeng.
 *
 * This file is intentionally small and framework-free so it can be moved into
 * the real PHP project later.
 */

function hasPermission(PDO $pdo, int $userId, string $moduleCode, string $actionCode): bool
{
    $sql = "
        SELECT p.is_allowed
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
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'user_id' => $userId,
        'module_code' => $moduleCode,
        'action_code' => $actionCode,
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result !== false && (int) $result['is_allowed'] === 1;
}

// Example:
// if (hasPermission($pdo, 1, 'student_basic', 'update')) {
//     echo 'Admin can update student basic data.';
// }

