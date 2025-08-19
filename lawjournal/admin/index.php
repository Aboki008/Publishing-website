<?php include("includes/header.php")?>



<body>
    <div class="wrapper">

    <?php include("includes/sidebar.php")?>

            
    <div class="main">


    <?php include("includes/top_nav.php")?>

    <?php include('../message.php');?>
  
        <main class="content px-3 py-4">
          <div class="container-fluid">
            <div class="mb-3">
              <h3 class="fw-bold fs-4 mb-3">Welcome Admin</h3>
              <div class="row">
                <div class="col-12 col-md-4">
                  <div class="card border-0">
                    <div class="card-body py-4">
                      <h5 class="mb-2 fw-bold">
                        Submited Journals
                      </h5>
                      <p class="mb-2 fw-bold">5</p>
                      <div class="mb-0">
                        <span class="badge text-success me-2">+9.0%</span>
                        <span class="fw-bold">
                          April
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="card border-0">
                    <div class="card-body py-4">
                      <h5 class="mb-2 fw-bold">
                        Submited Journals
                      </h5>
                      <p class="mb-2 fw-bold">5</p>
                      <div class="mb-0">
                        <span class="badge text-success me-2">+9.0%</span>
                        <span class="fw-bold">
                          April
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="card border-0">
                    <div class="card-body py-4">
                      <h5 class="mb-2 fw-bold">
                        Submited Journals
                      </h5>
                      <p class="mb-2 fw-bold">5</p>
                      <div class="mb-0">
                        <span class="badge text-success me-2">+9.0%</span>
                        <span class="fw-bold">
                          April
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>



<div class="mb-3">
  <h3 class="py-3 fw-bold text-center">Submitted Manuscript</h3>

  <div class="container py-y px-3 mb-5 w50 shadow rounded">
    <div class="row">
      <div class="col-12">
        <!-- Add table-responsive to make the table scrollable on smaller screens -->
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr class="highlight">
                <th scope="col">SN</th>
                <th scope="col">Manuscript ID</th>
                <th scope="col">Title</th>
                <th scope="col">Email</th>
                <th scope="col">Status</th>
                <th scope="col">File</th>
                <th scope="col">Date</th>
                <th scope="col">Action</th>
              </tr>
            </thead>

            <?php
            // Check database connection
            if (!$con) {
              die("Connection failed: " . mysqli_connect_error());
            }

            $sql = "SELECT * FROM submitted_journal ORDER BY id DESC";
            $result = $con->query($sql);
            $i = 1;

            if (!$result) {
              echo "No records found";
            }

            while ($rows = mysqli_fetch_array($result)) {
              $id = $rows['id'];
              $manuscript_id = $rows['manuscript_id'];
              $title = $rows['title'];
              $email = $rows['email'];
              $file = $rows['file'];
              $status = $rows['status'];
              $date = $rows['date'];
            ?>

            <tbody>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $manuscript_id; ?></td>
                <td><?php echo $title; ?></td>
                <td><?php echo $email; ?></td>
                <td>
                  <?php
                  if ($status == 'processing') {
                    echo "<button type='button' class='btn text-white btn-warning btn-sm' disabled>Processing</button>";
                  } else if ($status == 'editorial_check') {
                    echo "<button type='button' class='btn text-white btn-primary btn-sm' disabled>Editorial Check</button>";
                  } else if ($status == 'accepted') {
                    echo "<button type='button' class='btn text-white btn-info btn-sm' disabled>Accepted</button>";
                  } else if ($status == 'rejected') {
                    echo "<button type='button' class='btn text-white btn-danger btn-sm' disabled>Rejected</button>";
                  } else if ($status == 'published') {
                    echo "<button type='button' class='btn text-white btn-success btn-sm' disabled>Published</button>";
                  } else {
                    echo "error";
                  }
                  ?>
                </td>

                <td><?php echo $file; ?></td>
                <td><?php echo $date; ?></td>
                <td>
                <a href="manuscript_status.php?doc_id=<?php echo $manuscript_id; ?>" class="btn btn-success text-light btn-sm">View</a>
                <a href="#" class="btn btn-warning text-light btn-sm" data-bs-toggle="modal" data-bs-target="#editModal"
                  data-manuscript-id="<?php echo $manuscript_id; ?>"
                  data-title="<?php echo $title; ?>"
                  data-email="<?php echo $email; ?>"
                  data-status="<?php echo $status; ?>">
                  Edit
                </a>
                  <a href="../auth/delete_manuscript.php?doc_id=<?php echo $manuscript_id; ?>" class="btn btn-danger text-light btn-sm" onclick="return confirm('Are you sure you want to delete this manuscript?')">Delete</a>
                </td>
              </tr>
            </tbody>

            <?php } ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>



            </div>
          </div>
        </main>



<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../auth/update_manuscript.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Manuscript</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editManuscriptId" name="manuscript_id">
          
          <!-- Title -->
          <div class="mb-3">
            <label for="editTitle" class="form-label">Title</label>
            <input type="text" class="form-control" id="editTitle" name="title" required>
          </div>
          
          <!-- Email -->
          <div class="mb-3">
            <label for="editEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="editEmail" name="email" required>
          </div>
          
          <!-- Status -->
          <div class="mb-3">
            <label for="editStatus" class="form-label">Status</label>
            <select class="form-select" id="editStatus" name="status" required>
              <option value="processing">Processing</option>
              <option value="accepted">Accepted</option>
              <option value="rejected">Rejected</option>
              <option value="published">Published</option>
            </select>
          </div>

          <div class="mb-3">
              <p class="fw-bold">Comment:</p>
              <textarea name="a_comment" id="" col="6" class="form-control"></textarea>
          </div>
        
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('[data-bs-target="#editModal"]').forEach(button => {
    button.addEventListener('click', function () {
        const manuscriptId = this.getAttribute('data-manuscript-id');
        const title = this.getAttribute('data-title');
        const email = this.getAttribute('data-email');
        const status = this.getAttribute('data-status');

        document.getElementById('editManuscriptId').value = manuscriptId;
        document.getElementById('editTitle').value = title;
        document.getElementById('editEmail').value = email;
        document.getElementById('editStatus').value = status;
    });
});
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



  
<?php include("includes/footer.php")?>