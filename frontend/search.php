<?php
include 'db.php';
// include 'auth_check.php';
include 'header.php'; ?>



<style>
    /* Search Page Specific Styles */
    .page-header {
        background: linear-gradient(rgba(30, 136, 229, 0.9), rgba(13, 71, 161, 0.9)), url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=1474&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0 60px;
        text-align: center;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .page-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Search Form Styling */
    .search-form-container {
        background-color: var(--white);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-top: -40px;
        position: relative;
        z-index: 10;
        margin-bottom: 50px;
    }

    .search-tabs {
        border-bottom: 2px solid var(--light-blue);
        margin-bottom: 25px;
    }

    .search-tab {
        padding: 12px 25px;
        background: none;
        border: none;
        font-weight: 600;
        color: var(--text-dark);
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }

    .search-tab.active {
        color: var(--primary-blue);
        border-bottom-color: var(--primary-blue);
    }

    .search-tab:hover {
        color: var(--primary-blue);
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.25);
    }

    .btn-search {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        transition: all 0.3s;
    }

    .btn-search:hover {
        background-color: var(--dark-blue);
        border-color: var(--dark-blue);
        transform: translateY(-2px);
    }

    /* Filter Section */
    .filter-section {
        background-color: var(--light-blue);
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 30px;
    }

    .filter-title {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        font-size: 1.2rem;
    }

    .filter-group {
        margin-bottom: 20px;
    }

    .filter-group:last-child {
        margin-bottom: 0;
    }

    .filter-label {
        font-weight: 500;
        margin-bottom: 10px;
        display: block;
    }

    .form-check-label {
        font-weight: 400;
    }

    /* Results Section */
    .results-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .results-count {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 1.1rem;
    }

    .sort-select {
        max-width: 200px;
    }

    /* Flight Cards */
    .flight-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        margin-bottom: 25px;
        overflow: hidden;
    }

    .flight-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .flight-card-header {
        background-color: var(--light-blue);
        padding: 15px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .flight-card-body {
        padding: 25px;
    }

    .airline-info {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .airline-logo {
        width: 50px;
        height: 50px;
        background-color: var(--light-blue);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .airline-name {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .flight-number {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .flight-route {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding: 20px 0;
        border-bottom: 1px dashed #dee2e6;
    }

    .route-segment {
        text-align: center;
        flex: 1;
    }

    .city-name {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .airport-code {
        color: var(--primary-blue);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .flight-time {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .flight-date {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .flight-duration {
        text-align: center;
        flex: 1;
        position: relative;
    }

    .duration-line {
        height: 2px;
        background-color: var(--primary-blue);
        position: relative;
        margin: 20px 0;
    }

    .duration-line:before {
        content: '';
        position: absolute;
        left: 0;
        top: -4px;
        width: 10px;
        height: 10px;
        background-color: var(--primary-blue);
        border-radius: 50%;
    }

    .duration-line:after {
        content: '✈';
        position: absolute;
        right: 0;
        top: -12px;
        color: var(--primary-blue);
        font-size: 1.2rem;
    }

    .duration-text {
        font-weight: 600;
        color: var(--text-dark);
    }

    .flight-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
    }

    .flight-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-blue);
    }

    .seats-available {
        color: #28a745;
        font-weight: 500;
    }

    .btn-book {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .btn-book:hover {
        background-color: var(--dark-blue);
        border-color: var(--dark-blue);
        transform: translateY(-2px);
    }

    /* No Results State */
    .no-results {
        text-align: center;
        padding: 60px 20px;
    }

    .no-results-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .no-results-title {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .no-results-text {
        color: #6c757d;
        max-width: 500px;
        margin: 0 auto 25px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .flight-route {
            flex-direction: column;
            text-align: center;
        }

        .route-segment,
        .flight-duration {
            margin-bottom: 15px;
        }

        .flight-details {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .results-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .sort-select {
            max-width: 100%;
        }
    }
</style>


<?php
// Alternative to FILTER_SANITIZE_STRING
function sanitizeString($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Backend Search Logic
$flights = [];
$error = "";
$searchParams = [];

// Get and sanitize parameters
$from = filter_input(INPUT_GET, 'from', FILTER_SANITIZE_NUMBER_INT);
$to = filter_input(INPUT_GET, 'to', FILTER_SANITIZE_NUMBER_INT);
$departureDate = isset($_GET['departure']) ? sanitizeString($_GET['departure']) : '';
$returnDate = isset($_GET['return']) ? sanitizeString($_GET['return']) : '';
$travelers = filter_input(INPUT_GET, 'travelers', FILTER_SANITIZE_NUMBER_INT) ?: 1;
$class = isset($_GET['class']) ? sanitizeString($_GET['class']) : 'economy';

// Store search parameters for display
$searchParams = [
    'from' => $from,
    'to' => $to,
    'departure' => $departureDate,
    'return' => $returnDate,
    'travelers' => $travelers,
    'class' => $class
];

// Basic validation
if ($from && $to) {
    // Ensure from ≠ to
    if ($from == $to) {
        $error = "Departure and arrival cities cannot be the same.";
    } elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $departureDate)) {
        $error = "Please select a valid departure date.";
    } else {
        // Get city names for display
        $fromCity = $toCity = "";
        $cityQuery = "SELECT city FROM destinations WHERE destination_id IN (?, ?)";
        if ($stmt = $conn->prepare($cityQuery)) {
            $stmt->bind_param("ii", $from, $to);
            $stmt->execute();
            $result = $stmt->get_result();
            $cities = $result->fetch_all(MYSQLI_ASSOC);
            if (count($cities) == 2) {
                $fromCity = $cities[0]['city'];
                $toCity = $cities[1]['city'];
            }
            $stmt->close();
        }

        // SQL Query for flights
        $sql = "SELECT 
                    f.flight_id, f.flight_number, f.price, f.available_seats,
                    f.departure_time, f.arrival_time, f.airline_id,
                    a.airline_name, a.airline_img, a.airline_code,
                    d1.city AS from_city, d1.airport_code AS from_code,
                    d2.city AS to_city, d2.airport_code AS to_code,
                    TIMESTAMPDIFF(MINUTE, f.departure_time, f.arrival_time) AS duration_minutes
                FROM flights f
                JOIN airlines a ON f.airline_id = a.airline_id
                JOIN destinations d1 ON f.departure_city_id = d1.destination_id
                JOIN destinations d2 ON f.arrival_city_id = d2.destination_id
                WHERE f.departure_city_id = ? 
                  AND f.arrival_city_id = ?
                  AND DATE(f.departure_time) = ? 
                  AND f.available_seats >= ?
                ORDER BY f.price ASC, f.departure_time ASC";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iisi", $from, $to, $departureDate, $travelers);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $flights = $result->fetch_all(MYSQLI_ASSOC);
            } else {
                $error = "No flights found for the selected route and date.";
            }
            $stmt->close();
        } else {
            $error = "Query preparation failed: " . $conn->error;
        }
    }
}
?>


<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Find Your Perfect Flight</h1>
        <p class="page-subtitle">Search and compare flights from hundreds of airlines to find the best deals for your journey</p>
    </div>
</section>

<!-- Main Content -->
<div class="container">
    <!-- Search Form -->
    <div class="search-form-container">
        <div class="search-tabs">
            <button class="search-tab active">Round Trip</button>
            <button class="search-tab">One Way</button>
            <button class="search-tab">Multi-City</button>
        </div>

        <form id="flightSearchForm" action="search.php" method="GET">
            <div class="row g-4">
                <!-- From Location -->
                <div class="col-md-6 col-lg-3">
                    <label for="from" class="form-label">From</label>
                    <?php
                    $destQuery = "SELECT destination_id, city, airport_code FROM destinations ORDER BY city ASC";
                    $destinations = $conn->query($destQuery);
                    ?>
                    <select class="form-select" id="from" name="from" required>
                        <option value="">Select departure city</option>
                        <?php while ($row = $destinations->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['destination_id']) ?>" 
                                <?= ($searchParams['from'] == $row['destination_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['city']) ?> (<?= htmlspecialchars($row['airport_code']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- To Location -->
                <div class="col-md-6 col-lg-3">
                    <label for="to" class="form-label">To</label>
                    <?php
                    $destinations->data_seek(0); // Reset pointer
                    ?>
                    <select class="form-select" id="to" name="to" required>
                        <option value="">Select arrival city</option>
                        <?php while ($row = $destinations->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['destination_id']) ?>" 
                                <?= ($searchParams['to'] == $row['destination_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['city']) ?> (<?= htmlspecialchars($row['airport_code']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Departure Date -->
                <div class="col-md-6 col-lg-2">
                    <label for="departure" class="form-label">Departure</label>
                    <input type="date" class="form-control" id="departure" name="departure" 
                           value="<?= htmlspecialchars($searchParams['departure']) ?>" 
                           min="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- Return Date -->
                <div class="col-md-6 col-lg-2">
                    <label for="return" class="form-label">Return</label>
                    <input type="date" class="form-control" id="return" name="return" 
                           value="<?= htmlspecialchars($searchParams['return']) ?>"
                           min="<?= $searchParams['departure'] ?: date('Y-m-d') ?>">
                </div>

                <!-- Travelers -->
                <div class="col-md-6 col-lg-1">
                    <label for="travelers" class="form-label">Travelers</label>
                    <select class="form-select" id="travelers" name="travelers">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>" <?= ($searchParams['travelers'] == $i) ? 'selected' : '' ?>>
                                <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Class -->
                <div class="col-md-6 col-lg-1">
                    <label for="class" class="form-label">Class</label>
                    <select class="form-select" id="class" name="class">
                        <option value="economy" <?= ($searchParams['class'] == 'economy') ? 'selected' : '' ?>>Economy</option>
                        <option value="premium" <?= ($searchParams['class'] == 'premium') ? 'selected' : '' ?>>Premium</option>
                        <option value="business" <?= ($searchParams['class'] == 'business') ? 'selected' : '' ?>>Business</option>
                        <option value="first" <?= ($searchParams['class'] == 'first') ? 'selected' : '' ?>>First</option>
                    </select>
                </div>

                <!-- Search Button -->
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-search">
                        <i class="fas fa-search me-2"></i>Search Flights
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Section -->
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="filter-section">
                <h4 class="filter-title">Filters</h4>

                <!-- Price Range -->
                <div class="filter-group">
                    <label class="filter-label">Price Range</label>
                    <div class="mb-2">
                        <span id="priceRangeValue">15000 - 2000</span>
                    </div>
                    <input type="range" class="form-range" id="priceRange" min="15000" max="50000" step="1000" value="20000">
                </div>

                <!-- Airlines Filter -->
                <div class="filter-group">
                    <label class="filter-label">Airlines</label>
                    <?php
                    $airlineQuery = "SELECT DISTINCT a.airline_id, a.airline_name 
                                   FROM airlines a 
                                   JOIN flights f ON a.airline_id = f.airline_id 
                                   ORDER BY a.airline_name";
                    $airlines = $conn->query($airlineQuery);
                    
                    if ($airlines && $airlines->num_rows > 0) {
                        while ($airline = $airlines->fetch_assoc()) {
                            echo '<div class="form-check">
                                    <input class="form-check-input airline-filter" type="checkbox" id="airline_' . $airline['airline_id'] . '" value="' . $airline['airline_id'] . '" checked>
                                    <label class="form-check-label" for="airline_' . $airline['airline_id'] . '">' . htmlspecialchars($airline['airline_name']) . '</label>
                                  </div>';
                        }
                    }
                    ?>
                </div>

                <!-- Reset Filters Button -->
                <button class="btn btn-outline-primary w-100 mt-3" id="resetFilters">Reset Filters</button>
            </div>
        </div>

        <!-- Flight Results -->
        <div class="col-lg-9">
            <!-- Results Header -->
            <div class="results-header">
                <div class="results-count">
                    <?php if (!empty($flights)): ?>
                        Showing <?= count($flights) ?> flights from <?= htmlspecialchars($fromCity) ?> to <?= htmlspecialchars($toCity) ?>
                    <?php elseif ($from && $to): ?>
                        No flights found for your search criteria
                    <?php else: ?>
                        Search for flights
                    <?php endif; ?>
                </div>
                <div>
                    <select class="form-select sort-select" id="sortResults">
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="duration_asc">Duration: Shortest</option>
                        <option value="departure_asc">Departure: Earliest</option>
                    </select>
                </div>
            </div>

            <!-- Flight Results List -->
            <div id="flightResults">
                <?php if (!empty($error)): ?>
                    <div class="no-results">
                        <div class="no-results-icon"><i class="fas fa-plane-slash"></i></div>
                        <div class="no-results-title">No Flights Found</div>
                        <p class="no-results-text"><?= htmlspecialchars($error) ?></p>
                        <a href="index.php" class="btn btn-primary">Search Again</a>
                    </div>

                <?php elseif (!empty($flights)): ?>
                    <?php foreach ($flights as $flight): 
                        $duration_hours = floor($flight['duration_minutes'] / 60);
                        $duration_minutes = $flight['duration_minutes'] % 60;
                    ?>
                        <div class="card flight-card" data-airline="<?= $flight['airline_id'] ?>" data-price="<?= $flight['price'] ?>">
                            <div class="flight-card-body">
                                <div class="airline-info">
                                    <div class="airline-logo">
                                        <?php if (!empty($flight['airline_img'])): ?>
                                            <img src="airlines/<?= htmlspecialchars($flight['airline_img']) ?>" alt="<?= htmlspecialchars($flight['airline_name']) ?>" width="50" height="50" style="object-fit:contain">
                                        <?php else: ?>
                                            <i class="fas fa-plane text-primary"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="airline-name"><?= htmlspecialchars($flight['airline_name']) ?></div>
                                        <div class="flight-number"><?= htmlspecialchars($flight['flight_number']) ?> • <?= htmlspecialchars($flight['airline_code']) ?></div>
                                    </div>
                                </div>

                                <div class="flight-route">
                                    <div class="route-segment">
                                        <div class="flight-time"><?= date("H:i", strtotime($flight['departure_time'])) ?></div>
                                        <div class="city-name"><?= htmlspecialchars($flight['from_city']) ?></div>
                                        <div class="airport-code"><?= htmlspecialchars($flight['from_code']) ?></div>
                                        <div class="flight-date"><?= date("M j, Y", strtotime($flight['departure_time'])) ?></div>
                                    </div>
                                    <div class="flight-duration">
                                        <div class="duration-text"><?= $duration_hours ?>h <?= $duration_minutes ?>m</div>
                                        <div class="duration-line"></div>
                                        <div class="duration-type">Nonstop</div>
                                    </div>
                                    <div class="route-segment">
                                        <div class="flight-time"><?= date("H:i", strtotime($flight['arrival_time'])) ?></div>
                                        <div class="city-name"><?= htmlspecialchars($flight['to_city']) ?></div>
                                        <div class="airport-code"><?= htmlspecialchars($flight['to_code']) ?></div>
                                        <div class="flight-date"><?= date("M j, Y", strtotime($flight['arrival_time'])) ?></div>
                                    </div>
                                </div>

                                <div class="flight-details">
                                    <div>
                                        <div class="flight-price">$<?= htmlspecialchars(number_format($flight['price'], 2)) ?></div>
                                        <div class="seats-available text-success">
                                            <i class="fas fa-chair me-1"></i><?= htmlspecialchars($flight['available_seats']) ?> seats available
                                        </div>
                                    </div>
                                    <div>
                                        <a href="flight-details.php?id=<?= $flight['flight_id'] ?>" class="btn btn-book">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon"><i class="fas fa-search"></i></div>
                        <div class="no-results-title">Search for Flights</div>
                        <p class="no-results-text">Use the search form above to find available flights for your journey.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date inputs
        const departureInput = document.getElementById('departure');
        const returnInput = document.getElementById('return');
        
        departureInput.addEventListener('change', function() {
            if (this.value) {
                returnInput.min = this.value;
                if (returnInput.value && returnInput.value < this.value) {
                    returnInput.value = this.value;
                }
            }
        });

        // Price range filter
        const priceRange = document.getElementById('priceRange');
        const priceRangeValue = document.getElementById('priceRangeValue');
        
        priceRange.addEventListener('input', function() {
            priceRangeValue.textContent = `$0 - $${this.value}`;
            filterFlights();
        });

        // Airline filters
        const airlineFilters = document.querySelectorAll('.airline-filter');
        airlineFilters.forEach(filter => {
            filter.addEventListener('change', filterFlights);
        });

        // Sort functionality
        const sortSelect = document.getElementById('sortResults');
        sortSelect.addEventListener('change', sortFlights);

        // Reset filters
        document.getElementById('resetFilters').addEventListener('click', function() {
            priceRange.value = 2000;
            priceRangeValue.textContent = '$0 - $2000';
            airlineFilters.forEach(filter => filter.checked = true);
            sortSelect.value = 'price_asc';
            filterFlights();
        });

        function filterFlights() {
            const maxPrice = parseInt(priceRange.value);
            const selectedAirlines = Array.from(airlineFilters)
                .filter(filter => filter.checked)
                .map(filter => filter.value);
            
            const flightCards = document.querySelectorAll('.flight-card');
            
            flightCards.forEach(card => {
                const price = parseFloat(card.dataset.price);
                const airline = card.dataset.airline;
                
                const priceMatch = price <= maxPrice;
                const airlineMatch = selectedAirlines.includes(airline);
                
                if (priceMatch && airlineMatch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function sortFlights() {
            const sortBy = sortSelect.value;
            const container = document.getElementById('flightResults');
            const flightCards = Array.from(container.querySelectorAll('.flight-card'));
            
            flightCards.sort((a, b) => {
                switch(sortBy) {
                    case 'price_asc':
                        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    case 'price_desc':
                        return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                    case 'departure_asc':
                        // You would need to store departure time in data attribute for this
                        return 0; // Implement based on your needs
                    default:
                        return 0;
                }
            });
            
            // Reappend sorted cards
            flightCards.forEach(card => container.appendChild(card));
        }
    });
</script>

<?php 
// $conn->close();
include 'footer.php'; 
?>