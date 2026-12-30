<?php
http_response_code(404);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => false, 'error' => 'Database initialization is disabled. Use reviewed migrations in a local development database.']);
exit;
