<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/conn.php';

function db_prepare_execute($sql, $params = [])
{
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    if (!empty($params)) {
        $types = '';
        $bind_values = [];
        foreach ($params as $p) {
            if (is_int($p)) $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else $types .= 's';
            $bind_values[] = $p;
        }
        // bind_param requires references
        $refs = [];
        foreach ($bind_values as $k => $v) $refs[$k] = &$bind_values[$k];
        array_unshift($refs, $types);
        call_user_func_array([$stmt, 'bind_param'], $refs);
    }
    $exec = mysqli_stmt_execute($stmt);
    if (!$exec) return false;
    return $stmt;
}

function fetch_all_assoc($stmt)
{
    // prefer get_result when available
    if (method_exists($stmt, 'get_result')) {
        $res = $stmt->get_result();
        if ($res !== false) return $res->fetch_all(MYSQLI_ASSOC);
    }
    $meta = mysqli_stmt_result_metadata($stmt);
    if (!$meta) return [];
    $fields = [];
    $row = [];
    $out = [];
    while ($field = mysqli_fetch_field($meta)) {
        $fields[] = &$row[$field->name];
    }
    call_user_func_array([$stmt, 'bind_result'], $fields);
    while (mysqli_stmt_fetch($stmt)) {
        $r = [];
        foreach ($row as $k => $v) $r[$k] = $v;
        $out[] = $r;
    }
    mysqli_free_result($meta);
    return $out;
}

function redirect($path)
{
    header("Location: $path");
    exit;
}

function flash_set($key, $msg)
{
    if (!isset($_SESSION['_flash'])) $_SESSION['_flash'] = [];
    $_SESSION['_flash'][$key] = $msg;
}

function flash_get($key)
{
    if (!isset($_SESSION['_flash'])) return null;
    $val = isset($_SESSION['_flash'][$key]) ? $_SESSION['_flash'][$key] : null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function set_old($data)
{
    $_SESSION['_old'] = $data;
}

function old($field, $default = '')
{
    if (isset($_SESSION['_old']) && isset($_SESSION['_old'][$field])) return $_SESSION['_old'][$field];
    return $default;
}

function sanitize($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function validate_required($data, $fields)
{
    $errors = [];
    foreach ($fields as $f) {
        if (!isset($data[$f]) || (is_string($data[$f]) && trim($data[$f]) === '')) {
            $errors[$f] = 'This field is required';
        }
    }
    return $errors;
}

function paginate($baseSql, $params = [], $page = 1, $perPage = 10)
{
    global $conn;
    $page = max(1, (int)$page);
    // try to build count query
    $countSql = preg_replace('/SELECT\s+.*?\s+FROM\s+/is', 'SELECT COUNT(*) AS cnt FROM ', $baseSql, 1);
    $countStmt = db_prepare_execute($countSql, $params);
    $total = 0;
    if ($countStmt) {
        $res = fetch_all_assoc($countStmt);
        if (isset($res[0]['cnt'])) $total = (int)$res[0]['cnt'];
    }
    $pages = (int)ceil($total / $perPage);
    $offset = ($page - 1) * $perPage;
    $pagedSql = $baseSql . " LIMIT $perPage OFFSET $offset";
    $stmt = db_prepare_execute($pagedSql, $params);
    $rows = $stmt ? fetch_all_assoc($stmt) : [];
    return [
        'rows' => $rows,
        'total' => $total,
        'pages' => $pages,
        'offset' => $offset,
        'perPage' => $perPage,
        'currentPage' => $page
    ];
}

function csrf_token()
{
    if (!isset($_SESSION['_csrf_token'])) $_SESSION['_csrf_token'] = bin2hex(random_bytes(16));
    return $_SESSION['_csrf_token'];
}

function csrf_verify($token)
{
    if (!isset($_SESSION['_csrf_token'])) return false;
    return hash_equals($_SESSION['_csrf_token'], $token);
}

function upload_file($fileField, $destDir, $allowedMime = [], $maxSize = 2097152)
{
    if (!isset($_FILES[$fileField])) return [false, 'No file uploaded'];
    $f = $_FILES[$fileField];
    if ($f['error'] !== UPLOAD_ERR_OK) return [false, 'Upload error: ' . $f['error']];
    if ($f['size'] > $maxSize) return [false, 'File too large'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);
    if (!empty($allowedMime) && !in_array($mime, $allowedMime)) return [false, 'Invalid file type'];
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $name = bin2hex(random_bytes(8)) . ($ext ? '.' . $ext : '');
    $dest = rtrim($destDir, '/') . '/' . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) return [false, 'Failed to move uploaded file'];
    return [true, $dest];
}

function log_error($msg)
{
    $path = __DIR__ . '/error.log';
    $time = date('Y-m-d H:i:s');
    file_put_contents($path, "[$time] " . $msg . PHP_EOL, FILE_APPEND);
}
