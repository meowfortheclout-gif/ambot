<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch($action) {
    case 'submit_response':
        submitResponse();
        break;
    case 'get_responses':
        getResponses();
        break;
    case 'delete_response':
        deleteResponse();
        break;
    case 'test':
        echo json_encode(['status' => 'success', 'message' => 'Database connected']);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

function submitResponse() {
    global $conn;
    
    $name = trim($_POST['name'] ?? '');
    $response_type = trim($_POST['response_type'] ?? '');
    $date_selected = trim($_POST['date'] ?? null);
    $time_selected = trim($_POST['time'] ?? null);
    $location = trim($_POST['location'] ?? null);
    
    if (empty($name) || empty($response_type)) {
        echo json_encode(['error' => 'Name and response type are required']);
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO responses (name, response_type, date_selected, time_selected, location) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
        return;
    }
    
    $stmt->bind_param("sssss", $name, $response_type, $date_selected, $time_selected, $location);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id, 'message' => 'Response saved']);
    } else {
        echo json_encode(['error' => 'Execute failed: ' . $stmt->error]);
    }
    $stmt->close();
}

function getResponses() {
    global $conn;
    $result = $conn->query("SELECT id, name, response_type, date_selected, time_selected, location, created_at FROM responses ORDER BY created_at DESC");
    
    if (!$result) {
        echo json_encode(['error' => 'Query failed: ' . $conn->error]);
        return;
    }
    
    $responses = [];
    while($row = $result->fetch_assoc()) {
        $responses[] = $row;
    }
    
    echo json_encode($responses);
}

function deleteResponse() {
    global $conn;
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['error' => 'Invalid ID']);
        return;
    }
    
    $stmt = $conn->prepare("DELETE FROM responses WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Response deleted']);
    } else {
        echo json_encode(['error' => 'Delete failed: ' . $stmt->error]);
    }
    $stmt->close();
}
?>
