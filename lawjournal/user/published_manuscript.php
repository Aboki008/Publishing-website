<?php include("includes/header.php")?>
<body>
<div class="wrapper">

    <?php include("includes/sidebar.php")?>

    <div class="main">

        <?php include("includes/top_nav.php")?>

        <main class="content px-3 py-4">
            <div class="container-fluid">
                <div class="mb-3">
                    <h2 class="py-3 fw-bold text-center">Published Manuscript</h2>

                    <div class="container py-y px-3 mb-5 w50 shadow rounded">
                        <div class="row">
                            <div class="col-12">
                                <!-- Responsive Table Wrapper -->
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr class="highlight">
                                                <th scope="col">SN</th>
                                                <th scope="col">Manuscript ID</th>
                                                <th scope="col">Title</th>
                                                <th scope="col">Edition</th>
                                                <th scope="col">PDF</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                        </thead>

                                        <?php
                                        if (!$con) {
                                            die("Connection failed: " . mysqli_connect_error());
                                        }

                                        $sql = "SELECT * FROM submitted_journal WHERE user_id='$user_id' ORDER BY id DESC";
                                        $result = $con->query($sql);
                                        $i = 1;

                                        if (mysqli_num_rows($result) == 0) {
                                            echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                                        } else {
                                            while ($rows = mysqli_fetch_array($result)) {
                                                $id = $rows['id'];
                                                $manuscript_id = $rows['manuscript_id'];
                                                $title = $rows['title'];
                                                $edition = $rows['edition'];
                                                $file = $rows['file'];
                                                $status = $rows['status'];
                                                $date = $rows['date'];
                                        ?>
                                                <tbody>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo $manuscript_id; ?></td>
                                                        <td><?php echo $title; ?></td>
                                                        <td><?php echo $edition; ?></td>
                                                        <td><?php echo "<a href='uploads/$file' target='_blank' class='btn btn-primary btn-sm'>View PDF</a>"; ?></td>
                                                        <td><?php echo $date; ?></td>
                                                        <td>
                                                            <button class="btn btn-danger text-light"><?php echo ucfirst($status); ?></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                        <?php
                                            }
                                        }
                                        ?>

                                    </table>
                                </div>
                                <!-- End Responsive Table -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include("includes/footer.php")?>
    </div>
</div>
</body>
