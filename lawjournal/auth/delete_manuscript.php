<?php
// Include the database connection
include("../db/db_connect.php"); // Replace with your actual database connection file

// Check if the document ID is provided in the query string
if (isset($_GET['doc_id'])) {
    // Get the document ID
    $doc_id = mysqli_real_escape_string($con, $_GET['doc_id']);

    // Check if the manuscript exists in the database
    $check_sql = "SELECT * FROM submitted_journal WHERE manuscript_id = '$doc_id'";
    $check_result = mysqli_query($con, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Delete the manuscript
        $delete_sql = "DELETE FROM submitted_journal WHERE manuscript_id = '$doc_id'";

        if (mysqli_query($con, $delete_sql)) {
            // Success: Redirect back with a success message
            $_SESSION['message'] = "Manuscript deleted successfully.";
            $_SESSION['message'] = "success";
        } else {
            // Failure: Redirect back with an error message
            $_SESSION['failed_message'] = "Failed to delete manuscript: " . mysqli_error($con);
            $_SESSION['failed_message'] = "danger";
        }
    } else {
        // Manuscript not found
        $_SESSION['failed_message'] = "Manuscript not found.";
        $_SESSION['failed_message'] = "warning";
    }
} else {
    // No document ID provided
    $_SESSION['failed_message'] = "No manuscript ID provided.";
    $_SESSION['failed_message'] = "danger";
}

// Redirect back to the main page
header('Location: ../admin/index.php');
exit();
?>
