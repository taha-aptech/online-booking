<?php
include 'db.php';
include 'auth_check.php';
include 'header.php';
?>


<?php
// ===== FETCH TOTAL CUSTOMERS =====
$customers_query = "SELECT COUNT(*) AS total_customers FROM users WHERE role='customer'";
$customers_result = mysqli_query($conn, $customers_query);
$customers_row = mysqli_fetch_assoc($customers_result);
$total_customers = $customers_row['total_customers'];

// ===== FETCH TOTAL FLIGHTS =====
$flights_query = "SELECT COUNT(*) AS total_flights FROM flights";
$flights_result = mysqli_query($conn, $flights_query);
$flights_row = mysqli_fetch_assoc($flights_result);
$total_flights = $flights_row['total_flights'];

// ===== FETCH TOTAL BOOKINGS =====
$bookings_query = "SELECT COUNT(*) AS total_bookings FROM bookings WHERE status='booked'";
$bookings_result = mysqli_query($conn, $bookings_query);
$bookings_row = mysqli_fetch_assoc($bookings_result);
$total_bookings = $bookings_row['total_bookings'];

// Total Revenue
$revenue_query = "SELECT SUM(amount) AS total_revenue FROM payments WHERE payment_status='completed'";
$revenue_result = mysqli_query($conn, $revenue_query);
$total_revenue = mysqli_fetch_assoc($revenue_result)['total_revenue'] ?? 0;

// Pending Payments
$pending_query = "SELECT COUNT(*) AS pending_payments FROM payments WHERE payment_status='pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_payments = mysqli_fetch_assoc($pending_result)['pending_payments'] ?? 0;

// Total Reviews
$reviews_query = "SELECT COUNT(*) AS total_reviews FROM reviews";
$reviews_result = mysqli_query($conn, $reviews_query);
$total_reviews = mysqli_fetch_assoc($reviews_result)['total_reviews'] ?? 0;



$recent_bookings = mysqli_query($conn, "
    SELECT b.booking_id, u.name, f.flight_number, b.booking_date 
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN flights f ON b.flight_id = f.flight_id
    ORDER BY b.booking_date DESC LIMIT 5
");


?>

<!-- Dashboard Cards Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Total Customers -->
        <div class="col-sm-6 col-xl-4">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Customers</p>
                    <h6 class="mb-0"><?php echo $total_customers; ?></h6>
                </div>
            </div>
        </div>

        <!-- Total Flights -->
        <div class="col-sm-6 col-xl-4">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-plane fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Flights</p>
                    <h6 class="mb-0"><?php echo $total_flights; ?></h6>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="col-sm-6 col-xl-4">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-ticket-alt fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Bookings</p>
                    <h6 class="mb-0"><?php echo $total_bookings; ?></h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
    <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
        <i class="fa fa-credit-card fa-3x text-success"></i>
        <div class="ms-3">
            <p class="mb-2">Total Revenue</p>
            <h6 class="mb-0">$<?php echo number_format($total_revenue, 2); ?></h6>
        </div>
    </div>
</div>

<div class="col-sm-6 col-xl-4">
    <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
        <i class="fa fa-clock fa-3x text-warning"></i>
        <div class="ms-3">
            <p class="mb-2">Pending Payments</p>
            <h6 class="mb-0"><?php echo $pending_payments; ?></h6>
        </div>
    </div>
</div>

<div class="col-sm-6 col-xl-4">
    <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
        <i class="fa fa-star fa-3x text-info"></i>
        <div class="ms-3">
            <p class="mb-2">Total Reviews</p>
            <h6 class="mb-0"><?php echo $total_reviews; ?></h6>
        </div>
    </div>
</div>

    </div>
</div>




<div class="container-fluid pt-4 px-4">
  <div class="bg-light rounded p-4">
    <h5 class="mb-3">Monthly Bookings Overview</h5>
    <canvas id="bookingsChart" height="100"></canvas>
  </div>
</div>



<div class="container-fluid pt-4 px-4">
  <div class="bg-light rounded p-4">
    <h5 class="mb-3">Recent Bookings</h5>
    <table class="table table-hover">
      <thead>
        <tr><th>User</th><th>Flight</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php while ($r = mysqli_fetch_assoc($recent_bookings)) { ?>
          <tr>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo htmlspecialchars($r['flight_number']); ?></td>
            <td><?php echo date('d M Y, h:i A', strtotime($r['booking_date'])); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('bookingsChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{
      label: 'Bookings',
      data: [12, 19, 8, 15, 22, 30],
      borderWidth: 1,
      backgroundColor: '#0d6efd'
    }]
  },
  options: { scales: { y: { beginAtZero: true } } }
});
</script>



<!-- Dashboard Cards End -->


        


<?php
include 'footer.php';
?>
     

  