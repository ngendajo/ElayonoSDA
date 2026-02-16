<?php
// users_api.php
session_start();
require 'includes/db.php';
header('Content-Type: application/json; charset=utf-8');

// Inputs
$page      = max(1, (int)($_GET['page'] ?? 1));
$per_page  = min(100, max(1, (int)($_GET['per_page'] ?? 50)));
$q         = trim($_GET['q'] ?? '');
$status    = trim($_GET['status'] ?? '');
$user_type = trim($_GET['user_type'] ?? '');
$sort_by   = $_GET['sort_by'] ?? 'names';
$sort_dir  = strtolower($_GET['sort_dir'] ?? 'asc');

// Allowlist fields
$sortable = ['names','username','email','phone','status','user_type','year','is_elder','date'];
if (!in_array($sort_by, $sortable, true)) $sort_by = 'names';
$sort_dir = $sort_dir === 'desc' ? 'DESC' : 'ASC';

// WHERE
$where = [];
$params = [];
$types  = '';

if ($q !== '') {
  $where[] = "(names LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR leader LIKE ?)";
  $like = "%{$q}%";
  array_push($params, $like,$like,$like,$like,$like);
  $types .= 'sssss';
}
if ($status !== '') {
  $where[] = "status = ?";
  $params[] = $status;
  $types   .= 's';
}
if ($user_type !== '') {
  $where[] = "user_type = ?";
  $params[] = $user_type;
  $types   .= 's';
}
$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// COUNT
$sql_count = "SELECT COUNT(*) AS total FROM users $where_sql";
$stmt = $conn->prepare($sql_count);
if ($types !== '') $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
$stmt->close();

// DATA
$offset = ($page - 1) * $per_page;
$sql = "SELECT id, names, igihande, username, email, phone, leader, is_elder, user_type, status, year, details, date, description, profile_image
        FROM users
        $where_sql
        ORDER BY $sort_by $sort_dir
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$types2 = $types . 'ii';
$params2 = $params;
$params2[] = $per_page;
$params2[] = $offset;
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;

echo json_encode([
  'page' => $page,
  'per_page' => $per_page,
  'total' => $total,
  'has_more' => ($offset + $per_page) < $total,
  'data' => $rows
], JSON_UNESCAPED_UNICODE);
