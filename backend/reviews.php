<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// ========== ADD NEW REVIEW ==========
if (isset($_POST['newreview'])) {
    $user_id = trim($_POST['user_id']);
    $flight_id = trim($_POST['flight_id']);
    $rating = trim($_POST['rating']);
    $comment = trim($_POST['comment']);

    // === Validations ===
    if (!is_numeric($user_id) || $user_id <= 0) {
        $errors['user_id'] = "Valid User ID required.";
    }
    if (!is_numeric($flight_id) || $flight_id <= 0) {
        $errors['flight_id'] = "Valid Flight ID required.";
    }
    if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
        $errors['rating'] = "Rating must be between 1 and 5.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO reviews (user_id, flight_id, rating, comment) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiis", $user_id, $flight_id, $rating, $comment);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Review Added Successfully',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ========== DELETE REVIEW ==========
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM reviews WHERE review_id = $id");
    header("Location: reviews.php");
    exit();
}

// ========== UPDATE REVIEW ==========
if (isset($_POST['updateReview'])) {
    $id = $_POST['edit_id'];
    $user_id = trim($_POST['edit_user_id']);
    $flight_id = trim($_POST['edit_flight_id']);
    $rating = trim($_POST['edit_rating']);
    $comment = trim($_POST['edit_comment']);

    $stmt = mysqli_prepare($conn, "UPDATE reviews SET user_id=?, flight_id=?, rating=?, comment=? WHERE review_id=?");
    mysqli_stmt_bind_param($stmt, "iiisi", $user_id, $flight_id, $rating, $comment, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    // header("Location: reviews.php");
    // JS Navigation
    echo "<script>window.location.href='reviews.php';</script>";
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Flight Reviews Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReviewModal">Add New Review</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Flight ID</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "
                    SELECT r.*, u.name AS user_name, f.flight_number 
                    FROM reviews r
                    JOIN users u ON r.user_id = u.user_id
                    JOIN flights f ON r.flight_id = f.flight_id
                    ORDER BY r.review_id DESC
                ");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['review_id']}</td>
                        <td>{$row['user_name']} (ID: {$row['user_id']})</td>
                        <td>{$row['flight_number']} (ID: {$row['flight_id']})</td>
                        <td>";
                    // Display stars for rating
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $row['rating'] 
                            ? "<i class='bi bi-star-fill text-warning'></i>"
                            : "<i class='bi bi-star text-muted'></i>";
                    }
                    echo "</td>
                        <td>" . (!empty($row['comment']) ? htmlspecialchars($row['comment']) : "<span class='text-muted'>No comment</span>") . "</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['review_id']}'
                                data-user_id='{$row['user_id']}'
                                data-flight_id='{$row['flight_id']}'
                                data-rating='{$row['rating']}'
                                data-comment=\"" . htmlspecialchars($row['comment'], ENT_QUOTES) . "\">
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['review_id']}'>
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

<!-- ADD REVIEW MODAL -->
<div class="modal fade" id="addReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Review</h5>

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
            <label class="form-label">Rating (1–5)</label>
            <input type="number" class="form-control" name="rating" min="1" max="5" required>
            <span class="text-danger"><?php echo $errors['rating'] ?? ''; ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Comment (optional)</label>
            <textarea class="form-control" name="comment" rows="3"></textarea>
        </div>

        <button type="submit" name="newreview" class="btn btn-primary w-100">Add Review</button>
      </form>
    </div>
  </div>
</div>

<!-- EDIT REVIEW MODAL -->
<div class="modal fade" id="editReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Review</h5>

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" class="form-control" id="edit_user_id" name="edit_user_id" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Flight ID</label>
            <input type="number" class="form-control" id="edit_flight_id" name="edit_flight_id" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rating</label>
            <input type="number" class="form-control" id="edit_rating" name="edit_rating" min="1" max="5" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea class="form-control" id="edit_comment" name="edit_comment" rows="3"></textarea>
        </div>

        <button type="submit" name="updateReview" class="btn btn-success w-100">Update Review</button>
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
            text: 'This review will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = 'reviews.php?delete=' + id;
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
        document.getElementById('edit_flight_id').value = data.flight_id;
        document.getElementById('edit_rating').value = data.rating;
        document.getElementById('edit_comment').value = data.comment;
        new bootstrap.Modal(document.getElementById('editReviewModal')).show();
    });
});
</script>

<?php include 'footer.php'; ?>
