<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';

$errors = [];

// Fetch airlines and destinations for dropdowns
$airlines = mysqli_query($conn, "SELECT airline_id, airline_name FROM airlines ORDER BY airline_name ASC");
$destinations = mysqli_query($conn, "SELECT destination_id, city, country FROM destinations ORDER BY city ASC");

// ================== ADD NEW FLIGHT ==================
if (isset($_POST['newflight'])) {
    $flight_number = trim($_POST['flight_number']);
    $airline_id = $_POST['airline_id'];
    $departure_city_id = $_POST['departure_city_id'];
    $arrival_city_id = $_POST['arrival_city_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $available_seats = $_POST['available_seats'];

    if (!preg_match("/^[A-Za-z0-9\-]+$/", $flight_number)) {
        $errors['flight_number'] = "Flight number should contain only letters, numbers, or hyphens.";
    }
    if (strtotime($arrival_time) <= strtotime($departure_time)) {
        $errors['arrival_time'] = "Arrival time must be after departure.";
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors['price'] = "Price must be positive.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO flights 
            (airline_id, flight_number, departure_city_id, arrival_city_id, departure_time, arrival_time, price, total_seats, available_seats) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isissdiii", 
            $airline_id, $flight_number, $departure_city_id, $arrival_city_id, 
            $departure_time, $arrival_time, $price, $total_seats, $available_seats
        );
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({icon:'success', title:'Flight Added Successfully', showConfirmButton:false, timer:2500});
                });
            </script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== DELETE FLIGHT ==================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM flights WHERE flight_id = $id");
    header("Location: flights.php");
    exit();
}

// ================== UPDATE FLIGHT ==================
if (isset($_POST['updateFlight'])) {
    $id = $_POST['edit_id'];
    $airline_id = $_POST['edit_airline_id'];
    $flight_number = trim($_POST['edit_flight_number']);
    $departure_city_id = $_POST['edit_departure_city_id'];
    $arrival_city_id = $_POST['edit_arrival_city_id'];
    $departure_time = $_POST['edit_departure_time'];
    $arrival_time = $_POST['edit_arrival_time'];
    $price = $_POST['edit_price'];
    $total_seats = $_POST['edit_total_seats'];
    $available_seats = $_POST['edit_available_seats'];

    $stmt = mysqli_prepare($conn, "UPDATE flights 
        SET airline_id=?, flight_number=?, departure_city_id=?, arrival_city_id=?, departure_time=?, arrival_time=?, price=?, total_seats=?, available_seats=? 
        WHERE flight_id=?");
    mysqli_stmt_bind_param($stmt, "isissdiiii",
        $airline_id, $flight_number, $departure_city_id, $arrival_city_id,
        $departure_time, $arrival_time, $price, $total_seats, $available_seats, $id
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: flights.php");
    exit();
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Flights Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFlightModal">Add New Flight</button>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Airline</th>
                    <th>Flight No.</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Price ($)</th>
                    <th>Total Seats</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT f.*, 
                            a.airline_name, 
                            d1.city AS departure_city, 
                            d2.city AS arrival_city
                          FROM flights f
                          JOIN airlines a ON f.airline_id = a.airline_id
                          LEFT JOIN destinations d1 ON f.departure_city_id = d1.destination_id
                          LEFT JOIN destinations d2 ON f.arrival_city_id = d2.destination_id
                          ORDER BY f.flight_id DESC";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['flight_id']}</td>
                        <td>{$row['airline_name']}</td>
                        <td>{$row['flight_number']}</td>
                        <td>{$row['departure_city']}</td>
                        <td>{$row['arrival_city']}</td>
                        <td>{$row['departure_time']}</td>
                        <td>{$row['arrival_time']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['total_seats']}</td>
                        <td>{$row['available_seats']}</td>
                        <td>
                            <button class='btn btn-sm btn-outline-primary editBtn'
                                data-id='{$row['flight_id']}'
                                data-airline_id='{$row['airline_id']}'
                                data-flight_number='{$row['flight_number']}'
                                data-departure_city_id='{$row['departure_city_id']}'
                                data-arrival_city_id='{$row['arrival_city_id']}'
                                data-departure_time='{$row['departure_time']}'
                                data-arrival_time='{$row['arrival_time']}'
                                data-price='{$row['price']}'
                                data-total_seats='{$row['total_seats']}'
                                data-available_seats='{$row['available_seats']}'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-sm btn-outline-danger deleteBtn' data-id='{$row['flight_id']}'>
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

<!-- Add Flight Modal -->
<div class="modal fade" id="addFlightModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content p-3">
      <form method="POST">
        <h5 class="text-center mb-3">Add New Flight</h5>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Airline</label>
            <select class="form-select" name="airline_id" required>
              <option value="">-- Select Airline --</option>
              <?php
              mysqli_data_seek($airlines, 0);
              while ($a = mysqli_fetch_assoc($airlines)) {
                  echo "<option value='{$a['airline_id']}'>{$a['airline_name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Flight Number</label>
            <input type="text" class="form-control" name="flight_number" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Departure City</label>
            <select class="form-select" name="departure_city_id" required>
              <option value="">-- Select City --</option>
              <?php
              mysqli_data_seek($destinations, 0);
              while ($d = mysqli_fetch_assoc($destinations)) {
                  echo "<option value='{$d['destination_id']}'>{$d['city']} ({$d['country']})</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Arrival City</label>
            <select class="form-select" name="arrival_city_id" required>
              <option value="">-- Select City --</option>
              <?php
              mysqli_data_seek($destinations, 0);
              while ($d = mysqli_fetch_assoc($destinations)) {
                  echo "<option value='{$d['destination_id']}'>{$d['city']} ({$d['country']})</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Departure Time</label>
            <input type="datetime-local" class="form-control" name="departure_time" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Arrival Time</label>
            <input type="datetime-local" class="form-control" name="arrival_time" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Price ($)</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Total Seats</label>
            <input type="number" class="form-control" name="total_seats" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Available Seats</label>
            <input type="number" class="form-control" name="available_seats" required>
          </div>
        </div>

        <button type="submit" name="newflight" class="btn btn-primary mt-3 w-100">Add Flight</button>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editFlightModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content p-3">
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">
        <h5 class="text-center mb-3">Edit Flight</h5>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Airline</label>
            <select class="form-select" id="edit_airline_id" name="edit_airline_id" required>
              <option value="">-- Select Airline --</option>
              <?php
              mysqli_data_seek($airlines, 0);
              while ($a = mysqli_fetch_assoc($airlines)) {
                  echo "<option value='{$a['airline_id']}'>{$a['airline_name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Flight Number</label>
            <input type="text" class="form-control" id="edit_flight_number" name="edit_flight_number" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Departure City</label>
            <select class="form-select" id="edit_departure_city_id" name="edit_departure_city_id" required>
              <option value="">-- Select City --</option>
              <?php
              mysqli_data_seek($destinations, 0);
              while ($d = mysqli_fetch_assoc($destinations)) {
                  echo "<option value='{$d['destination_id']}'>{$d['city']} ({$d['country']})</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Arrival City</label>
            <select class="form-select" id="edit_arrival_city_id" name="edit_arrival_city_id" required>
              <option value="">-- Select City --</option>
              <?php
              mysqli_data_seek($destinations, 0);
              while ($d = mysqli_fetch_assoc($destinations)) {
                  echo "<option value='{$d['destination_id']}'>{$d['city']} ({$d['country']})</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Departure Time</label>
            <input type="datetime-local" class="form-control" id="edit_departure_time" name="edit_departure_time" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Arrival Time</label>
            <input type="datetime-local" class="form-control" id="edit_arrival_time" name="edit_arrival_time" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Price ($)</label>
            <input type="number" step="0.01" class="form-control" id="edit_price" name="edit_price" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Total Seats</label>
            <input type="number" class="form-control" id="edit_total_seats" name="edit_total_seats" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Available Seats</label>
            <input type="number" class="form-control" id="edit_available_seats" name="edit_available_seats" required>
          </div>
        </div>

        <button type="submit" name="updateFlight" class="btn btn-success mt-3 w-100">Update Flight</button>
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
      text: 'This flight will be deleted!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Delete'
    }).then(result => {
      if (result.isConfirmed) {
        window.location.href = 'flights.php?delete=' + id;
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
    new bootstrap.Modal(document.getElementById('editFlightModal')).show();
  });
});
</script>

<?php include 'footer.php'; ?>
