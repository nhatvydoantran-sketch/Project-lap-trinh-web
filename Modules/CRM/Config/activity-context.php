<?php

$localConfig = __DIR__ . '/activity-context.local.php';

if (is_file($localConfig)) {
    return require $localConfig;
}

// Chưa có ánh xạ được nhóm xác nhận:
// từ chối truy cập theo phạm vi thay vì tự đoán ID.
return [
    'scopes' => [],
    'teams' => [],
];