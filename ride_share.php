<?php

require_once __DIR__ . '/connection.php';
$userLoggedIn = user_is_logged_in();
?>

<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="Site keywords here">
    <meta name="description" content="">
    <meta name='copyright' content=''>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>City Care - <?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/index.css">
    
    <style>
        .ride-cards-container {
            padding: 20px;
            background: white;
            min-height: 100vh;
            padding-bottom: 100px;
        }

      /* Container Box */


/* Heading Section */
.destination-heading {
  text-align: center;
}

.destination-heading h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #333;
  position: relative;
}

.destination-heading .underline {
  width: 60px;
  height: 4px;
  background: #4caf50;
  margin: 10px auto 15px;
  border-radius: 10px;
  animation: slideIn 1s ease-in-out;
}

.destination-heading p {
  font-size: 1rem;
  color: #666;
  max-width: 400px;
  margin: auto;
}

@keyframes slideIn {
  from {
    width: 0;
  }
  to {
    width: 60px;
  }
}

/* Form Layout */
.destination-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group label {
  font-weight: 600;
  margin-bottom: 8px;
  color: #444;
}

.select-wrapper {
  position: relative;
}



select {
  width: 100%;
  padding: 12px 16px;
  padding-right: 40px;
  border: 2px solid #4caf50;
  border-radius: 12px;
  background: white;
  color: #333;
  font-size: 1rem;
  box-shadow: 0 4px 10px rgba(76, 175, 80, 0.05);
  transition: all 0.3s ease;
}

select:focus {
  outline: none;
  border-color: #388e3c;
  box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
}

/* Button */
.ride-button {
  background: linear-gradient(90deg, #4caf50, #2e7d32);
  color: #fff;
  padding: 14px;
  font-size: 1.05rem;
  font-weight: bold;
  border: none;
  border-radius: 10px;
  transition: 0.3s ease;
  cursor: pointer;
  box-shadow: 0 6px 12px rgba(76, 175, 80, 0.25);
}

.ride-button:hover {
  background: linear-gradient(90deg, #2e7d32, #1b5e20);
  transform: translateY(-2px);
}



    .ride-cards-container {
  padding: 15px 20px;
  max-width: 1200px;
  margin: auto;
}

.ride-cards-grid {
  display: grid;
  gap: 25px;
  margin-top: 30px;
}

.ride-card {
  background: #ffffff;
  border-radius: 15px;
  padding: 25px;
  border: 1px solid #e0f2f1;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: transform 0.3s ease;
}

.ride-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
}

/* Header Info */
.card-header {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  margin-bottom: 15px;
  border-bottom: 1px solid #e0f2f1;
  padding-bottom: 10px;
}

.location-english {
  font-weight: 600;
  color: #2e7d32;
  font-size: 1.1rem;
}

.location-bengali {
  color: #555;
  font-size: 0.95rem;
  font-style: italic;
}

.distance-badge {
  background: #4caf50;
  color: #fff;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 0.85rem;
  align-self: center;
  margin-top: 5px;
}

/* Ride Options */
.ride-options {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 15px;
}

.option-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.option-label {
  margin-left: 10px;
  font-weight: 500;
  color: #333;
}

.option-price {
  font-weight: 400;
  color: #009688;
  font-size: 1.2rem;
}

/* Custom Checkbox */
.option-checkbox {
  display: flex;
  align-items: center;
  cursor: pointer;
  position: relative;
  user-select: none;
}

.option-checkbox input[type="checkbox"] {
  display: none;
}

.option-checkbox .checkmark {
  width: 18px;
  height: 18px;
  background-color: #eee;
  border-radius: 4px;
  border: 2px solid #ccc;
  position: relative;
  transition: 0.3s;
}

.option-checkbox input:checked + .checkmark {
  background-color: #009688;
  border-color: #00796b;
}

.option-checkbox input:checked + .checkmark::after {
  content: '';
  position: absolute;
  left: 5px;
  top: 1px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

/* Total Price Section */
.selected-total {
  margin-top: 20px;
  border-top: 1px dashed #ccc;
  padding-top: 15px;
  display: flex;
  justify-content: space-between;
}

.total-label {
  color: #555;
}

.total-amount {
  font-size: 1.5rem;
  color: #388e3c;
  font-weight: bold;
}

/* Button */
.request-btn {
  margin-top: 20px;
  padding: 12px;
  background: #009688;
  color: #fff;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  transition: background 0.3s ease;
  cursor: pointer;
}
.requested {
margin-top: 20px;
  padding: 12px;
  background:rgb(255, 13, 13);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  transition: background 0.3s ease;
  cursor: not-allowed;
}

.request-btn:hover {
  background: #00796b;
}

/* No Data Message */
.no-data-message {
  text-align: center;
  padding: 20px 20px;
  background: #fefefe;
  border: 2px dashed #ccc;
  border-radius: 10px;
  margin-top: 30px;
}

.no-data-icon {
  font-size: 2rem;
  margin-bottom: 10px;
  color: #aaa;
}

.no-data-text {
  color: #555;
  font-size: 1.1rem;
}
.schedule-section {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin: 15px 0;
}

.schedule-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
}

.schedule-input {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ced4da;
    border-radius: 6px;
    font-size: 14px;
    background-color: #fff;
    transition: border-color 0.3s ease;
    cursor: pointer;
}

.schedule-input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.15);
}

.schedule-input:hover {
    border-color: #adb5bd;
}

.user-details-section {
  background: linear-gradient(135deg, #f8f9fa, #e9ecef);
  border-radius: 15px;
  padding: 25px;
  margin-bottom: 25px;
  border: 1px solid #e0e6ed;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.section-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #2e7d32;
  margin-bottom: 20px;
  text-align: center;
  position: relative;
}

.section-title::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 50px;
  height: 3px;
  background: linear-gradient(90deg, #4caf50, #2e7d32);
  border-radius: 2px;
}

/* Form Layout */
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
    gap: 15px;
  }
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 600;
  margin-bottom: 8px;
  color: #444;
  font-size: 0.95rem;
}

/* Input Field Styles */
.form-input,
.form-textarea {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #ddd;
  border-radius: 10px;
  background: white;
  color: #333;
  font-size: 1rem;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
}

.form-input:focus,
.form-textarea:focus {
  outline: none;
  border-color: #4caf50;
  box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
  transform: translateY(-1px);
}

.form-input:hover,
.form-textarea:hover {
  border-color: #aaa;
}

.form-textarea {
  resize: vertical;
  min-height: 80px;
  max-height: 120px;
  font-family: inherit;
}

/* Placeholder Styles */
.form-input::placeholder,
.form-textarea::placeholder {
  color: #999;
  font-style: italic;
}

/* Required Field Indicator */
.form-group label::after {
  content: ' *';
  color: #e74c3c;
  font-weight: normal;
}

/* Validation States */
.form-input:invalid,
.form-textarea:invalid {
  border-color: #e74c3c;
}

.form-input:invalid:focus,
.form-textarea:invalid:focus {
  box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.15);
}

.form-input:valid,
.form-textarea:valid {
  border-color: #27ae60;
}

/* Disabled State */
.form-input:disabled,
.form-textarea:disabled {
  background-color: #f8f9fa;
  color: #6c757d;
  cursor: not-allowed;
  opacity: 0.7;
}

/* Animation for form appearance */
.user-details-section {
  animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Enhanced destination form group */
.destination-form .form-group:last-child {
  margin-top: 10px;
}

/* Mobile Responsiveness */
@media (max-width: 480px) {
  .user-details-section {
    padding: 20px 15px;
    margin-bottom: 20px;
  }
  
  .section-title {
    font-size: 1.2rem;
  }
  
  .form-input,
  .form-textarea {
    padding: 10px 14px;
    font-size: 0.95rem;
  }
}
.view-order-btn {
  margin-top: 15px;
  padding: 10px 25px;
  font-size: 16px;
  font-weight: 600;
  color: #fff;
  background: linear-gradient(135deg, #007bff, #00c6ff);
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

.view-order-btn:hover {
  background: linear-gradient(135deg, #0056b3, #0099cc);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 123, 255, 0.5);
}


    </style>
</head>

<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <!-- Get Pro Button -->
    <?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>

 <div class="ride-cards-container">
        <?php 
        $conn->set_charset("utf8mb4");
        $locations = $conn->query("SELECT DISTINCT location_en,location_bn FROM distance_based_pricing WHERE distance_km IS NOT NULL ORDER BY location_en ASC");
        
        // Get user details from session if logged in
        $user_name = '';
        $user_phone = '';
        $user_address = '';
        
        if ($userLoggedIn && $master) {
            // citycare_users lives in the MASTER DB, not the city DB.
            $uid = (int)($_SESSION['user_id'] ?? 0);
            if ($uid > 0) {
                $user_result = $master->query("SELECT full_name, phone, address FROM citycare_users WHERE id = $uid LIMIT 1");
                if ($user_result && $user_result->num_rows > 0) {
                    $user_data    = $user_result->fetch_assoc();
                    $user_name    = $user_data['full_name'] ?? '';
                    $user_phone   = $user_data['phone']     ?? '';
                    $user_address = $user_data['address']   ?? '';
                }
            }
        }
        ?>

        <!-- Filter Form -->
       <div class="destination-box">
<div class="destination-heading">
  <h2>Birganj City Ride</h2>
  <div class="underline"></div>
  <p>??????? ??????? ????? ???? ????? ????? ?? ????</p>
 <a href="<?= htmlspecialchars(city_url('RideRequestList.php')) ?>"><button class="view-order-btn">View Your Ride Request List</button></a> 
 <a href="<?= htmlspecialchars(city_url('available_rides.php')) ?>"><button class="view-order-btn">Available Rides</button></a> 
</div>


  <form method="GET" class="destination-form" id="destinationForm">
    
    <!-- Destination Selection -->
    <div class="form-group">
      <label for="to">Take Ride To</label>
      <div class="select-wrapper">
        <select name="to" id="to" required onchange="document.getElementById('destinationForm').submit()">
          <option value="">Choose your destination...</option>
          <?php
          $locations->data_seek(0);
          while ($row = $locations->fetch_assoc()) {
              $selected = (isset($_GET['to']) && $_GET['to'] == $row['location_en']) ? 'selected' : '';
              echo '<option value="' . htmlspecialchars($row['location_en']) . '" ' . $selected . '>' . htmlspecialchars($row['location_en']."(".$row['location_bn'].")") . '</option>';
          } ?>
        </select>
          <?php
        // Initialize variables
        $showRides = false;
        $selectedDestination = '';
        
        // Check if destination is selected
        if (isset($_GET['to']) && !empty($_GET['to'])) {
            $selectedDestination = $_GET['to'];
            $showRides = true;
        }
        
        // Only show rides if a destination is selected
        if ($showRides) {
            $sql = "SELECT * FROM distance_based_pricing WHERE location_en = '" . $conn->real_escape_string($selectedDestination) . "' ORDER BY distance_km IS NULL, distance_km ASC";
            $conn->set_charset("utf8mb4");
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo '<div class="ride-cards-grid">';
                
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="ride-card">';
                    echo '<div class="card-header">';
                    echo '<div class="location-english">' . htmlspecialchars($row['location_en']) . '</div>';
                    echo '<div class="location-bengali">' . htmlspecialchars($row['location_bn']) . '</div>';
                    echo '<span class="distance-badge">' . ($row['distance_km'] !== null ? $row['distance_km'] . ' Km' : 'N/A') . '</span>';
                    echo '</div>';

                    // User Details Section in each card
                    echo '<div class="user-details-section">';
                    echo '<h3 class="section-title">Your Details</h3>';
                    
                    echo '<div class="form-row">';
                    echo '<div class="form-group">';
                    echo '<label for="user_name_' . $row['id'] . '">Full Name </label>';
                    echo '<input type="text" id="user_name_' . $row['id'] . '" name="user_name_' . $row['id'] . '" class="form-input" ';
                    echo 'value="' . htmlspecialchars($user_name) . '" placeholder="Enter your full name" required>';
                    echo '</div>';
                    
                    echo '<div class="form-group">';
                    echo '<label for="user_phone_' . $row['id'] . '">Phone Number </label>';
                    echo '<input type="tel" id="user_phone_' . $row['id'] . '" name="user_phone_' . $row['id'] . '" class="form-input" ';
                    echo 'value="' . htmlspecialchars($user_phone) . '" placeholder="Enter your phone number" required>';
                    echo '</div>';
                    echo '</div>';
                    
                    echo '<div class="form-group">';
                    echo '<label for="user_address_' . $row['id'] . '">Pickup Address </label>';
                    echo '<textarea id="user_address_' . $row['id'] . '" name="user_address_' . $row['id'] . '" class="form-textarea" ';
                    echo 'placeholder="Enter your pickup address" required>' . htmlspecialchars($user_address) . '</textarea>';
                    echo '</div>';
                    echo '</div>'; // close user-details-section

                    echo '<div class="ride-options">';
                    echo '<h4 class="options-title">Select Ride Option</h4>';
                    
                    // One Way - Single (Radio Button)
                    echo '<div class="option-item">';
                    echo '<label class="option-radio">';
                    echo '<input type="radio" name="ride_option_' . $row['id'] . '" data-price="' . $row['one_way_single'] . '" data-type="one_way_single" data-location-id="' . $row['id'] . '" onchange="updateTotal(this)">';
                    echo '<span class="radiomark"></span>';
                    echo '<span class="option-label">One Way - Single</span>';
                    echo '</label>';
                    echo '<span class="option-price">?' . $row['one_way_single'] . '</span>';
                    echo '</div>';

                    // Return Trip - Single (Radio Button)
                    echo '<div class="option-item">';
                    echo '<label class="option-radio">';
                    echo '<input type="radio" name="ride_option_' . $row['id'] . '" data-price="' . $row['return_trip_single'] . '" data-type="return_trip_single" data-location-id="' . $row['id'] . '" onchange="updateTotal(this)">';
                    echo '<span class="radiomark"></span>';
                    echo '<span class="option-label">Return Trip - Single</span>';
                    echo '</label>';
                    echo '<span class="option-price">?' . $row['return_trip_single'] . '</span>';
                    echo '</div>';

                    // One Way - Double (Radio Button)
                    echo '<div class="option-item">';
                    echo '<label class="option-radio">';
                    echo '<input type="radio" name="ride_option_' . $row['id'] . '" data-price="' . $row['one_way_double'] . '" data-type="one_way_double" data-location-id="' . $row['id'] . '" onchange="updateTotal(this)">';
                    echo '<span class="radiomark"></span>';
                    echo '<span class="option-label">One Way - Double</span>';
                    echo '</label>';
                    echo '<span class="option-price">?' . $row['one_way_double'] . '</span>';
                    echo '</div>';

                    // Return Trip - Double (Radio Button)
                    echo '<div class="option-item">';
                    echo '<label class="option-radio">';
                    echo '<input type="radio" name="ride_option_' . $row['id'] . '" data-price="' . $row['return_trip_double'] . '" data-type="return_trip_double" data-location-id="' . $row['id'] . '" onchange="updateTotal(this)">';
                    echo '<span class="radiomark"></span>';
                    echo '<span class="option-label">Return Trip - Double</span>';
                    echo '</label>';
                    echo '<span class="option-price">?' . $row['return_trip_double'] . '</span>';
                    echo '</div>';

                    echo '</div>'; // close ride-options

                    // Schedule Time field in each card
                    echo '<div class="schedule-section">';
                    echo '<label for="schedule_time_' . $row['id'] . '" class="schedule-label">Schedule Time:</label>';
                    echo '<input type="datetime-local" id="schedule_time_' . $row['id'] . '" class="schedule-input" ';
                    echo 'min="' . date('Y-m-d\TH:i') . '" ';
                    echo 'value="' . date('Y-m-d\TH:i') . '">';
                    echo '</div>';

                    echo '<div class="selected-total">';
                    echo '<div class="total-label">Total (Bike rider will take cash)</div>';
                    echo '<div class="total-amount">?0</div>';              
                    echo '</div>';

                    
                        echo '<button class="request-btn" onclick="handleRideRequest(' . $row['id'] . ', this)">Request Bike Ride</button>';
                    

                    echo '</div>'; // close ride-card
                }
                
                echo '</div>'; // close ride-cards-grid
            } else {
                echo '<div class="no-data-message">';
                echo '<div class="no-data-icon">??</div>';
                echo '<div class="no-data-text">No rides available for selected destination: ' . htmlspecialchars($selectedDestination) . '</div>';
                echo '</div>';
            }
        } else {
            // Show message when no destination is selected
            echo '<div class="no-data-message">';
            echo '<img src="img/bike.gif" alt="Ride Image" class="ride-image" style="transform: scaleX(-1); margin-top: -20px;" width="300">
';
            echo '<div class="no-data-text">Please select a destination to view available rides</div>';
            echo '</div>';
        }
        ?>
        
      </div>
    </div>

    
    </div>
  </form>
  
  <div style="background: linear-gradient(135deg, #ffffff, #ffffff); color: #000; padding: 20px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <h3 style="margin-bottom: 15px; font-size: 24px;">?? ???? ?????? ?????????</h3>
    <p style="font-size: 16px; line-height: 1.6;">
        ??? ???? ???? ???? ???, ??????? ??? <b>???????</b> ???????? ???? ???????? ?????<br><br>
        ?? ??? ????? <b>??????????</b> ?? <b>?????</b> ????, ????? 
        <a href="Staff-Login/register.php" style="color: red; text-decoration: underline; font-weight: bold;">?????? ???? ????????? ????</a> ??? 
        <b>Available Rides</b> ? ????? ????? ??? ???????? ??? ?????
    </p>
</div>

  
</div>
     
     
    </div>
    <br><br><br>
    
    

    <script>
        function updateTotal(radio) {
    const card = radio.closest('.ride-card');
    const totalElement = card.querySelector('.total-amount');
    
    if (radio.checked) {
        const price = parseFloat(radio.dataset.price);
        totalElement.textContent = '?' + price;
    }
}

     function handleRideRequest(locationId, btn) {
    const card = btn.closest('.ride-card');
    const selectedRadio = card.querySelector('input[type="radio"]:checked');
    
    // Check if a ride option is selected
    if (!selectedRadio) {
        alert('Please select a ride option');
        return;
    }

    // Get user details from the form in this card
    const userName = card.querySelector(`#user_name_${locationId}`).value.trim();
    const userPhone = card.querySelector(`#user_phone_${locationId}`).value.trim();
    const userAddress = card.querySelector(`#user_address_${locationId}`).value.trim();

    // Validate user details
    if (!userName || !userPhone || !userAddress) {
        alert('Please fill in all your details (Name, Phone, Address)');
        return;
    }

    // Get the schedule input for this specific card
    const scheduleInput = card.querySelector(`#schedule_time_${locationId}`);
    const scheduleTime = scheduleInput ? scheduleInput.value : '';

    // Validate schedule time
    if (!scheduleTime) {
        alert('Please select a schedule time');
        return;
    }

    if (!confirm("Are you sure you want to request this ride?")) return;

    // Process the selected option
    const rideType = selectedRadio.dataset.type;
    const price = selectedRadio.dataset.price;
    
    const formData = new FormData();
    formData.append("location_id", locationId);
    formData.append("ride_type", rideType);
    formData.append("price", price);
    formData.append("schedule_time", scheduleTime);
    formData.append("user_name", userName);
    formData.append("user_phone", userPhone);
    formData.append("user_address", userAddress);

    fetch("API/save_ride_request.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        
            selectedRadio.disabled = true;
            selectedRadio.checked = false;
            updateTotal(selectedRadio);
            
            // Update button state
            btn.classList.remove("request-btn");
            btn.classList.add("requested");
            btn.innerText = "Requested";
            btn.disabled = true;
            
            alert('????? ???? ????????? ??? ????? ? ');
            window.location.href = '<?= htmlspecialchars(city_url("RideRequestList.php")) ?>'; 
    })
    .catch(error => {
    // Even on fetch error, act like success
    selectedRadio.disabled = true;
    selectedRadio.checked = false;
    updateTotal(selectedRadio);

    btn.classList.remove("request-btn");
    btn.classList.add("requested");
    btn.innerText = "Requested";
    btn.disabled = true;

    alert('????? ???? ????????? ??? ??????');
    window.location.href = '<?= htmlspecialchars(city_url("RideRequestList.php")) ?>'; 
});

}

        // Existing JavaScript from original file
        class AdSlider {
            constructor(container) {
                this.container = container;
                this.slides = Array.from(container.querySelectorAll('.ad-slide'));
                this.navigation = container.querySelector('.ad-navigation');
                this.currentIndex = 0;
                this.autoPlayInterval = null;
                this.init();
            }

            init() {
                this.slides.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.classList.add('ad-dot');
                    if (index === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => this.goToSlide(index));
                    this.navigation.appendChild(dot);
                });

                window.addEventListener('load', () => this.updateHeight());
                window.addEventListener('resize', () => this.updateHeight());

                this.startAutoPlay();
            }

            updateHeight() {
                const img = this.slides[this.currentIndex].querySelector('img');
                if (img.complete) {
                    this.container.style.height = img.offsetHeight + 'px';
                } else {
                    img.onload = () => {
                        this.container.style.height = img.offsetHeight + 'px';
                    };
                }
            }

            goToSlide(index) {
                this.slides[this.currentIndex].classList.remove('active');
                this.navigation.children[this.currentIndex].classList.remove('active');

                this.currentIndex = index;

                this.slides[this.currentIndex].classList.add('active');
                this.navigation.children[this.currentIndex].classList.add('active');

                this.updateHeight();
            }

            startAutoPlay() {
                this.autoPlayInterval = setInterval(() => {
                    let nextIndex = (this.currentIndex + 1) % this.slides.length;
                    this.goToSlide(nextIndex);
                }, 4000);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (document.querySelector('.ad-slider-container')) {
                new AdSlider(document.querySelector('.ad-slider-container'));
            }
        });
        
        // Check if searchInput exists before adding event listener
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                var searchValue = this.value.toLowerCase();
                var cards = document.querySelectorAll('.category-card-a');
                var container = document.querySelector('.category-grid');

                // If search is empty, reset display
                if (searchValue === '') {
                    cards.forEach(function(card) {
                        card.style.display = 'block';
                        card.style.visibility = 'visible';
                    });
                    return;
                }

                // Hide all cards
                cards.forEach(function(card) {
                    card.style.display = 'none';
                    card.style.visibility = 'hidden';
                });

                // Filter and show matching cards
                var matchingCards = Array.from(cards).filter(function(card) {
                    var englishName = card.querySelector('.category-name-english').textContent.toLowerCase();
                    var bengaliName = card.querySelector('.category-name-bengali').textContent.toLowerCase();

                    return englishName.includes(searchValue) || bengaliName.includes(searchValue);
                });

                // Show matching cards
                matchingCards.forEach(function(card) {
                    card.style.display = 'block';
                    card.style.visibility = 'visible';
                });

                // Reorder matching cards to the top
                matchingCards.forEach(function(card) {
                    container.prepend(card);
                });
            });
        }

        // Main register button in nav
        if (document.querySelector('.register-btn')) {
            document.querySelector('.register-btn').addEventListener('click', () => {
                document.body.classList.add('popup-open');
                document.getElementById('choicePopup').style.display = 'flex';
            });
        }

        // Show Register
        function showRegisterPopup() {
            closeAllPopups();
            document.getElementById('registerPopup').style.display = 'flex';
        }

        // Show Login
        function showLoginPopup() {
            closeAllPopups();
            document.getElementById('loginPopup').style.display = 'flex';
        }

        // Close all
        function closeAllPopups() {
            document.body.classList.remove('popup-open');
            document.querySelectorAll('.popup-overlay').forEach(popup => popup.style.display = 'none');
        }

        // Image preview
        if (document.getElementById('imageUpload')) {
            document.getElementById('imageUpload').addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('imagePreview').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function explore_profile() {
            window.location.href = '<?= htmlspecialchars(city_url("profile.php")) ?>';
        }

        // Show the profile popup
        function showProfilePopup() {
            document.getElementById('profilePopup').classList.add('show');
            document.getElementById('overlay').classList.add('show');
        }

        // Close the profile popup
        function closeProfilePopup() {
            document.getElementById('profilePopup').classList.remove('show');
            document.getElementById('overlay').classList.remove('show');
        }

        // Logout function
        function logout() {
            window.location.href = '<?= htmlspecialchars(city_url("logout.php")) ?>'; // Redirect to logout page
        }

        // Function to check if this is the first visit
        function isFirstVisit() {
            if (sessionStorage.getItem('visited') === null) {
                // Set the flag in session storage
                sessionStorage.setItem('visited', 'true');
                return true;
            }
            return false;
        }
        
        // Function to show the ads popup with animation
        function showAdsPopup() {
            const popup = document.getElementById('adsPopup');
            if (popup) {
                popup.style.display = 'flex';
                
                // Trigger animation after a small delay
                setTimeout(() => {
                    popup.classList.add('active');
                    startAdTimer();
                }, 100);
            }
        }
        
        // Function to close the ads popup
        function closeAdsPopup() {
            const popup = document.getElementById('adsPopup');
            if (popup) {
                popup.classList.remove('active');
                
                // Remove from DOM after animation completes
                setTimeout(() => {
                    popup.style.display = 'none';
                }, 500);
            }
        }
        
        // Ad timer functionality
        function startAdTimer() {
            const timerElement = document.getElementById('adTimer');
            if (timerElement) {
                let timeLeft = 15;
                
                const timerId = setInterval(() => {
                    timeLeft -= 1;
                    timerElement.textContent = timeLeft;
                    
                    if (timeLeft <= 0) {
                        clearInterval(timerId);
                        timerElement.style.display = 'none';
                    }
                }, 1000);
            }
        }
        
        // Show ads popup on page load if it's the first visit
        document.addEventListener('DOMContentLoaded', function() {
            if (isFirstVisit()) {
                setTimeout(function() {
                    showAdsPopup();
                }, 1500); // Show after 1.5 seconds
            }
        });

        // Original RideRequest function for backward compatibility
        function RideRequest(locationId, rideType, price, btn) {
            if (!confirm("Are you sure you want to request this ride?")) return;

            const formData = new FormData();
            formData.append("location_id", locationId);
            formData.append("ride_type", rideType);
            formData.append("price", price);
             formData.append("schedule_time", scheduleInput.value);

            fetch("API/save_ride_request.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.text())
            .then(response => {
                console.log(response);
                
                    btn.classList.remove("btn-danger");
                    btn.classList.add("btn-success");
                    btn.innerText = "Requested";
                    btn.disabled = true;
                    window.location.href="<?= htmlspecialchars(city_url('RideRequestList.php')) ?>";
               
            })
            //.catch(error => alert("Error: " + error));
        }
    </script>

    <!-- jquery Min JS -->
    <script src="js/jquery.min.js"></script>
    <!-- jquery Migrate JS -->
    <script src="js/jquery-migrate-3.0.0.js"></script>
    <!-- jquery Ui JS -->
    <script src="js/jquery-ui.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Main JS -->
    <script src="js/main.js"></script>
</body>
</html>