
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

<?php include("header.php");?>

    <!-- Hero Carousel Section with Enhanced Animations -->
    <section class="hero-carousel">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" style="background-image: url('images/senate.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">PLATEAU STATE UNIVERSITY LAW JOURNAL</h1>
                            <p class="hero-changing-text">Publishing Cutting-Edge Legal Research</p>
                            <button class="btn-get-started" data-bs-toggle="modal" data-bs-target="#exampleModal">Get Started</button>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('images/law_human.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">PROMOTING ACCESS TO LEGAL RESEARCH KNOWLEDGE</h1>
                            <p class="hero-changing-text">Innovative Perspectives on Contemporary Law</p>
                            <button class="btn-get-started" data-bs-toggle="modal" data-bs-target="#exampleModal">View Publications</button>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('images/law.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">JOIN OUR ACADEMIC COMMUNITY</h1>
                            <p class="hero-changing-text">Submit Your Research for Peer Review</p>
                            <button class="btn-get-started" data-bs-toggle="modal" data-bs-target="#exampleModal">Submit Paper</button>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>


    <section class="steps-section">
        <div class="container">
            <h2>How to Publish Your Research</h2>
            <div class="steps-container">
                <div class="step">
                    <div class="step-circle"><i class="fas fa-plus"></i></div>
                    <p class="step-text">Initial Submission</p>
                </div>
                <div class="step">
                    <div class="step-circle"><i class="fas fa-search"></i></div>
                    <p class="step-text">Review Process</p>
                </div>
                <div class="step">
                    <div class="step-circle"><i class="fas fa-user-check"></i></div>
                    <p class="step-text">Review Result</p>
                </div>
                <div class="step">
                    <div class="step-circle"><i class="fas fa-arrow-right"></i></div>
                    <p class="step-text">If Accepted</p>
                </div>
                <div class="step">
                    <div class="step-circle"><i class="fas fa-cloud-upload-alt"></i></div>
                    <p class="step-text">Registration & Final Submission</p>
                </div>
                <div class="step">
                    <div class="step-circle"><i class="fas fa-book-open"></i></div>
                    <p class="step-text">Online Publication</p>
                </div>
            </div>
            <p style="margin-top: 20px; font-size: 0.9rem; color: #777;">Authors submit their manuscripts for review.</p>
        </div>
    </section>

    <section class="publication-categories-section">
        <div class="container">
            <h2>Most Publication Category</h2>
            <div class="categories-grid">
                <div class="category-box">
                    <img src="images/law_const.jpg" alt="Constitutional & Administrative Law" class="category-image">
                    <div class="category-overlay">Constitutional & Administrative Law</div>
                </div>
                <div class="category-box">
                    <img src="images/law_crime.jpg" alt="Criminal Law & Justice" class="category-image">
                    <div class="category-overlay">Criminal Law & Justice</div>
                </div>
                <div class="category-box">
                    <img src="images/law_cooperate.jpg" alt="Corporate & Commercial Law" class="category-image">
                    <div class="category-overlay">Corporate & Commercial Law</div>
                </div>
                <div class="category-box">
                    <img src="images/law_en.jpg" alt="Environmental & Energy Law" class="category-image">
                    <div class="category-overlay">Environmental & Energy Law</div>
                </div>
                <div class="category-box">
                    <img src="images/law_human.jpg" alt="International & Human Rights Law" class="category-image">
                    <div class="category-overlay">International & Human Rights Law</div>
                </div>
                <div class="category-box">
                    <img src="images/law_fam.jpg" alt="Family, Property & Labour Law" class="category-image">
                    <div class="category-overlay">Family, Property & Labour Law</div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-us-section" id="aboutus">
        <div class="container about-us-container ">
            <div class="about-us-content">
                <h2 class="about-us-title">ABOUT US</h2>
                <p class="about-us-text" style="text-align: justify;">The Plateau State University Law Journal is a flagship journal of the Faculty of Law, Plateau State University, Bokkos, Plateau State, Nigeria. This is an open access peer reviewed journal which publishes articles on cutting-edge legal issues and provides a forum for legal scholars to report research findings for policy making through innovative and advanced research.  </p>
                <p class="about-us-text" style="text-align: justify;">All manuscripts are subjected to a double-blind peer review by academics and experts. The Journal, which is both hard (print) and electronic, publishes articles on a wide range of contemporary topics, ranging from the perspectives of national law, comparative law, international law, regional integration, socio-legal to multidisciplinary legal research.</p>
                <a href="#" class="about-us-button">READ MORE</a>
            </div>
            <div class="about-us-image">
                <img src="images/law.jpg" alt="About Us Illustration">
            </div>
        </div>
    </section>


    <section class="our-journals-section" id="journal">
        <div class="container">
            <h2>OUR JOURNALS</h2>
            <div class="journals-grid">


            <?php
            // Database connection check
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Now use a simple query to fetch the data
            $sql = "SELECT * FROM submitted_journal WHERE status='published' AND edition='$edition' ORDER BY edition DESC";
            $run = mysqli_query($con, $sql);

            if ($run && mysqli_num_rows($run) > 0) {
                while ($rows = mysqli_fetch_array($run)) {
                    // Sanitize output to avoid XSS attacks
                    $p_file = htmlspecialchars($rows['p_file']);
                    $authors = htmlspecialchars($rows['authors']);
                    $title = htmlspecialchars($rows['title']);
                    $date = htmlspecialchars($rows['date']);
            ?>



                <div class="journal-card">
                    <img src="images/logo.png" alt="PLASULJ Logo" class="journal-logo">
                    <h3 class="journal-title"> <?php echo $title; ?></h3>
                    <div class="journal-info">
                        <p><i class="fas fa-check"></i> ISSN: 2695-2661</p>
                        <p><i class="fas fa-check"></i> <?php echo $edition; ?></p>
                        <p><i class="fas fa-check"></i> Date: <?php echo $date; ?></p>
                    </div>
                    <div class="journal-buttons">
                        <a href="<?php echo "../published_manuscripts/" . $edition . "/" . $p_file; ?>" class="journal-button">View Journal</a>
                    </div>
                </div>


            <?php
                }
            } else {
                echo '<div class="col-12 text-center text-muted">No published issues found.</div>';
            }

            // Close the database connection
            mysqli_close($con);
            ?>


            </div>
        </div>
    </section>

    <div class="global-impact-section">
    <div class="container">
        <h2>Our Legal Impact</h2>
        <div class="impact-stats-row">
            <div class="impact-stat-box">
                <div class="impact-icon">
                    <i class="fas fa-gavel"></i>
                </div>
                <div class="impact-number">100%</div>
                <div class="impact-title">Peer-Reviewed Content</div>
                <div class="impact-description">All articles undergo rigorous peer review by legal experts to ensure academic excellence</div>
            </div>
            <div class="impact-stat-box">
                <div class="impact-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <div class="impact-number">2+</div>
                <div class="impact-title">Years of Legal Pulications</div>
                <div class="impact-description">Promoting and Unrestricting Access to Legal Knowledge</div>
            </div>
            <div class="impact-stat-box">
                <div class="impact-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="impact-number">500+</div>
                <div class="impact-title">Legal Scholars Engaged</div>
                <div class="impact-description">Network includes judges, professors, and legal practitioners</div>
            </div>
            <div class="impact-stat-box">
                <div class="impact-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="impact-number">30+</div>
                <div class="impact-title">Cited in Court Decisions</div>
                <div class="impact-description">Our research has been referenced in landmark judgments and legal reforms</div>
            </div>
        </div>
    </div>
    </div>



    <?php include("footer.php");?>