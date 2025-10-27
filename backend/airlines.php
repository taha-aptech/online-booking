<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// ========== ADD NEW AIRLINE ==========
if (isset($_POST['newairline'])) {
    $airline_name = trim($_POST['airline_name']);
    $airline_code = trim($_POST['airline_code']);
    $airline_img = trim($_POST['airline_img']);
    $contact_info = trim($_POST['contact_info']);

    // === Validations ===
    if (empty($airline_name) || !preg_match("/^[a-zA-Z\s]+$/", $airline_name)) {
        $errors['airline_name'] = "Valid airline name required (letters only).";
    }
    if (empty($airline_code) || !preg_match("/^[A-Z0-9]{2,10}$/", $airline_code)) {
        $errors['airline_code'] = "Code must be 2–10 uppercase letters/numbers.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO airlines (airline_name, airline_code, airline_img, contact_info) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $airline_name, $airline_code, $airline_img, $contact_info);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Airline Added Successfully',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ========== DELETE AIRLINE ==========
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM airlines WHERE airline_id = $id");
    header("Location: airlines.php");
    exit();
}

// ========== UPDATE AIRLINE ==========
if (isset($_POST['updateAirline'])) {
    $id = $_POST['edit_id'];
    $airline_name = trim($_POST['edit_airline_name']);
    $airline_code = trim($_POST['edit_airline_code']);
    $airline_img = trim($_POST['edit_airline_img']);
    $contact_info = trim($_POST['edit_contact_info']);

    $stmt = mysqli_prepare($conn, "UPDATE airlines SET airline_name=?, airline_code=?, airline_img=?, contact_info=? WHERE airline_id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $airline_name, $airline_code, $airline_img, $contact_info, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: airlines.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Airlines Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAirlineModal">Add New Airline</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Image</th>
                    <th>Contact Info</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM airlines ORDER BY airline_id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['airline_id']}</td>
                        <td>{$row['airline_name']}</td>
                        <td>{$row['airline_code']}</td>
                        <td>";
                    if (!empty($row['airline_img'])) {
                        echo "<img src=' airlines/{$row['airline_img']}' width='60' height='40' style='object-fit:contain;border-radius:4px;'>";
                    } else {
                        echo "<span class='text-muted'>No Image</span>";
                    }
                    echo "</td>
                        <td>{$row['contact_info']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['airline_id']}'
                                data-airline_name='{$row['airline_name']}'
                                data-airline_code='{$row['airline_code']}'
                                data-airline_img='{$row['airline_img']}'
                                data-contact_info='{$row['contact_info']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['airline_id']}'>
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

<!-- ADD AIRLINE MODAL -->
<div class="modal fade" id="addAirlineModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Airline</h5>

        <div class="mb-3">
            <label class="form-label">Airline Name</label>
            <input type="text" class="form-control" name="airline_name" required>
            <span class="text-danger"><?php echo $errors['airline_name'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Airline Code</label>
            <input type="text" class="form-control" name="airline_code" maxlength="10" required>
            <span class="text-danger"><?php echo $errors['airline_code'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Image URL (optional)</label>
            <input type="text" class="form-control" name="airline_img">
        </div>

        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input type="text" class="form-control" name="contact_info">
        </div>

        <button type="submit" name="newairline" class="btn btn-primary w-100">Add Airline</button>
      </form>
    </div>
  </div>
</div>

<!-- EDIT AIRLINE MODAL -->
<div class="modal fade" id="editAirlineModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Airline</h5>

        <div class="mb-3">
            <label class="form-label">Airline Name</label>
            <input type="text" class="form-control" id="edit_airline_name" name="edit_airline_name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Airline Code</label>
            <input type="text" class="form-control" id="edit_airline_code" name="edit_airline_code" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input type="text" class="form-control" id="edit_airline_img" name="edit_airline_img">
        </div>

        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input type="text" class="form-control" id="edit_contact_info" name="edit_contact_info">
        </div>

        <button type="submit" name="updateAirline" class="btn btn-success w-100">Update Airline</button>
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
            text: 'This airline will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = 'airlines.php?delete=' + id;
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
        new bootstrap.Modal(document.getElementById('editAirlineModal')).show();
    });
});
</script>

<?php include 'footer.php'; ?>
