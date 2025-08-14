<?php 
include 'adminDashConnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    $userId = intval($_POST['userId']); // Sanitize input

    // 1. Fetch the user's current activation status and referrer ID
    $stmt = $conn->prepare("SELECT activation_status, referrer_id FROM s_users WHERE user_id = ?");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: Unable to prepare statement']);
        exit;
    }
    
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        $stmt->close();
        exit;
    }

    $stmt->bind_result($activation_status, $referrerId);
    $stmt->fetch();
    $stmt->close();

    // 2. Toggle the activation status
    $newStatus = ($activation_status == 1) ? 0 : 1;

    // Update the user's activation status
    $updateStmt = $conn->prepare("UPDATE s_users SET activation_status = ? WHERE user_id = ?");
    if (!$updateStmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: Unable to prepare statement']);
        exit;
    }
    
    $updateStmt->bind_param("ii", $newStatus, $userId);

    if ($updateStmt->execute()) {
        $updateStmt->close();

        // 3. Update referral counts for each level
        $currentReferrer = $referrerId;
        $level = 1;

        while ($currentReferrer && $level <= 3) {
            // Fetch the current referral count for this referrer
            $stmt = $conn->prepare("SELECT referral_count FROM s_users WHERE user_id = ?");
            if (!$stmt) {
                echo json_encode(['status' => 'error', 'message' => 'Database error during referral count fetch']);
                exit;
            }
            $stmt->bind_param("i", $currentReferrer);
            $stmt->execute();
            $stmt->bind_result($referralCountJson);
            $stmt->fetch();
            $stmt->close();

            $referralCounts = json_decode($referralCountJson, true) ?: ['level_1' => 0, 'level_2' => 0, 'level_3' => 0];
            $key = "level_$level";

            if ($newStatus === 1) {
                // Activation: Increment the referral count
                $referralCounts[$key] = isset($referralCounts[$key]) ? $referralCounts[$key] + 1 : 1;
            } else {
                // Deactivation: Decrement the referral count, ensuring it doesn't go below 0
                if (isset($referralCounts[$key]) && $referralCounts[$key] > 0) {
                    $referralCounts[$key]--;
                }
            }

            // Update the referral count in the database
            $updatedReferralCountJson = json_encode($referralCounts);
            $updateStmt = $conn->prepare("UPDATE s_users SET referral_count = ? WHERE user_id = ?");
            if (!$updateStmt) {
                echo json_encode(['status' => 'error', 'message' => 'Database error during referral count update']);
                exit;
            }
            $updateStmt->bind_param("si", $updatedReferralCountJson, $currentReferrer);
            $updateStmt->execute();
            $updateStmt->close();

            // Move to the next referrer
            $stmt = $conn->prepare("SELECT referrer_id FROM s_users WHERE user_id = ?");
            if (!$stmt) {
                echo json_encode(['status' => 'error', 'message' => 'Database error during referrer fetch']);
                exit;
            }
            $stmt->bind_param("i", $currentReferrer);
            $stmt->execute();
            $stmt->bind_result($nextReferrer);
            $stmt->fetch();
            $stmt->close();

            $currentReferrer = $nextReferrer;
            $level++;
        }

        echo json_encode(['status' => 'success', 'newStatus' => $newStatus]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Activation update failed']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>