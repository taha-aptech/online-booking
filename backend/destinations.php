<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// ================== ADD NEW DESTINATION ==================
if (isset($_POST['newdestination'])) {
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);
    $airport_code = strtoupper(trim($_POST['airport_code']));

    // === VALIDATION ===
    if (!preg_match("/^[A-Za-z\s]+$/", $city)) {
        $errors['city'] = "City name should contain only letters and spaces.";
    }
    if (!preg_match("/^[A-Za-z\s]+$/", $country)) {
        $errors['country'] = "Country name should contain only letters and spaces.";
    }
    if (!preg_match("/^[A-Z0-9]{2,10}$/", $airport_code)) {
        $errors['airport_code'] = "Airport code should be 2–10 uppercase letters or numbers.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO destinations (city, country, airport_code) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $city, $country, $airport_code);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Destination Added Successfully',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== DELETE DESTINATION ==================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM destinations WHERE destination_id = $id");
    header("Location: destinations.php");
    exit();
}

// ================== UPDATE DESTINATION ==================
if (isset($_POST['updateDestination'])) {
    $id = $_POST['edit_id'];
    $city = trim($_POST['edit_city']);
    $country = trim($_POST['edit_country']);
    $airport_code = strtoupper(trim($_POST['edit_airport_code']));

    $stmt = mysqli_prepare($conn, "UPDATE destinations SET city=?, country=?, airport_code=? WHERE destination_id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $city, $country, $airport_code, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: destinations.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Destinations Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDestinationModal">Add New Destination</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>City</th>
                    <th>Country</th>
                    <th>Airport Code</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM destinations ORDER BY destination_id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['destination_id']}</td>
                        <td>{$row['city']}</td>
                        <td>{$row['country']}</td>
                        <td>{$row['airport_code']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['destination_id']}'
                                data-city='{$row['city']}'
                                data-country='{$row['country']}'
                                data-airport_code='{$row['airport_code']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['destination_id']}'>
                                <i class='bi bi-trash'></i>
                            </button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD DESTINATION MODAL -->
<div class="modal fade" id="addDestinationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Destination</h5>

        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="city" required>
            <span class="text-danger"><?php echo $errors['city'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Country</label>
            <input type="text" class="form-control" name="country" required>
            <span class="text-danger"><?php echo $errors['country'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Airport Code</label>
            <input type="text" class="form-control" name="airport_code" required>
            <span class="text-danger"><?php echo $errors['airport_code'] ?? ''; ?></span>
        </div>

        <button type="submit" name="newdestination" class="btn btn-primary w-100">Add Destination</button>
      </form>
    </div>
  </div>
</div>

<!-- EDIT DESTINATION MODAL -->
<div class="modal fade" id="editDestinationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Destination</h5>

        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" class="form-control" id="edit_city" name="edit_city" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Country</label>
            <input type="text" class="form-control" id="edit_country" name="edit_country" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Airport Code</label>
            <input type="text" class="form-control" id="edit_airport_code" name="edit_airport_code" required>
        </div>

        <button type="submit" name="updateDestination" class="btn btn-success w-100">Update Destination</button>
      </form>
    </div>
  </div>
</div>

<script>
// DELETE CONFIRMATION
document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
            title: 'Are you sure?',
            text: 'This destination will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = 'destinations.php?delete=' + id;
            }
        });
    });
});

// EDIT BUTTON POPULATE
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const data = this.dataset;
        for (const key in data) {
            const el = document.getElementById('edit_' + key);
            if (el) el.value = data[key];
        }
        new bootstrap.Modal(document.getElementById('editDestinationModal')).show();
    });
});
</script>

<?php include 'footer.php'; ?>
