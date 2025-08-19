<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("db/db_connect.php");

// Validate and sanitize the edition_id parameter
$edition_id = isset($_GET['edition']) ? mysqli_real_escape_string($con, $_GET['edition']) : '';
if (empty($edition_id)) {
    die("Invalid edition parameter");
}

?>

<?php include("header.php"); ?>

<style>
    /* Consistent with PLASULJ styling */
    .our-journals-section {
        padding: 60px 0;
        background-color: #f8f9fa;
        min-height: 50vh;
    }
    
    .our-journals-section h2 {
        color: #1E3D2B;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 40px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .journals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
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
        display: flex;
        flex-direction: column;
    }
    
    .journal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    
    .journal-logo {
        width: 100%;
        height: 120px;
        object-fit: contain;
        padding: 20px;
        background-color: #f0f4f1;
    }
    
    .journal-content {
        padding: 20px;
        flex-grow: 1;
    }
    
    .journal-title {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 10px;
        line-height: 1.4;
    }
    
    .journal-authors {
        color: #5a6d5a;
        font-size: 0.95rem;
        margin-bottom: 15px;
        font-style: italic;
    }
    
    .journal-info {
        margin-top: 15px;
    }
    
    .journal-info p {
        color: #5a6d5a;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .journal-info i {
        color: #1E3D2B;
        margin-right: 8px;
        width: 16px;
        text-align: center;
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
        font-size: 0.9rem;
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
            font-size: 1.6rem;
        }
    }
</style>

<section class="our-journals-section">
    <div class="container">
        <h2>ARTICLES FROM <?php echo htmlspecialchars($edition_id); ?></h2>
        <div class="journals-grid">
            <?php
            // Database connection check
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Prepared statement for security
            $sql = "SELECT * FROM submitted_journal WHERE status='published' AND edition=?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "s", $edition_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Sanitize output
                    $p_file = htmlspecialchars($row['p_file']);
                    $authors = htmlspecialchars($row['authors']);
                    $title = htmlspecialchars($row['title']);
                    $date = htmlspecialchars($row['date']);
                    $formatted_date = date('F j, Y', strtotime($date));
                    
                    // Build file path securely
                    $file_path = "published_manuscripts/" . rawurlencode($edition_id) . "/" . rawurlencode($p_file);
            ?>
                <div class="journal-card">
                    <img src="images/logo.png" alt="PLASULJ Logo" class="journal-logo">
                    <div class="journal-content">
                        <h3 class="journal-title"><?php echo $title; ?></h3>
                        <div class="journal-authors">By <?php echo $authors; ?></div>
                        <div class="journal-info">
                            <p><i class="fas fa-check"></i> ISSN: 2695-2661 (Print)</p>
                            <p><i class="fas fa-calendar-alt"></i> Published: <?php echo $formatted_date; ?></p>
                            <p><i class="fas fa-book"></i> Edition: <?php echo htmlspecialchars($edition_id); ?></p>
                        </div>
                    </div>
                    <div class="journal-buttons">
                        <a href="<?php echo $file_path; ?>" class="journal-button" target="_blank">View Article</a>
                    </div>
                </div>
            <?php
                }
            } else {
                echo '<div class="no-issues"><i class="fas fa-info-circle"></i> No published articles found for this edition.</div>';
            }

            // Close the database connection
            mysqli_stmt_close($stmt);
            mysqli_close($con);
            ?>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>