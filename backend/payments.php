<?php
include 'db.php'; // your database connection file
include 'auth_check.php'; // authentication check
include 'header.php'; // header file

// ─────────────── ADD PAYMENT ───────────────
if (isset($_POST['addPayment'])) {
    $booking_id = $_POST['booking_id'];
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    $stmt = mysqli_prepare($conn, "INSERT INTO payments (booking_id, user_id, amount, payment_method, payment_status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iidss", $booking_id, $user_id, $amount, $payment_method, $payment_status);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>Swal.fire('Success','Payment added successfully!','success');</script>";
    } else {
        echo "<script>Swal.fire('Error','Failed to add payment.','error');</script>";
    }
    mysqli_stmt_close($stmt);
}

// ─────────────── UPDATE PAYMENT ───────────────
if (isset($_POST['updatePayment'])) {
    $payment_id = $_POST['payment_id'];
    $booking_id = $_POST['booking_id'];
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    $stmt = mysqli_prepare($conn, "UPDATE payments SET booking_id=?, user_id=?, amount=?, payment_method=?, payment_status=? WHERE payment_id=?");
    mysqli_stmt_bind_param($stmt, "iidssi", $booking_id, $user_id, $amount, $payment_method, $payment_status, $payment_id);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>Swal.fire('Updated','Payment updated successfully!','success');</script>";
    } else {
        echo "<script>Swal.fire('Error','Failed to update payment.','error');</script>";
    }
    mysqli_stmt_close($stmt);
}

// ─────────────── DELETE PAYMENT ───────────────
if (isset($_POST['deletePayment'])) {
    $payment_id = $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM payments WHERE payment_id = $payment_id");
    echo "<script>Swal.fire('Deleted','Payment deleted successfully!','success');</script>";
}
?>



<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Payments</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
            <i class="bi bi-plus-circle"></i> Add Payment
        </button>
    </div>

    <div class="bg-white rounded shadow-sm p-4">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Booking ID</th>
                    <th>User ID</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM payments ORDER BY payment_id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['payment_id']}</td>
                        <td>{$row['booking_id']}</td>
                        <td>{$row['user_id']}</td>
                        <td>\${$row['amount']}</td>
                        <td>{$row['payment_method']}</td>
                        <td><span class='badge " . ($row['payment_status']=='completed'?'bg-success':($row['payment_status']=='failed'?'bg-danger':'bg-warning')) . "'>{$row['payment_status']}</span></td>
                        <td>{$row['payment_date']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['payment_id']}'
                                data-booking_id='{$row['booking_id']}'
                                data-user_id='{$row['user_id']}'
                                data-amount='{$row['amount']}'
                                data-payment_method='{$row['payment_method']}'
                                data-payment_status='{$row['payment_status']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <form method='POST' class='d-inline'>
                                <input type='hidden' name='delete_id' value='{$row['payment_id']}'>
                                <button type='submit' name='deletePayment' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Delete this payment?')\">
                                    <i class='bi bi-trash'></i>
                                </button>
                            </form>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ─────────────── ADD PAYMENT MODAL ─────────────── -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label>Booking ID</label>
            <input type="number" name="booking_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>User ID</label>
            <input type="number" name="user_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" step="0.01" min="0" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Payment Method</label>
            <select name="payment_method" class="form-select" required>
                <option value="credit_card">Credit Card</option>
                <option value="debit_card">Debit Card</option>
                <option value="cash">Cash</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="payment_status" class="form-select" required>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="failed">Failed</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="addPayment" class="btn btn-primary">Add</button>
      </div>
    </form>
  </div>
</div>

<!-- ─────────────── EDIT PAYMENT MODAL ─────────────── -->
<div class="modal fade" id="editPaymentModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="payment_id" id="edit_payment_id">
        <div class="mb-3">
            <label>Booking ID</label>
            <input type="number" name="booking_id" id="edit_booking_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>User ID</label>
            <input type="number" name="user_id" id="edit_user_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" step="0.01" id="edit_amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Payment Method</label>
            <select name="payment_method" id="edit_payment_method" class="form-select" required>
                <option value="credit_card">Credit Card</option>
                <option value="debit_card">Debit Card</option>
                <option value="cash">Cash</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="payment_status" id="edit_payment_status" class="form-select" required>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="failed">Failed</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="updatePayment" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_payment_id').value = btn.dataset.id;
        document.getElementById('edit_booking_id').value = btn.dataset.booking_id;
        document.getElementById('edit_user_id').value = btn.dataset.user_id;
        document.getElementById('edit_amount').value = btn.dataset.amount;
        document.getElementById('edit_payment_method').value = btn.dataset.payment_method;
        document.getElementById('edit_payment_status').value = btn.dataset.payment_status;
        new bootstrap.Modal(document.getElementById('editPaymentModal')).show();
    });
});
</script>

<?php  include 'footer.php'; ?>
