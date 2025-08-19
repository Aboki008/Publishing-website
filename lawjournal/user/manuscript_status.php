<?php include("includes/header.php"); ?>

<body>
<div class="wrapper">
    <?php include("includes/sidebar.php"); ?>

    <div class="main">
        <?php include("includes/top_nav.php"); ?>

        <main class="content px-3 py-4">
            <div class="container-fluid">
                <div class="mb-3">
                    <h4 class="py-3 fw-bold text-center">Manuscript Details</h4>

                    <?php
                    if (!$con) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    if (isset($_GET['doc_id'])) {
                        $doc_id = $_GET['doc_id'];
                        $sql = "SELECT * FROM submitted_journal WHERE manuscript_id='$doc_id' ORDER BY id DESC";
                        $result = $con->query($sql);

                        if ($result->num_rows > 0) {
                            while ($rows = mysqli_fetch_array($result)) {
                                $id = $rows['id'];
                                $manuscript_id = $rows['manuscript_id'];
                                $title = $rows['title'];
                                $authors = $rows['authors'];
                                $email = $rows['email'];
                                $phone = $rows['phone'];
                                $a_comment = $rows['a_comment'];
                                $file = $rows['file'];
                                $status = $rows['status'];
                                $date = $rows['date'];
                                $edition = $rows['edition']; // Assuming you have edition column
                                ?>
                                <form action="../auth/auth.php" method="POST">
                                    <div class="container py-4 mb-5 w50 shadow rounded">
                                        <div class="row py-2 px-3">
                                            <div class="col-12">
                                                <p>Manuscript Title: <span><?php echo $title; ?></span></p>
                                            </div>
                                            <div class="col-12">
                                                <p>Authors: <span><?php echo $authors; ?></span></p>
                                            </div>
                                            <div class="col-md-4">
                                                <p>Email: <span><?php echo $email; ?></span></p>
                                            </div>
                                            <div class="col-md-4">
                                                <p>Phone: <span><?php echo $phone; ?></span></p>
                                            </div>
                                            <div class="col-md-4">
                                                <p>Status: <span><?php echo $status; ?></span></p>
                                            </div>
                                            <div class="col-8">
                                                <p>Manuscript ID: <span><?php echo $manuscript_id; ?></span></p>
                                            </div>
                                            <div class="col-4">
                                                <?php
                                                if ($status == 'published') {
                                                    $file_path = "../published_manuscripts/" . $edition . "/" . $file;
                                                    if (file_exists($file_path)) {
                                                        echo "<a href='$file_path' target='_blank' class='btn btn-sm btn-success'>PDF File</a>";
                                                    } else {
                                                        echo "<span class='text-danger'>File not found!</span>";
                                                    }
                                                } else {
                                                    $file_path = "../submitted_manuscripts/" . $file;
                                                    if (file_exists($file_path)) {
                                                        echo "<a href='$file_path' target='_blank' class='btn btn-sm btn-secondary'>PDF File</a>";
                                                    } else {
                                                        echo "<span class='text-danger'>File not found!</span>";
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <div class="col-md-6">
                                                <p>Comment:</p>
                                                <textarea class="form-control" disabled><?php echo $a_comment; ?></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <p>Reply Comment:</p>
                                                <textarea name="comment" class="form-control"></textarea>
                                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                                <button class="btn btn-success mt-4" name="comment_btn">Send Comment</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <?php
                            }
                        } else {
                            echo "<p class='text-center'>No records found</p>";
                        }
                    } else {
                        echo "<p class='text-center text-danger'>Invalid Request</p>";
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include("includes/footer.php"); ?>
