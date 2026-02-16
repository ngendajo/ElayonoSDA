<?php
// /api/status_counts.php
header('Content-Type: application/json');
require 'includes/db.php'; 

// Table name
$table = "users"; // Change if needed

// 1️⃣ Count by status
$sqlStatus = "SELECT status, COUNT(*) AS cnt FROM $table GROUP BY status ORDER BY status";
$result = $conn->query($sqlStatus);

$statuses = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $statuses[] = [
        "label" => $row["status"] ?? "Unknown",
        "count" => (int)$row["cnt"]
    ];
    $total += (int)$row["cnt"];
}

// 2️⃣ Elders
$sqlElders = "SELECT COUNT(*) AS c FROM $table WHERE is_elder='yes'";
$elders = $conn->query($sqlElders)->fetch_assoc()["c"];

$sqlNonElders = "SELECT COUNT(*) AS c FROM $table WHERE is_elder='no'";
$nonElders = $conn->query($sqlNonElders)->fetch_assoc()["c"];

// 3️⃣ User types
$sqlTypes = "SELECT user_type, COUNT(*) AS cnt FROM $table GROUP BY user_type ORDER BY user_type";
$resTypes = $conn->query($sqlTypes);
$user_types = [];
while ($row = $resTypes->fetch_assoc()) {
    $user_types[] = $row;
}

// Response
echo json_encode([
    "total" => $total,
    "statuses" => $statuses,
    "user_types" => $user_types,
    "extra" => [
        "elders" => (int)$elders,
        "non_elders" => (int)$nonElders
    ]
]);
?>
