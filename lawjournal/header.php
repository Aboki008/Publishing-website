
<?php include("message.php");?>

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("db/db_connect.php");

// Fetch edition with error handling and selective querying
$edition_sql = "SELECT * FROM edition ORDER BY id DESC LIMIT 1"; 
$edition_result = $con->query($edition_sql);

// Check if the query was successful
if ($edition_result) {
    // Fetch the latest edition data
    $edition_row = $edition_result->fetch_assoc();
    // Create edition string
    $edition = "vol-" . $edition_row['volume'] . "-" . $edition_row['issue'] . "-" . $edition_row['year'];
} else {
    // Handle query failure
    echo "Error executing query: " . $con->error;
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSULJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="images/logo.png" type="image/png">


    <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <div class="top-nav d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-end">
                <a class="nav-link" href="index.php"><i class="fas fa-university me-1"></i> PSULJ website</a>
                <a class="nav-link" href="#"><i class="fas fa-envelope me-1"></i> Email</a>
                <a class="nav-link" href="#"><i class="fas fa-phone me-1"></i> Call</a>
                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fas fa-home me-1"></i> Login</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Sheridan Logo">
                <span>PLATEAU STATE UNIVERSITY </span><span class="d-none d-md-inline"> | </span><span class="d-none d-md-inline"> LAW JOURNAL</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-icon" href="index.php">
                            <i class="far fa-home"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-icon" href="#journal">
                            <i class="fas fa-book-open"></i>
                            <span>Open Access</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-icon" href="archives.php">
                            <i class="fas fa-archive"></i>
                            <span>Archives</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-icon" href="#aboutus">
                            <i class="fas fa-info-circle"></i>
                            <span>About Us</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-icon" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class="fas fa-user-lock"></i>
                            <span>Login</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>