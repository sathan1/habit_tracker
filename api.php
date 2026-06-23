<?php
require 'db.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

if ($action === 'get_dashboard') {
    $today = date('Y-m-d');
    
    // Get all habits
    $habits = [];
    $result = $conn->query("SELECT * FROM habits ORDER BY created_at ASC");
    while ($row = $result->fetch_assoc()) {
        $habits[] = $row;
    }
    
    // Get logs for the current month
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
    
    $logs = [];
    $stmt = $conn->prepare("SELECT habit_id, log_date, value FROM habit_logs WHERE log_date >= ? AND log_date <= ?");
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        if (!isset($logs[$row['habit_id']])) {
            $logs[$row['habit_id']] = [];
        }
        $logs[$row['habit_id']][$row['log_date']] = $row['value'];
    }
    
    // Calculate streaks for each habit
    foreach ($habits as &$habit) {
        $hid = $habit['id'];
        $habit['logs_this_month'] = $logs[$hid] ?? [];
        
        // Calculate current streak
        $streak = 0;
        $check_date = $today;
        while (true) {
            $stmt = $conn->prepare("SELECT value FROM habit_logs WHERE habit_id = ? AND log_date = ?");
            $stmt->bind_param("is", $hid, $check_date);
            $stmt->execute();
            $s_res = $stmt->get_result();
            if ($s_res->num_rows > 0) {
                $row = $s_res->fetch_assoc();
                if ($habit['type'] == 'boolean' && $row['value'] == '1') {
                    $streak++;
                } else if ($habit['type'] == 'number' && floatval($row['value']) > 0) {
                    $streak++;
                } else {
                    break;
                }
            } else {
                // If it's today and not logged yet, we can check yesterday
                if ($check_date == $today) {
                    // Do nothing, just continue to yesterday
                } else {
                    break;
                }
            }
            $check_date = date('Y-m-d', strtotime($check_date . ' -1 day'));
        }
        $habit['current_streak'] = $streak;
    }
    
    echo json_encode(['status' => 'success', 'data' => $habits]);
    exit;
}

if ($action === 'log_habit') {
    $habit_id = (int)($_POST['habit_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $value = $_POST['value'] ?? '';
    
    if (!$habit_id || !$date) {
        echo json_encode(['status' => 'error', 'message' => 'Missing data']);
        exit;
    }
    
    // Delete existing log if value is empty or 0 (for boolean toggle off)
    if ($value === '' || $value === '0') {
        $stmt = $conn->prepare("DELETE FROM habit_logs WHERE habit_id = ? AND log_date = ?");
        $stmt->bind_param("is", $habit_id, $date);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO habit_logs (habit_id, log_date, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = ?");
        $stmt->bind_param("isss", $habit_id, $date, $value, $value);
        $stmt->execute();
    }
    
    echo json_encode(['status' => 'success']);
    exit;
}

if ($action === 'add_habit') {
    $name = $_POST['name'] ?? '';
    $type = $_POST['type'] ?? 'boolean';
    $color = $_POST['color'] ?? '#4CAF50';
    
    if ($name) {
        $stmt = $conn->prepare("INSERT INTO habits (name, type, color) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $type, $color);
        $stmt->execute();
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Name required']);
    }
    exit;
}

if ($action === 'delete_habit') {
    $habit_id = (int)($_POST['habit_id'] ?? 0);
    if ($habit_id) {
        $stmt = $conn->prepare("DELETE FROM habits WHERE id = ?");
        $stmt->bind_param("i", $habit_id);
        $stmt->execute();
        echo json_encode(['status' => 'success']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>
