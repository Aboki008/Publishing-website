<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("db/db_connect.php");

// Fetch edition with error handling and selective querying
$edition_sql = "SELECT * FROM edition ORDER BY id DESC LIMIT 1"; 
$edition_result = $con->query($edition_sql);

// Check if the query was successful
if ($edition_result) {
    // Fetch all rows from the result set
    while ($edition_row = $edition_result->fetch_assoc()) {
        // Access data in each row with proper array key quotes
        $edition = "vol-" . $edition_row['volume'] . "-" . $edition_row['issue'] . "-" . $edition_row['year'];
    }
} else {
    // Handle query failure
    echo "Error executing query: " . $con->error;
}
?>

<?php include("header.php"); ?>

<style>
    /* Consistent with PLASULJ styling */
    .our-journals-section {
        padding: 60px 0;
        background-color: #f8f9fa;
    }
    
    .our-journals-section h2 {
        color: #1E3D2B;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 40px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .journals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .journal-card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        border-left: 4px solid #1E3D2B;
    }
    
    .journal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    
    .journal-logo {
        width: 100%;
        max-height: 150px;
        object-fit: contain;
        padding: 20px;
        background-color: #f0f4f1;
    }
    
    .journal-title {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.5rem;
        padding: 15px 20px 0;
        margin-bottom: 15px;
    }
    
    .journal-info {
        padding: 0 20px 15px;
    }
    
    .journal-info p {
        color: #5a6d5a;
        margin-bottom: 10px;
        font-size: 0.95rem;
    }
    
    .journal-info i {
        color: #1E3D2B;
        margin-right: 8px;
    }
    
    .journal-buttons {
        padding: 15px 20px;
        background-color: #f0f4f1;
        text-align: center;
    }
    
    .journal-button {
        display: inline-block;
        background-color: #1E3D2B;
        color: white;
        padding: 8px 20px;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    
    .journal-button:hover {
        background-color: #0F1F15;
        color: white;
    }
    
    .no-issues {
        grid-column: 1 / -1;
        text-align: center;
        color: #5a6d5a;
        font-size: 1.1rem;
        padding: 30px;
    }
    
    @media (max-width: 768px) {
        .journals-grid {
            grid-template-columns: 1fr;
        }
        
        .our-journals-section h2 {
            font-size: 2rem;
        }
    }
</style>

<section class="our-journals-section">
    <div class="container">
        <h2>OUR JOURNALS</h2>
        <div class="journals-grid">
            <?php
            // Database connection check
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Corrected SQL query
            $sql = "SELECT MAX(id) as id, edition, MAX(date) as date 
                    FROM submitted_journal 
                    WHERE status='published' 
                    GROUP BY edition 
                    ORDER BY edition DESC";
            $run = mysqli_query($con, $sql);

            if ($run && mysqli_num_rows($run) > 0) {
                while ($rows = mysqli_fetch_array($run)) {
                    $id = htmlspecialchars($rows['id']);
                    $edition = htmlspecialchars($rows['edition']);
                    $date = htmlspecialchars($rows['date']);
                    $formatted_date = date('F Y', strtotime($date));
            ?>
                    <div class="journal-card">
                        <img src="images/logo.png" alt="PLASULJ Logo" class="journal-logo">
                        <h1 class="journal-title text-center"><?php echo $edition; ?></h1>
                        <div class="journal-info">
                            <p><i class="fas fa-check"></i> ISSN: 2695-2661 (Print)</p>
                            <p><i class="fas fa-check"></i> Published: <?php echo $formatted_date; ?></p>
                        </div>
                        <div class="journal-buttons">
                            <a href="view_issues.php?edition=<?php echo urlencode($edition); ?>" class="journal-button">View Issues</a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<div class="no-issues"><i class="fas fa-info-circle"></i> No published issues found.</div>';
            }

            // Close the database connection
            mysqli_close($con);
            ?>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>