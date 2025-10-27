<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// ========== ADD NEW NOTIFICATION ==========
if (isset($_POST['newnotification'])) {
    $user_id = trim($_POST['user_id']);
    $message = trim($_POST['message']);

    // === Validations ===
    if (empty($user_id) || !is_numeric($user_id)) {
        $errors['user_id'] = "Valid User ID required.";
    }
    if (empty($message)) {
        $errors['message'] = "Message cannot be empty.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "is", $user_id, $message);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Notification Added Successfully',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ========== DELETE NOTIFICATION ==========
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM notifications WHERE notification_id = $id");
    header("Location: notifications.php");
    exit();
}

// ========== UPDATE NOTIFICATION ==========
if (isset($_POST['updateNotification'])) {
    $id = $_POST['edit_id'];
    $user_id = trim($_POST['edit_user_id']);
    $message = trim($_POST['edit_message']);
    $is_read = isset($_POST['edit_is_read']) ? 1 : 0;

    $stmt = mysqli_prepare($conn, "UPDATE notifications SET user_id=?, message=?, is_read=? WHERE notification_id=?");
    mysqli_stmt_bind_param($stmt, "isii", $user_id, $message, $is_read, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: notifications.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Notifications Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNotificationModal">Add New Notification</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Message</th>
                    <th>Read Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "
                SELECT n.notification_id, u.user_id, u.name AS user_name, n.message, n.is_read, n.created_at 
                FROM notifications n 
                JOIN users u ON n.user_id = u.user_id 
                ORDER BY n.notification_id DESC
              ");
              
                while ($row = mysqli_fetch_assoc($result)) {
                    $status = $row['is_read'] ? "<span class='badge bg-success'>Read</span>" : "<span class='badge bg-warning text-dark'>Unread</span>";
                    echo "<tr>
                        <td>{$row['notification_id']}</td>
                        <td>{$row['user_name']}</td>
                        <td class='text-start'>" . htmlspecialchars($row['message']) . "</td>
                        <td>{$status}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['notification_id']}'
                                data-user_id='{$row['user_id']}'
                                data-message=\"" . htmlspecialchars($row['message'], ENT_QUOTES) . "\"
                                data-is_read='{$row['is_read']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['notification_id']}'>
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

<!-- ADD NOTIFICATION MODAL -->
<div class="modal fade" id="addNotificationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Notification</h5>

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" class="form-control" name="user_id" required>
            <span class="text-danger"><?php echo $errors['user_id'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="3" required></textarea>
            <span class="text-danger"><?php echo $errors['message'] ?? ''; ?></span>
        </div>

        <button type="submit" name="newnotification" class="btn btn-primary w-100">Add Notification</button>
      </form>
    </div>
  </div>
</div>

<!-- EDIT NOTIFICATION MODAL -->
<div class="modal fade" id="editNotificationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Notification</h5>

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" class="form-control" id="edit_user_id" name="edit_user_id" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" id="edit_message" name="edit_message" rows="3" required></textarea>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="edit_is_read" name="edit_is_read">
            <label class="form-check-label" for="edit_is_read">Mark as Read</label>
        </div>

        <button type="submit" name="updateNotification" class="btn btn-success w-100">Update Notification</button>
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
            text: 'This notification will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = 'notifications.php?delete=' + id;
            }
        });
    });
});

// EDIT BUTTON POPULATE
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const data = this.dataset;
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_user_id').value = data.user_id;
        document.getElementById('edit_message').value = data.message;
        document.getElementById('edit_is_read').checked = data.is_read == "1";
        new bootstrap.Modal(document.getElementById('editNotificationModal')).show();
    });
});
</script>

<?php include 'footer.php'; ?>
