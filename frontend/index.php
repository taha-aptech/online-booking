<?php
include 'db.php';
// include 'auth_check.php';
include 'header.php';
?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Discover The World With Us</h1>
            <p>Book flights to over 500 destinations worldwide. Enjoy exclusive deals, flexible booking options, and award-winning service.</p>
            <a href="search.php" class="btn btn-light btn-lg">Book Now</a>
        </div>
    </section>

<!-- Search Form -->
<section class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="search-form">
                <form action="search.php" method="GET">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <label for="from" class="form-label">From</label>
                            <select class="form-select" id="from" name="from" required>
                                <option value="">Select departure city</option>
                                <?php
                                include 'db.php';
                                $destQuery = "SELECT destination_id, city, airport_code FROM destinations ORDER BY city ASC";
                                $destinations = $conn->query($destQuery);
                                
                                if ($destinations && $destinations->num_rows > 0) {
                                    while ($row = $destinations->fetch_assoc()) {
                                        $selected = (isset($_GET['from']) && $_GET['from'] == $row['destination_id']) ? 'selected' : '';
                                        echo "<option value=\"" . htmlspecialchars($row['destination_id']) . "\" $selected>" . 
                                             htmlspecialchars($row['city']) . " (" . htmlspecialchars($row['airport_code']) . ")</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label for="to" class="form-label">To</label>
                            <select class="form-select" id="to" name="to" required>
                                <option value="">Select arrival city</option>
                                <?php
                                // Reset pointer for destinations result set
                                $destinations->data_seek(0);
                                
                                if ($destinations && $destinations->num_rows > 0) {
                                    while ($row = $destinations->fetch_assoc()) {
                                        $selected = (isset($_GET['to']) && $_GET['to'] == $row['destination_id']) ? 'selected' : '';
                                        echo "<option value=\"" . htmlspecialchars($row['destination_id']) . "\" $selected>" . 
                                             htmlspecialchars($row['city']) . " (" . htmlspecialchars($row['airport_code']) . ")</option>";
                                    }
                                }
                                // $conn->close();
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label for="departure" class="form-label">Departure</label>
                            <input type="date" class="form-control" id="departure" name="departure" 
                                   value="<?= isset($_GET['departure']) ? htmlspecialchars($_GET['departure']) : '' ?>" 
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label for="return" class="form-label">Return (Optional)</label>
                            <input type="date" class="form-control" id="return" name="return" 
                                   value="<?= isset($_GET['return']) ? htmlspecialchars($_GET['return']) : '' ?>"
                                   min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-12 col-lg-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Search Flights</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const departureInput = document.getElementById('departure');
    const returnInput = document.getElementById('return');
    
    // Set return date min based on departure date
    departureInput.addEventListener('change', function() {
        if (this.value) {
            returnInput.min = this.value;
        }
    });
    
    // If departure is already set, update return min
    if (departureInput.value) {
        returnInput.min = departureInput.value;
    }
});
</script>

<?php
// ===== FETCH FLIGHT DETAILS WITH JOIN =====
$query = "
SELECT 
  f.flight_id,
  f.flight_number,
  f.departure_time,
  f.arrival_time,
  f.price,
  a.airline_name,
  a.airline_img,
  d1.city AS departure_city,
  d1.country AS departure_country,
  d2.city AS arrival_city,
  d2.country AS arrival_country
FROM flights f
JOIN airlines a ON f.airline_id = a.airline_id
LEFT JOIN destinations d1 ON f.departure_city_id = d1.destination_id
LEFT JOIN destinations d2 ON f.arrival_city_id = d2.destination_id
ORDER BY f.created_at DESC
LIMIT 3";

$result = mysqli_query($conn, $query);
?>

<!-- ===== Featured Flights ===== -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Featured Flights</h2>
        <div class="row">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // calculate duration
                    $dep_time = new DateTime($row['departure_time']);
                    $arr_time = new DateTime($row['arrival_time']);
                    $duration = $dep_time->diff($arr_time);
                    $duration_str = $duration->h . "h " . $duration->i . "m";
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card flight-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flight-logo me-3">
                                <?php if (!empty($row['airline_img'])): ?>
                                    <img src="airlines/<?php echo htmlspecialchars($row['airline_img']); ?>" alt="Airline" style="object-fit:contain;width:50px;height:50px;border-radius:50%;">
                                <?php else: ?>
                                    <i class="fas fa-plane text-primary fs-3"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flight-info">
                                <h5><?php echo htmlspecialchars($row['departure_city'] . " to " . $row['arrival_city']); ?></h5>
                                <p><?php echo htmlspecialchars($row['airline_name'] . " • " . $row['flight_number']); ?></p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1"><strong>Departure:</strong> <?php echo date('h:i A', strtotime($row['departure_time'])); ?></p>
                                <p class="mb-1"><strong>Arrival:</strong> <?php echo date('h:i A', strtotime($row['arrival_time'])); ?></p>
                                <p class="mb-0"><strong>Duration:</strong> <?php echo $duration_str; ?></p>
                            </div>
                            <div class="text-end">
                                <div class="flight-price"><?php echo number_format($row['price'], 2); ?></div>
                                <a href="flight-details.php?id=<?php echo $row['flight_id']; ?>" class="btn btn-sm btn-primary mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No featured flights available.</p>";
            }
            ?>
        </div>

        <div class="text-center mt-4">
            <a href="search.php" class="btn btn-outline-primary">View All Flights</a>
        </div>
    </div>
</section>


    <!-- Special Offers -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Special Offers</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="offer-card">
                        <div class="offer-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h4>Summer Sale</h4>
                        <p>Get up to 30% off on all flights to European destinations. Book before August 31st.</p>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="offer-card">
                        <div class="offer-icon">
                            <i class="fas fa-suitcase-rolling"></i>
                        </div>
                        <h4>Business Class Deals</h4>
                        <p>Upgrade to business class for 40% less. Limited time offer for select routes.</p>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="offer-card">
                        <div class="offer-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <h4>Group Discounts</h4>
                        <p>Traveling with family or friends? Get 15% off for groups of 4 or more.</p>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Why Choose SkyWings?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Safe & Secure</h4>
                        <p>Your safety is our top priority with industry-leading security measures.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>24/7 Support</h4>
                        <p>Our customer service team is available round the clock to assist you.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h4>Best Prices</h4>
                        <p>We guarantee the best prices with our price match policy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php include 'footer.php'; ?>