<?php
// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {

}

include "connection.php";

$staff_id = 0;
$staff_type = "";
$is_available = 0;
$staff_name = "";

if(isset($_GET["staff_id"])) {
    $staff_id = $_GET["staff_id"];
    
    $sqls = "SELECT * FROM city_staff where id=$staff_id and is_active=1";
    $results = $conn->query($sqls);
    
    if ($results->num_rows > 0) {
        while($rows = $results->fetch_assoc()) {
            $staff_type = $rows["type"];
            $is_available = $rows["is_available"];
            $checked = $rows["is_available"]==1?"checked":"";
            $staff_name = $rows["name"];
        }
    } 
}

// Check if user is logged in
if (!isset($_SESSION['user_name'])) {
    $userid = 0;
    $user_name = $staff_name;
} else {
}

$userid = $_SESSION['user_id'] ?? 0;

// Fetch requests: all if admin (user ID 0), else only own requests.
// NOTE: citycare_users lives in the MASTER DB; ride/request data lives in the
// active city DB. We fetch the ride rows from $conn, then enrich them with
// user names from $master in a second query.
if ($userid == 0) {
    $where = " WHERE r.userid=$userid ";
    if ($staff_type == "Rider") $where = " WHERE r.staff_id=$staff_id ";
    $sql = "SELECT r.*, l.location_en, l.location_bn,
                   st.name AS staff_name, st.mobile_no AS staff_mobile_no
            FROM city_ride_request r
            INNER JOIN distance_based_pricing l ON r.locationid = l.id
            LEFT JOIN city_staff st ON st.id = r.staff_id
            $where
            ORDER BY r.id DESC";
    $result = $conn->query($sql);
} else {
    $sql = "SELECT r.*, l.location_en, l.location_bn,
                   st.name AS staff_name, st.mobile_no AS staff_mobile_no
            FROM city_ride_request r
            LEFT JOIN distance_based_pricing l ON r.locationid = l.id
            LEFT JOIN city_staff st ON st.id = r.staff_id
            WHERE r.userid = ?
            ORDER BY r.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Second pass: build id->full_name map from master for any user referenced.
$rr_rows = [];
$rr_user_ids = [];
if ($result) {
    while ($_r = $result->fetch_assoc()) {
        $rr_rows[] = $_r;
        if (!empty($_r['userid'])) $rr_user_ids[] = (int)$_r['userid'];
    }
}
$rr_user_names = [];
if ($rr_user_ids && $master) {
    $in = implode(',', array_unique(array_map('intval', $rr_user_ids)));
    if ($in !== '') {
        $ur = $master->query("SELECT id, full_name FROM citycare_users WHERE id IN ($in)");
        if ($ur) while ($u = $ur->fetch_assoc()) $rr_user_names[(int)$u['id']] = $u['full_name'];
    }
}
// Expose as a generator-like result array: callers iterate $rr_rows directly.

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Ride Requests | City Care</title>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}
.logo {
    font-size: 22px;
    font-weight: 700;
    color: #6366f1;
}

        /* Simple Header */
        .header-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }

        .header-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        /* Availability Toggle */
        .availability-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* Simple Ride Cards */
        .ride-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .request-number {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #007bff;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
            padding-top: 15px; /* Make room for request number */
        }

        .info-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .info-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            border-radius: 8px;
        }
        .info-icon_img {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            border-radius: 8px;
        }

        .info-icon img {
            width: 25px;
            height: 25px;
        }
        .info-icon_img img {
            width: 50px;
            height: 50px;
            border-radius: 10%;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .price-value {
            font-size: 18px;
            color: #28a745;
            font-weight: 700;
        }

        .type-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .rider-info {
            background: #f0f8ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }

        .rider-avatar {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-right: 15px;
        }

        .form-select {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            width: 100%;
        }

        .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }

        .empty-state {
            background: white;
            border-radius: 10px;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .empty-icon {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-title {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .empty-subtitle {
            color: #666;
            font-size: 14px;
        }

        /* Bottom Navigation */
        .bottom-nav {
            background-color: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            position: fixed;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
        }

        .bottom-nav .row {
            display: flex;
            justify-content: space-around;
            align-items: center;
            text-align: center;
        }

        .bottom-nav .col {
            flex: 1;
        }

        .bottom-nav a {
            text-decoration: none;
            color: #4a4a4a;
            font-size: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .bottom-nav .icon img {
            width: 30px;
            display: block;
        }

        .bottom-nav a.active,
        .bottom-nav a:hover {
            color: #007bff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .card-body {
                padding: 15px;
                padding-top: 15px;
            }
        }

        /* Live Indicator Styles - Now Red */
.live-indicator {
  display: flex;
  align-items: center;

  padding: 10px 30px;
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
  margin-top: 70px; /* Adjust this value as needed */
}

  
  .live-dot {
    width: 8px;
    height: 8px;
    background-color:#28a745;
    border-radius: 50%;
    margin-right: 5px;
    position: relative;
    display: inline-block;
    animation: pulse-red 1.5s infinite;
    
  }
  
  @keyframes pulse-red {
    0% {
      box-shadow: 0 0 0 0 rgba(45, 227, 8, 0.7);
    }
    70% {
      box-shadow: 0 0 0 6px rgba(220, 38, 38, 0);
    }
    100% {
      box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
    }
  }
  
  .live-text {
    color:#28a745;
    font-size: 13px;
    letter-spacing: 0.8px;
  }
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <!-- Bottom Navigation -->
    <?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>

    <div class="container">
       <header class="header">
        <div class="logo">Ride Request List</div>
    </header>

        <!-- Availability Toggle for Riders -->
        <?php if($staff_type == "Rider") { ?>
        <div class="availability-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="info-label">Availability Status</div>
                    <div class="info-value">Currently <?php echo $is_available ? 'Available' : 'Offline'; ?></div>
                </div>
                <label class="switch">
                    <input type="checkbox" class="available-toggle" data-staff-id="<?php echo $staff_id; ?>" <?php echo $checked; ?>>
                    <span class="slider"></span>
                </label>
            </div>
        </div>
        <?php } ?>

        <!-- Ride Request Cards -->
        <div class="row">
         <?php
            if (count($rr_rows) > 0) {
                $total_requests = count($rr_rows);
                $current_number = $total_requests;

                foreach ($rr_rows as $row):
                    $row['user_name'] = $rr_user_names[(int)($row['userid'] ?? 0)] ?? ($row['userName'] ?? 'Walk-in Customer');
                    // Debug: Uncomment the line below to see what keys are available in $row
                    // echo '<pre>'; print_r(array_keys($row)); echo '</pre>';
                    
                    // Only show data for the current user session
                    // Check if user_id exists in row, if not try userid or other common variations
                    $row_user_id = $row['user_id'] ?? $row['userid'] ?? $row['user_ID'] ?? null;
                    $session_user_id = $_SESSION['user_id'] ?? $_SESSION['userid'] ?? $_SESSION['user_ID'] ?? null;
                    
                    // Show all records if we can't determine user filtering, otherwise filter by user
                    $show_record = true;
                    if ($session_user_id && $row_user_id) {
                        $show_record = ($row_user_id == $session_user_id);
                    }
                    
                    if ($show_record):
            ?>
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="ride-card">
                        <div class="request-number">
                            Order No: <?= str_pad($current_number--, 3, '#', STR_PAD_LEFT); ?>
                        </div>
                        <?php if (empty($row['staff_name'])): ?>
    <div class="live-indicator">
        <span class="live-dot"></span>
        <span class="live-text">&nbsp;&nbsp;A Rider Accepting Your Request...</span>
    </div>
<?php endif; ?>

                        
                        <div class="card-body">
                            
                            <div class="info-row">
                               <div class="info-icon_img">
                                    <?php
                                    $userImage = $_SESSION['user_image'] ?? 'img/blank_user.png';
                                    ?>
                                    <img src="<?= htmlspecialchars($userImage); ?>" alt="User">
                                </div>

                                <div class="info-content">
                                    <div class="info-label">Name</div>
                                    <div class="info-value"><?= htmlspecialchars($row['user_name'] ?? 'Walk-in Customer'); ?></div>
                                </div>
                            </div>
                            
                            
                            <div class="info-row">
                                <div class="info-icon">
                                    <img src="img/map.png" alt="Location">
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Location</div>
                                    <div class="info-value"><?= htmlspecialchars($row['location_en'] ?? 'Unknown Location'); ?></div>
                                </div>
                            </div>
                            
                            <div class="info-row">
                                <div class="info-icon">
                                    <img src="img/road.png" alt="Route">
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Trip Type</div>
                                    <div class="info-value">
                                        <span class="type-badge">
                                            <?= ucwords(str_replace("_", " ", $row['ride_type'])); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="info-row">
                                <div class="info-icon">
                                    <img src="img/money.png" alt="Price">
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Fare Amount</div>
                                    <div class="info-value price-value">?<?= number_format($row['price'], 2); ?></div>
                                </div>
                            </div>
                            
                            <?php
             
$datetime= $row['ride_date_time'];                        
// Convert to DateTime object
$date = new DateTime($datetime);

// Format to dd/mm/yyyy h:i:s AM/PM
$formatted = $date->format('d/m/Y h:i:s A');

?>
                            
                            <div class="info-row">
                                <div class="info-icon">
                                    <img src="img/schedule.png" alt="Time">
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Requested Time</div>
                                    <div class="info-value"><?php echo $formatted; ?></div>
                                </div>
                            </div>
                            
                            <?php if ($row['staff_name']): ?>
                            <div class="rider-info">
                                <div class="d-flex align-items-center">
                                    <div class="rider-avatar">
                                        <?= strtoupper(substr($row['staff_name'], 0, 1)); ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="info-label">Assigned Rider</div>
                                        <div class="info-value"><?= htmlspecialchars($row['staff_name']); ?></div>
                                        <div style="color: #666; font-size: 12px;">
                                            <?= htmlspecialchars($row['staff_mobile_no']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="info-row">
                                <div class="info-icon">
                                    <img src="img/person.png" alt="Rider">
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Assignment Status</div>
                                    <div class="info-value" style="color: #ffc107;">Pending Assignment</div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($staff_type == "CallCentre"): ?>
                            <div class="mt-3">
                                <label class="info-label d-block mb-2">Assign Rider</label>
                                <select class='form-select staff-dropdown' data-request-id='<?= $row['id']; ?>'>
                                    <option value=''>Choose a rider...</option>
                                    <?php
                                    // Fetch rider staff
                                    $staff_result = $conn->query("SELECT id, name, prefered_shift FROM city_staff WHERE type = 'Rider' and is_active=1 and is_available=1 order by order_no");
                                    while ($staff = $staff_result->fetch_assoc()) {
                                        $selected = ($staff['id'] == $row['staff_id']) ? 'selected' : '';
                                        $delivery_person = $staff['name'] . " � " . $staff['prefered_shift'];
                                        echo "<option value='{$staff['id']}' $selected>{$delivery_person}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                    endif; // End of user session check
                endforeach;
            } else { 
            ?>
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon">??</div>
                        <h3 class="empty-title">No Active Requests</h3>
                        <p class="empty-subtitle">All ride requests will appear here when they're submitted</p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<Br><br><br></Br>
    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <script>
    $(document).on('change', '.available-toggle', function () {
        var staff_id = $(this).data('staff-id');
        var is_available = $(this).is(':checked') ? 1 : 0;
        var statusText = $(this).closest('.availability-card').find('.info-value');

        $.ajax({
            url: 'API/update_availability.php',
            type: 'POST',
            data: {
                staff_id: staff_id,
                is_available: is_available
            },
            success: function(response) {
                console.log(response);
                statusText.text('Currently ' + (is_available ? 'Available' : 'Offline'));
            },
            error: function(xhr, status, error) {
                alert('Failed to update availability.');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Staff dropdown functionality
        document.querySelectorAll('.staff-dropdown').forEach(function(select) {
            select.addEventListener('change', function () {
                const requestId = this.getAttribute('data-request-id');
                const staffId = this.value;

                if (staffId) {
                    fetch('API/update_staff_rider.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `request_id=${requestId}&staff_id=${staffId}`
                    })
                    .then(response => response.text())
                    .then(data => {
                        // Show success feedback
                        this.style.borderColor = '#28a745';
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to assign rider');
                    });
                }
            });
        });
    });
    </script>
</body>
</html>