<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// ================== ADD NEW BOOKING ==================
if (isset($_POST['newbooking'])) {
    $user_id = $_POST['user_id'];
    $flight_id = $_POST['flight_id'];
    $seats_booked = $_POST['seats_booked'];
    $status = $_POST['status'];

    if (!is_numeric($user_id) || $user_id <= 0) {
        $errors['user_id'] = "Invalid user ID.";
    }
    if (!is_numeric($flight_id) || $flight_id <= 0) {
        $errors['flight_id'] = "Invalid flight ID.";
    }
    if (!is_numeric($seats_booked) || $seats_booked <= 0) {
        $errors['seats_booked'] = "Seats must be positive.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, flight_id, seats_booked, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiis", $user_id, $flight_id, $seats_booked, $status);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Booking Added Successfully',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== DELETE BOOKING ==================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE booking_id = $id");
    header("Location: bookings.php");
    exit();
}

// ================== UPDATE BOOKING ==================
if (isset($_POST['updateBooking'])) {
    $id = $_POST['edit_id'];
    $user_id = $_POST['edit_user_id'];
    $flight_id = $_POST['edit_flight_id'];
    $seats_booked = $_POST['edit_seats_booked'];
    $status = $_POST['edit_status'];

    $stmt = mysqli_prepare($conn, "UPDATE bookings SET user_id=?, flight_id=?, seats_booked=?, status=? WHERE booking_id=?");
    mysqli_stmt_bind_param($stmt, "iiisi", $user_id, $flight_id, $seats_booked, $status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: bookings.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Bookings Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookingModal">Add New Booking</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Flight ID</th>
                    <th>Seats</th>
                    <th>Status</th>
                    <th>Booking Date</th>
                    <th>Created</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "
                SELECT 
                    b.*, 
                    u.name AS user_name, 
                    f.flight_number AS flight_name
                FROM bookings b
                JOIN users u ON b.user_id = u.user_id
                JOIN flights f ON b.flight_id = f.flight_id
                ORDER BY b.booking_id DESC
            ");
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['booking_id']}</td>
                    <td>{$row['user_name']}</td>
                    <td>{$row['flight_name']}</td>
                    <td>{$row['seats_booked']}</td>
                    <td><span class='badge " . ($row['status'] == 'booked' ? 'bg-success' : 'bg-danger') . "'>{$row['status']}</span></td>
                    <td>{$row['booking_date']}</td>
                    <td>{$row['created_at']}</td>
                    <td>{$row['updated_at']}</td>
                    <td>
                        <button class='btn btn-sm btn-outline-primary editBtn'
                            data-id='{$row['booking_id']}'
                            data-user_id='{$row['user_id']}'
                            data-flight_id='{$row['flight_id']}'
                            data-seats_booked='{$row['seats_booked']}'
                            data-status='{$row['status']}'>
                            <i class='bi bi-pencil-square'></i>
                        </button>
                        <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['booking_id']}'>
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

<!-- ADD BOOKING MODAL -->
<div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Booking</h5>

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" class="form-control" name="user_id" required>
            <span class="text-danger"><?php echo $errors['user_id'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Flight ID</label>
            <input type="number" class="form-control" name="flight_id" required>
            <span class="text-danger"><?php echo $errors['flight_id'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Seats Booked</label>
            <input type="number" class="form-control" name="seats_booked" required>
            <span class="text-danger"><?php echo $errors['seats_booked'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
                <option value="booked">Booked</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <button type="submit" name="newbooking" class="btn btn-primary w-100">Add Booking</button>
      </form>
    </div>
  </div>
</div>

<!-- EDIT BOOKING MODAL -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Booking</h5>

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" class="form-control" id="edit_user_id" name="edit_user_id" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Flight ID</label>
            <input type="number" class="form-control" id="edit_flight_id" name="edit_flight_id" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Seats Booked</label>
            <input type="number" class="form-control" id="edit_seats_booked" name="edit_seats_booked" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" id="edit_status" name="edit_status">
                <option value="booked">Booked</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <button type="submit" name="updateBooking" class="btn btn-success w-100">Update Booking</button>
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
            text: 'This booking will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = 'bookings.php?delete=' + id;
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
        new bootstrap.Modal(document.getElementById('editBookingModal')).show();
    });
});
</script>

<?php include 'footer.php'; ?>
