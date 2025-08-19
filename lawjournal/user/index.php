<?php include("includes/header.php")?>

<body>
<div class="wrapper">

    <?php include("includes/sidebar.php")?>

    <div class="main">

        <?php include("includes/top_nav.php")?>

        <main class="content px-3 py-4">
            <div class="container-fluid">
                <div class="mb-3">
                    <h3 class="fw-bold fs-4 mb-3">Welcome <?= $_SESSION['auth_user']['fname']; ?></h3>

                    <?php include('../message.php'); ?>

                    <div class="row">
                        <?php
                        if (!$con) {
                            die("Connection failed: " . mysqli_connect_error());
                        }

                        $user_id = $_SESSION['auth_user']['id']; // User session ID

                        // Fetch submitted manuscripts
                        $submitted = mysqli_num_rows(mysqli_query($con, "SELECT * FROM submitted_journal WHERE user_id='$user_id'"));
                        $rejected = mysqli_num_rows(mysqli_query($con, "SELECT * FROM submitted_journal WHERE user_id='$user_id' AND status='rejected'"));
                        $pending = mysqli_num_rows(mysqli_query($con, "SELECT * FROM submitted_journal WHERE user_id='$user_id' AND status='processing'"));
                        $published = mysqli_num_rows(mysqli_query($con, "SELECT * FROM submitted_journal WHERE user_id='$user_id' AND status='published'"));
                        ?>

                        <div class="col-12 col-md-3">
                            <div class="card border-0 shadow">
                                <div class="card-body py-4">
                                    <h5 class="mb-2 fw-bold">Submitted Manuscript</h5>
                                    <p class="mb-2 fw-bold"><?php echo $submitted; ?></p>
                                    <span class="fw-bold">Total</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="card border-0 shadow">
                                <div class="card-body py-4">
                                    <h5 class="mb-2 fw-bold">Rejected Manuscript</h5>
                                    <p class="mb-2 fw-bold"><?php echo $rejected; ?></p>
                                    <span class="fw-bold">Total</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="card border-0 shadow">
                                <div class="card-body py-4">
                                    <h5 class="mb-2 fw-bold">Pending Manuscript</h5>
                                    <p class="mb-2 fw-bold"><?php echo $pending; ?></p>
                                    <span class="fw-bold">Total</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="card border-0 shadow">
                                <div class="card-body py-4">
                                    <h5 class="mb-2 fw-bold">Published Manuscript</h5>
                                    <p class="mb-2 fw-bold"><?php echo $published; ?></p>
                                    <span class="fw-bold">Total</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container py-y px-3 mb-5 w50 shadow rounded">
                        <h3 class="fw-bold text-center mt-3 fs-4 py-3">Submitted Manuscript</h3>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr class="highlight">
                                                <th>SN</th>
                                                <th>Manuscript ID</th>
                                                <th>Title</th>
                                                <th>Email</th>
                                                <th>Status</th>
                                                <th>File</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $sql = "SELECT * FROM submitted_journal WHERE user_id='$user_id' ORDER BY id DESC";
                                            $result = $con->query($sql);
                                            $i = 1;

                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo $row['manuscript_id']; ?></td>
                                                        <td><?php echo $row['title']; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td>
                                                            <?php if ($row['status'] == 'processing') { ?>
                                                                <span class="badge bg-warning">Processing</span>
                                                            <?php } elseif ($row['status'] == 'editorial_check') { ?>
                                                                <span class="badge bg-primary">Editorial Check</span>
                                                            <?php } elseif ($row['status'] == 'accepted') { ?>
                                                                <span class="badge bg-info">Accepted</span>
                                                            <?php } elseif ($row['status'] == 'rejected') { ?>
                                                                <span class="badge bg-danger">Rejected</span>
                                                            <?php } elseif ($row['status'] == 'published') { ?>
                                                                <span class="badge bg-success">Published</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td><a href="uploads/<?php echo $row['file']; ?>" target="_blank" class="btn btn-sm btn-secondary">Download</a></td>
                                                        <td><?php echo $row['date']; ?></td>
                                                        <td>
                                                            <a href="manuscript_status.php?doc_id=<?php echo $row['manuscript_id']; ?>" class="btn btn-sm btn-danger">View</a>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='8' class='text-center'>No records found</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <?php include("includes/footer.php") ?>
    </div>
</div>
</body>
