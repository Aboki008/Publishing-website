<?php
// Include the database connection
include("../db/db_connect.php"); // Replace with your actual database connection file

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $manuscript_id = $_POST['manuscript_id'];
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $comment = mysqli_real_escape_string($con, $_POST['a_comment']);

    // Validate that required fields are not empty
    if (empty($manuscript_id) || empty($title) || empty($email) || empty($status)) {
        // Redirect back with an error message
        $_SESSION['message'] = "All fields are required.";
        $_SESSION['failed_message'] = "danger";
        header('Location: ../admin/index.php');
        exit();
    }

    // Update the manuscript in the database
    $sql = "UPDATE submitted_journal 
            SET title = '$title', 
                email = '$email', 
                status = '$status', 
                comment = '$comment' 
            WHERE manuscript_id = '$manuscript_id'";

    if (mysqli_query($con, $sql)) {
        // Success: Redirect back with a success message
        $_SESSION['message'] = "Manuscript updated successfully.";
        $_SESSION['message'] = "success";
    } else {
        // Failure: Redirect back with an error message
        $_SESSION['failed_message'] = "Failed to update manuscript: " . mysqli_error($con);
        $_SESSION['failed_message'] = "danger";
    }

    // Redirect back to the main page
    header('Location: ../admin/index.php');
    exit();
} else {
    // Invalid request method: Redirect back
    $_SESSION['failed_message'] = "Invalid request.";
    $_SESSION['failed_message'] = "danger";
    header('Location: index.php');
    exit();
}
?>
