<?php
// Include database connection
include '../pages/connection.php';

// Include session manager to check if user is logged in
include '../pages/session_manager.php';

// Initialize response array
$response = [
    'success' => false,
    'message' => 'Invalid request'
];

// Check if user is logged in
if (!isLoggedIn()) {
    $response['message'] = 'You must be logged in to perform this action';
    echo json_encode($response);
    exit;
}

// Get current user ID
$user_id = getCurrentUserId();

// Check if action and program_id are set
if (isset($_POST['action']) && isset($_POST['program_id'])) {
    $action = $_POST['action'];
    $program_id = (int)$_POST['program_id'];
    
    // Validate program_id
    $programSql = "SELECT * FROM green_programs WHERE program_id = ?";
    $stmt = $conn->prepare($programSql);
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $programResult = $stmt->get_result();
    
    if ($programResult->num_rows === 0) {
        $response['message'] = 'Program not found';
        echo json_encode($response);
        exit;
    }
    
    $programData = $programResult->fetch_assoc();
    
    // Handle register action
    if ($action === 'register') {
        // Check if user is already registered
        $checkSql = "SELECT * FROM user_program_participation WHERE user_id = ? AND program_id = ?";
        $stmt = $conn->prepare($checkSql);
        $stmt->bind_param("ii", $user_id, $program_id);
        $stmt->execute();
        $checkResult = $stmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $response['message'] = 'You are already registered for this program';
            echo json_encode($response);
            exit;
        }
        
        // Register user for the program
        $registerSql = "INSERT INTO user_program_participation (user_id, program_id) VALUES (?, ?)";
        $stmt = $conn->prepare($registerSql);
        $stmt->bind_param("ii", $user_id, $program_id);
        
        if ($stmt->execute()) {
            // Update user's eco_xp
            $ecoXP = $programData['program_xp'];
            $updateXpSql = "UPDATE user_profile SET eco_xp = eco_xp + ? WHERE user_id = ?";
            $stmt = $conn->prepare($updateXpSql);
            $stmt->bind_param("ii", $ecoXP, $user_id);
            $stmt->execute();
            
            $response['success'] = true;
            $response['message'] = 'Successfully registered for the program';
        } else {
            $response['message'] = 'Failed to register for the program: ' . $conn->error;
        }
    } 
    // Handle unregister action
    else if ($action === 'unregister') {
        // Check if user is registered
        $checkSql = "SELECT * FROM user_program_participation WHERE user_id = ? AND program_id = ?";
        $stmt = $conn->prepare($checkSql);
        $stmt->bind_param("ii", $user_id, $program_id);
        $stmt->execute();
        $checkResult = $stmt->get_result();
        
        if ($checkResult->num_rows === 0) {
            $response['message'] = 'You are not registered for this program';
            echo json_encode($response);
            exit;
        }
        
        // Unregister user from the program
        $unregisterSql = "DELETE FROM user_program_participation WHERE user_id = ? AND program_id = ?";
        $stmt = $conn->prepare($unregisterSql);
        $stmt->bind_param("ii", $user_id, $program_id);
        
        if ($stmt->execute()) {
            // Deduct user's eco_xp
            $ecoXP = $programData['program_xp'];
            $updateXpSql = "UPDATE user_profile SET eco_xp = GREATEST(0, eco_xp - ?) WHERE user_id = ?";
            $stmt = $conn->prepare($updateXpSql);
            $stmt->bind_param("ii", $ecoXP, $user_id);
            $stmt->execute();
            
            $response['success'] = true;
            $response['message'] = 'Successfully unregistered from the program';
        } else {
            $response['message'] = 'Failed to unregister from the program: ' . $conn->error;
        }
    } else {
        $response['message'] = 'Invalid action';
    }
} else {
    $response['message'] = 'Missing required parameters';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
Update on 2025-01-14 16:48:08
Update on 2025-01-29 07:26:33
