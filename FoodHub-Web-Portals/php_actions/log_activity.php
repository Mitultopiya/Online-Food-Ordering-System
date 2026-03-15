<?php
// Ensure this function is only declared once
if (!function_exists('log_activity')) {
    /**
     * Logs an action performed by a user into the activity_log table.
     *
     * @param mysqli $conn The database connection object.
     * @param int $userId The ID of the user performing the action.
     * @param string $actionType A category for the action (e.g., "Restaurant Management").
     * @param string $actionDescription A detailed description of the action.
     * @return bool True on success, false on failure.
     */
    function log_activity($conn, $userId, $actionType, $actionDescription)
    {
        // Use a prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action_type, action_description) VALUES (?, ?, ?)");

        // Check if the statement was prepared successfully
        if ($stmt === false) {
            // Optional: Log error to a file for debugging
            // error_log("Failed to prepare statement: " . $conn->error);
            return false;
        }

        // Bind parameters: 'iss' means integer, string, string
        $stmt->bind_param("iss", $userId, $actionType, $actionDescription);

        // Execute the statement and return the result
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
}
?>