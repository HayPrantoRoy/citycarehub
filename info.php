<?php
require_once __DIR__ . '/connection.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
if ($category_id > 0 && $conn) {
    $conn->query("UPDATE cty_category SET view_count = view_count + 1 WHERE id = $category_id");
}

$category_name = '';
if ($category_id > 0 && $conn) {
    $r = $conn->query("SELECT name FROM cty_category WHERE id = $category_id LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) $category_name = $row['name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="css/info.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="icon" type="image/x-icon" href="img/logo.png">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <title>Shop info</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

<!-- Modal Structure -->
    <div id="descriptionModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <p id="descriptionText"></p>
        </div>
    </div>
<!-- Get Pro Button -->
<?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>
  <div class="container">
    <div class="pharmacy-grid"> 
    
           <?php  
           
// Resolve an image path against /uploads/shops, /uploads, then /img.
function imageExists($url) {
    if (!$url) return false;
    if (strpos($url, 'http') === 0) {
        $h = @get_headers($url);
        return is_array($h) && strpos($h[0], '200') !== false;
    }
    return file_exists(__DIR__ . '/' . ltrim($url, '/'));
}

$sql = "SELECT * FROM City_Info WHERE category_id = $category_id AND is_active = 1 ORDER BY like_count DESC";
$result = $conn ? $conn->query($sql) : false;
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $imageName = $row['image'] ?? '';
    $candidates = [
        'uploads/shops/' . $imageName,
        'uploads/'       . $imageName,
        'img/'           . $imageName,
    ];
    $imageUrl = 'img/NoImage.jpg';
    if ($imageName) {
        foreach ($candidates as $u) {
            if (imageExists($u)) { $imageUrl = $u; break; }
        }
    }

      echo ' <div class="pharmacy-card">
        <div class="card-image">
            <img src="'.htmlspecialchars($imageUrl).'" alt="Image">
          <div class="card-badge" style="display:none;">Open 24/7</div>
        </div>                
        <div class="card-content">
          <h3 class="shop-name">'.htmlspecialchars($row["shop_name"] ?? '').'</h3>
          <div class="shop-info">
            <div class="info-item">
              <img src="img/broker.png" width="20px">
              <span>'.htmlspecialchars($row["owner_name"] ?? '').'</span>
            </div>
            <div class="info-item">
              <img src="img/phone_call.png" width="20px">
              <span>'.htmlspecialchars($row["mobile_no"] ?? '').'</span>
            </div>
            <div class="info-item">
              <img src="img/map.png" width="20px">
              <span>'.htmlspecialchars($row["address"] ?? '').'</span>
            </div>
          </div>
         
          <div class="card-actions">
            <div class="action-icon like-button" infoid='.$row["id"].'>
              <img src="img/like.png" alt="Prescriptions" style="width: 20px !important">
              <span class="like-count">'.$row["like_count"].'</span>
            </div>
            <div class="action-icon" onclick="ShowDescription(\''.addslashes($row["description"]).'\')">
              <img src="img/search.png" alt="Directions">
            </div>
            <a target="_blank" href="https://www.google.com/search?q=Birganj+'.$row["shop_name"].'"><div class="action-icon">
              <img src="img/google-maps.png" alt="Call">
            </div></a>
<div class="action-icon">
  <a href="tel:'.$row["mobile_no"].'">
    <img src="img/telephone.png" alt="Call">
  </a>
</div>
          </div>
        </div>
        <div class="card-wave"></div>
      </div>';
    
  }
}   ?>
     <?php
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
?>
<div class="add-card-button">
  <div class="add-icon">
    <i class="fas fa-plus"></i>
  </div>
  <span>Add New Information</span>
</div>

<!-- Modal Popup Form with Quadrilateral Image Area -->
<div class="modal-overlay" id="addCardModal">
  <div class="modal-container">
    
    <!-- Image Upload Area (Quadrilateral) -->
    <div class="image-upload-container">
      <div class="quadrilateral-image-area" id="imagePreviewArea">
        <div class="placeholder-content">
          <i class="fas fa-image"></i>
          <p>Upload Image</p>
        </div>
        <img src="" alt="Preview" class="preview-image">
      </div>
      <label for="listingImage" class="upload-image-btn">
        <i class="fas fa-camera"></i>
        <span>Add Image</span>
      </label>
      <input type="file" id="listingImage" name="image" accept="image/*" class="hidden-file-input">
    </div>
    
    <div class="modal-header">
      <h3>Add New Card</h3>
      <button class="close-modal"><i class="fas fa-times"></i></button>
    </div>
    
    <div class="modal-body">
      <form id="addListingForm" action="submit_card.php" method="POST" enctype="multipart/form-data">
        <!-- Hidden category_id -->
        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">

        <div class="form-group">
          <label for="listingName">Business Name</label>
          <div class="input-with-icon">
            <i class="fas fa-store"></i>
            <input type="text" id="listingName" name="shop_name" placeholder="Enter business or institution name" required>
          </div>
        </div>

        <div class="form-group">
          <label for="contactPerson">Contact Person</label>
          <div class="input-with-icon">
            <i class="fas fa-user"></i>
            <input type="text" id="contactPerson" name="owner_name" placeholder="Enter contact person name" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="phoneNumber">Phone Number</label>
          <div class="input-with-icon">
            <i class="fa-solid fa-phone-volume"></i>
            <input type="tel" id="phoneNumber" name="mobile_no" placeholder="Enter phone number" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="address">Address</label>
          <div class="input-with-icon">
            <i class="fas fa-map-marker-alt"></i>
            <input type="text" id="address" name="address" placeholder="Enter full address" required>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Description</label>      
          <textarea id="description" rows="3" cols="50" name="description" placeholder="Enter description" required></textarea>       
        </div>
        
        <div class="form-actions">
          <button type="button" class="cancel-btn">Cancel</button>
          <button type="submit" class="submit-btn">
            <span>Add Card</span>
            <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div> 
</div>
</div>
<br><br><br><br>
<script>
document.getElementById('listingImage').addEventListener('change', function(event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.readAsDataURL(file);

  reader.onload = function(e) {
    const img = new Image();
    img.src = e.target.result;

    img.onload = function() {
      const canvas = document.createElement('canvas');
      const ctx = canvas.getContext('2d');

      // Resize logic (max width/height)
      const maxWidth = 800;  
      const maxHeight = 800;
      let width = img.width;
      let height = img.height;

      if (width > height && width > maxWidth) {
        height *= maxWidth / width;
        width = maxWidth;
      } else if (height > maxHeight) {
        width *= maxHeight / height;
        height = maxHeight;
      }

      canvas.width = width;
      canvas.height = height;
      ctx.drawImage(img, 0, 0, width, height);

      // Try compressing until under 100KB
      let quality = 0.9;
      let dataUrl = canvas.toDataURL("image/jpeg", quality);
      while (dataUrl.length / 1024 > 100 && quality > 0.1) {
        quality -= 0.05;
        dataUrl = canvas.toDataURL("image/jpeg", quality);
      }

      // Preview
      document.querySelector('.preview-image').src = dataUrl;
      document.querySelector('.preview-image').style.display = 'block';
      document.querySelector('.placeholder-content').style.display = 'none';

      // Replace original file with compressed blob
      fetch(dataUrl)
        .then(res => res.blob())
        .then(blob => {
          const compressedFile = new File([blob], file.name, { type: "image/jpeg" });

          // Store compressed file in a hidden input
          const dataTransfer = new DataTransfer();
          dataTransfer.items.add(compressedFile);
          document.getElementById('listingImage').files = dataTransfer.files;
        });
    }
  }
});
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const addCardButton = document.querySelector('.add-card-button');
    const modalOverlay = document.getElementById('addCardModal');
    const closeModalBtn = document.querySelector('.close-modal');
    const cancelBtn = document.querySelector('.cancel-btn');
    const fileInput = document.getElementById('listingImage');
    const imagePreviewArea = document.getElementById('imagePreviewArea');
    const previewImg = imagePreviewArea.querySelector('.preview-image');
    const addListingForm = document.getElementById('addListingForm');
    
    // Open modal
    addCardButton.addEventListener('click', function() {
      modalOverlay.classList.add('active');
      document.body.style.overflow = 'hidden'; 
    });
    
    // Close modal functions
    const closeModal = function() {
      modalOverlay.classList.remove('active');
      document.body.style.overflow = ''; 
    };
    
    closeModalBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    modalOverlay.addEventListener('click', function(e) {
      if (e.target === modalOverlay) {
        closeModal();
      }
    });
    
    // Handle image selection
    fileInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        // Show image preview
        const reader = new FileReader();
        
        reader.onload = function(e) {
          previewImg.src = e.target.result;
          imagePreviewArea.classList.add('has-image');
        };
        
        reader.readAsDataURL(this.files[0]);
      } else {
        imagePreviewArea.classList.remove('has-image');
      }
    });
    
    // Form submission
    addListingForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Show loading state on button
      const submitBtn = this.querySelector('.submit-btn');
      const originalContent = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
      submitBtn.disabled = true;
      
      // Simulate form processing
      setTimeout(() => {
        // Here you would typically handle the actual form submission
        
        // Get form data
        const formData = {
          name: document.getElementById('listingName').value,
          contactPerson: document.getElementById('contactPerson').value,
          phone: document.getElementById('phoneNumber').value,
          address: document.getElementById('address').value,
          // Image would be handled differently in a real implementation
        };
        
        console.log('Form submitted:', formData);
        
        // Show success message
        submitBtn.innerHTML = '<i class="fas fa-check"></i> Success!';
        submitBtn.style.background = 'linear-gradient(90deg, #10b981, #34d399)';
        
        // Reset and close after delay
        setTimeout(() => {
          submitBtn.innerHTML = originalContent;
          submitBtn.style.background = '';
          submitBtn.disabled = false;
          
          closeModal();
          
          // Reset form
          addListingForm.reset();
          imagePreviewArea.classList.remove('has-image');
          
          // Show success toast (you can implement this)
          showToast('Listing added successfully!');
        }, 1500);
      }, 1000);
    });
    
    // Toast notification function
    function showToast(message) {
      // Create toast element
      const toast = document.createElement('div');
      toast.className = 'toast-notification';
      toast.innerHTML = `
        <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
        <div class="toast-message">${message}</div>
      `;
      
      // Add styles for toast
      const style = document.createElement('style');
      style.textContent = `
        .toast-notification {
          position: fixed;
          bottom: 20px;
          right: 20px;
          background: white;
          color: #10b981;
          padding: 16px 24px;
          border-radius: 12px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
          display: flex;
          align-items: center;
          gap: 12px;
          z-index: 9999;
          animation: slideIn 0.3s forwards, fadeOut 0.3s forwards 3s;
          font-weight: 600;
        }
        
        .toast-icon {
          font-size: 24px;
        }
        
        @keyframes slideIn {
          from {
            transform: translateX(100%);
            opacity: 0;
          }
          to {
            transform: translateX(0);
            opacity: 1;
          }
        }
        
        @keyframes fadeOut {
          from {
            opacity: 1;
          }
          to {
            opacity: 0;
          }
        }
      `;
      
      document.head.appendChild(style);
      document.body.appendChild(toast);
      
      // Remove toast after animation
      setTimeout(() => {
        toast.remove();
      }, 3500);
    }
  });
</script>
<script src="js/jquery.min.js"></script>

  <script>
    // Animate cards on page load
    document.addEventListener('DOMContentLoaded', function() {
      const cards = document.querySelectorAll('.pharmacy-card');
      
      cards.forEach((card, index) => {
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, 100 * index);
      });
    });

    // Add hover effects for mobile
    const cards = document.querySelectorAll('.pharmacy-card');
    
    cards.forEach(card => {
      card.addEventListener('touchstart', function() {
        this.classList.add('hover-active');
      });
      
      card.addEventListener('touchend', function() {
        setTimeout(() => {
          this.classList.remove('hover-active');
        }, 500);
      });
    });

    // Add functionality to action icons
    const actionIcons = document.querySelectorAll('.action-icon');
    
    actionIcons.forEach(icon => {
      icon.addEventListener('click', function(e) {
        e.stopPropagation();
        const action = this.querySelector('img').alt;
        
        // Simple animation for click feedback
        this.style.transform = 'scale(0.9)';
        setTimeout(() => {
          this.style.transform = 'scale(1)';
        }, 150);
        
        // Here you would add real functionality based on which icon was clicked
        console.log(`${action} clicked`);
      });
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const likeButtons = document.querySelectorAll('.like-button');
      
      likeButtons.forEach(button => {
        button.addEventListener('click', function() {
          // Toggle active class
          this.classList.toggle('active');
          
          // Get the count element
          const countElement = this.querySelector('.like-count');
          let count = parseInt(countElement.textContent);
          
          if (this.classList.contains('active')) {
            // Increase count when activated
            count++;
            
            var infoId = $(this).attr("infoid");
            
    $.ajax({
        url: "update_like_count.php",
        type: "POST",
        data: { infoId: infoId, count:count },
        dataType: "json",
        success: function (response) {
            console.log("Like Updated!");
        },
        error: function () {
            console.log("AJAX request failed.");
        }
    });
            
            
            
          } else {
            // Decrease count when deactivated
            if (count > 0) {
              count--;
              
              
               var infoId = $(this).attr("infoid");
            
    $.ajax({
        url: "update_like_count.php",
        type: "POST",
        data: { infoId: infoId, count:count },
        dataType: "json",
        success: function (response) {
            console.log("Like Updated!");
        },
        error: function () {
            console.log("AJAX request failed.");
        }
    });
              
            }
          }
          
          // Update the count display
          countElement.textContent = count;
          
          // Add small animation feedback
          this.style.transform = 'scale(0.9)';
          setTimeout(() => {
            this.style.transform = 'scale(1)';
          }, 150);
        });
      });
    });
    
    
     function ShowDescription(description) {
            $("#descriptionText").text(description);
            $("#descriptionModal").fadeIn();
        }

        $(document).ready(function () {
            // Close modal on clicking close button
            $(".close-btn").click(function () {
                $("#descriptionModal").fadeOut();
            });

            // Close modal when clicking outside content
            $(window).click(function (event) {
                if (event.target.id === "descriptionModal") {
                    $("#descriptionModal").fadeOut();
                }
            });
        });


document.getElementById('addListingForm').addEventListener('submit', function(e) {
  e.preventDefault(); // prevent normal form submission

  const form = document.getElementById('addListingForm');
  const formData = new FormData(form);

  const imageInput = document.getElementById('listingImage');
  if (imageInput.files.length > 0) {
    formData.append('image', imageInput.files[0]);
  }

  fetch('API/AddCategoryInfo.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      alert('Card added successfully!');
      location.reload(); // Reload page
    } else {
      alert('Error: ' + data.message);
    }
  })
  .catch(err => {
    console.error('AJAX Error:', err);
    alert('AJAX error. See console.');
  });
});

    
  </script>
</body>
</html>