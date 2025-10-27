<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

// CREATE NEW USER
if (isset($_POST['newusers'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'] == '1' ? 'admin' : 'customer';

    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'User Created Successfully',
                    showConfirmButton: false,
                    timer: 3000
                });
            });
        </script>";
    }
    mysqli_stmt_close($stmt);
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete_query = "DELETE FROM users WHERE user_id = $id";
    mysqli_query($conn, $delete_query);
    header("Location: users.php");
    exit();
}

// UPDATE USER
if (isset($_POST['updateUser'])) {
    $id = $_POST['edit_id'];
    $name = trim($_POST['edit_name']);
    $email = trim($_POST['edit_email']);
    $role = $_POST['edit_role'] == '1' ? 'admin' : 'customer';

    $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, role=? WHERE user_id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $role, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: users.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Users Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Add New User</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['user_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['role']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['user_id']}'
                                data-name='{$row['name']}'
                                data-email='{$row['email']}'
                                data-role='{$row['role']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['user_id']}'>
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

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST" id="userForm">
        <h5 class="mb-3 text-center">Add New User</h5>
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" name="name" required pattern="^[A-Za-z\s]+$" title="Only letters allowed">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required minlength="6">
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select class="form-select" name="role" required>
            <option value="">Choose Role</option>
            <option value="1">Admin</option>
            <option value="2">Customer</option>
          </select>
        </div>
        <button type="submit" name="newusers" class="btn btn-primary w-100">Create User</button>
      </form>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST" id="editUserForm">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="mb-3 text-center">Edit User</h5>
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" id="edit_name" name="edit_name" required pattern="^[A-Za-z\s]+$" title="Only letters allowed">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" id="edit_email" name="edit_email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select class="form-select" id="edit_role" name="edit_role" required>
            <option value="1">Admin</option>
            <option value="2">Customer</option>
          </select>
        </div>
        <button type="submit" name="updateUser" class="btn btn-success w-100">Update User</button>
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
            text: 'This user will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'users.php?delete=' + id;
            }
        });
    });
});

// EDIT BUTTON POPULATE
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const email = this.getAttribute('data-email');
        const role = this.getAttribute('data-role');

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role === 'admin' ? '1' : '2';

        const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
        modal.show();
    });
});
</script>

<?php include 'footer.php'; ?>
