<?php
include "connection.php"; // your DB connection file

$sql = "SELECT * FROM city_available_rides ORDER BY id DESC";
$result = $conn->query($sql);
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

    .ride-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .ride-card {
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        margin: 20px auto;
        max-width: 400px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
        color: #333;
        overflow: hidden;
    }

    .ride-card:hover {
        transform: translateY(-5px);
    }

    .ride-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .ride-detail {
        color: #555;
        font-size: 0.95rem;
        margin-bottom: 6px;
    }

    .ride-time {
        font-size: 0.85rem;
        color: #777;
    }

    .container {
        max-width: 1500px;
        margin: 0 auto;
        padding: 20px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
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

    input:checked+.slider {
        background-color: #2196F3;
    }

    input:checked+.slider:before {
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
        padding-top: 15px;
        /* Make room for request number */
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
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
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
        margin-top: 70px;
        /* Adjust this value as needed */
    }


    .live-dot {
        width: 8px;
        height: 8px;
        background-color: #28a745;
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
        color: #28a745;
        font-size: 13px;
        letter-spacing: 0.8px;
    }

    .ride-image {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 12px;
    }
    </style>
</head>

<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <!-- Bottom Navigation -->
    <?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>

    <div class="container">
        <header class="header">
            <div class="logo">Available Rides <div>
        </header>
        <h6> ??? ????? <b>??????????</b> ?? <b>?????</b> ????, ????? 
        <a href="Staff-Login/register.php" style="color: #FFC107; text-decoration: underline; font-weight: bold;">?????? ???? ????????? ????</a> ??? 
        ????? ??? ???????? ??? ?????</h6>
        <div class="ride-container">

            <?php 

           // Join city_staff so we can show actual rider name/contact/image.
           $sql = "SELECT r.id, r.rider_id, r.destination, r.ride_datetime,
                          r.description, r.entry_date, r.ride_type,
                          s.name AS rider_name, s.mobile_no AS rider_mobile,
                          s.image AS rider_image
                   FROM city_available_rides r
                   LEFT JOIN city_staff s ON s.id = r.rider_id
                   WHERE r.is_active = 1
                   ORDER BY r.ride_datetime ASC";
           $result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $formattedDate = date("Y-m-d h:i A", strtotime($row['ride_datetime']));
        $img = $row['rider_image'] ?? '';
        $riderImg = $img
            ? (strpos($img,'http')===0 ? $img : 'uploads/staff/'.$img)
            : 'img/bike.gif';
        $riderName    = $row['rider_name']   ?: ('Rider #' . (int)$row['rider_id']);
        $riderMobile  = $row['rider_mobile'] ?: '�';
        $vehicleLabel = $row['ride_type']    ?: 'Bike';
        echo '
<div class="ride-card" style="
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    margin: 15px 0;
    background-color: #fff;
    max-width: 500px;
    font-family: Arial, sans-serif;
">
    <img src="' . htmlspecialchars($riderImg) . '"
        alt="Rider Image" class="ride-image" style="
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
    ">
    <div class="ride-content" style="padding: 15px;">
        <div class="ride-title" style="
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        ">
            Destination: ' . htmlspecialchars($row['destination']) . '
        </div>
        <div class="ride-detail" style="
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 6px;
        ">
            <strong>Name:</strong> ' . htmlspecialchars($riderName) . '
        </div>
        <div class="ride-detail" style="
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 6px;
        ">
            <strong>Contact:</strong> <a href="tel:' . htmlspecialchars($riderMobile) . '">' . htmlspecialchars($riderMobile) . '</a>
        </div>
        <div class="ride-detail" style="
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 6px;
        ">
            <strong>Journey Time:</strong> ' . $formattedDate . '
        </div>
        <div class="ride-detail" style="
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 6px;
        ">
            <strong>Vehicle Type:</strong> ' . htmlspecialchars($vehicleLabel) . '
        </div>
        <div class="ride-detail" style="
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 0;
        ">
            <strong>Description:</strong> ' . htmlspecialchars($row['description'] ?? '') . '
        </div>
    </div>
</div>';

    }
} else {
    echo "<p>No available rides.</p>";
}

           ?>




            <Br><br><br></Br>
            <!-- Scripts -->
            <script src="js/jquery.min.js"></script>
            <script src="js/bootstrap.min.js"></script>

            <script>
            $(document).on('change', '.available-toggle', function() {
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

            document.addEventListener('DOMContentLoaded', function() {
                // Staff dropdown functionality
                document.querySelectorAll('.staff-dropdown').forEach(function(select) {
                    select.addEventListener('change', function() {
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
