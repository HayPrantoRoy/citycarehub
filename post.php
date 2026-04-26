<?php
require_once __DIR__ . '/connection.php';
date_default_timezone_set('Asia/Dhaka');
$userLoggedIn = user_is_logged_in();
$_SESSION['is_user_active'] = $_SESSION['is_user_active'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <link href="css/post.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="img/logo.png">
</head>
<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-3">
    <div class="container">
      <div class="d-flex align-items-center">
        <a href="<?= htmlspecialchars(city_url('city.php')) ?>">
            <img src="img/logo.png" alt="Logo" class="navbar-logo" style="width: 40px; height: 40px; margin-right: 10px;">
        </a>
        <div class="brand-name">
          <?= htmlspecialchars($basic['city_name'] ?? 'City') ?> Social Media
        </div>
      </div>
        <div class="d-flex align-items-center">
        <img 
    src="<?php 
        echo (isset($_SESSION['user_image']) && isset($_SESSION['is_user_active']) && $_SESSION['is_user_active'] == 1) 
            ? htmlspecialchars($_SESSION['user_image']) 
            : 'img/blank_user.png'; 
    ?>" 
    alt="Profile" 
    class="profile-pic"
    id="profilePicNav"
    style="cursor: pointer;">
        </div>
    </div>
</nav>


    <!-- Post Container -->
    <div class="container post-container">
        <!-- Create Post -->
        <div class="create-post">
            <div class="create-post-header">
            <img 
    src="<?php echo (!empty($_SESSION['user_image']) && ($_SESSION['is_user_active'] ?? 0) == 1) ? htmlspecialchars($_SESSION['user_image']) : 'img/blank_user.png'; ?>" 
    alt="Profile" 
    class="profile-pic"
    id="profilePicPost"
    data-image="<?php echo (!empty($_SESSION['user_image']) && ($_SESSION['is_user_active'] ?? 0) == 1) ? htmlspecialchars($_SESSION['user_image']) : 'img/blank_user.png'; ?>"
    style="cursor: pointer;">

                <div class="post-input" id="openPostModal">What's on your mind?</div>
            </div>
            <div class="divider"></div>
            <div class="post-actions">
                <div class="post-action" id="textPostAction">
                    <img src="img/text.png" alt="Photo" >
                    <span>Text</span>
                </div>
                <div class="post-action" id="photoPostAction">
                    <img src="img/photos.png" alt="Video" >
                    <span>Photo</span>
                </div>
            </div>
        </div>

       


    <?php
//include 'connection.php';

$userId = $_SESSION['user_id'] ?? 0;

// Function to convert date to "time ago"
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;

    if ($difference < 60) {
        return $difference . ' seconds ago';
    } elseif ($difference < 3600) {
        return floor($difference / 60) . ' minutes ago';
    } elseif ($difference < 86400) {
        return floor($difference / 3600) . ' hours ago';
    } elseif ($difference < 604800) {
        return floor($difference / 86400) . ' days ago';
    } else {
        return date("d F Y", $timestamp);
    }
}

// Query with view
$sql = "SELECT p.*, 
               COALESCE(pe.reaction_count, 0) as reactions, 
               COALESCE(pe.comment_count, 0) as comments 
        FROM posts p
        LEFT JOIN reaction_comment_count_vw pe ON p.id = pe.post_id
        ORDER BY p.id DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($post = $result->fetch_assoc()) {
        $postId = $post['id'];
        $reactionImage = 'img/heart.png';

        // Check if this user has reacted
        $stmt = $conn->prepare("SELECT 1 FROM reactions WHERE user_id = ? AND post_id = ?");
        $stmt->bind_param("ii", $userId, $postId);
        $stmt->execute();
        $hasReacted = $stmt->get_result()->num_rows > 0;
        if ($hasReacted) {
            $reactionImage = 'img/love2.png';
        }

        echo '
        <div class="post" data-post-id="' . $postId . '">
            <div class="post-header">
                <img src="' . htmlspecialchars($post['profile_pic'] ?? 'img/blank_user.png') . '" alt="User Profile" class="profile-pic" onerror="this.src=\'img/blank_user.png\'">
                <div class="post-user-info">
                    <div class="post-user-name">' . htmlspecialchars($post['user_name'] ?? 'Unknown') . '</div>
                     <div class="post-time">'
                    . timeAgo($post['post_date'] ?? 'now') 
                    . ', ' 
                    . date('F j', strtotime($post['post_date'] ?? 'now')) . '
                </div>
                </div>
            </div>
            <div class="post-content">
                ' . nl2br(htmlspecialchars($post['post_text'] ?? '')) . '
            </div>
            ' . (!empty($post['post_image']) ? '<img src="' . htmlspecialchars($post['post_image']) . '" alt="Post image" class="post-image">' : '') . '
            <div class="post-stats">
                <div class="post-reactions">
                    <img src="img/love.png" alt="Love" class="reaction-icon love-icon">
                    <span class="reaction-count">' . $post['reactions'] . '</span>
                </div>
                <div class="post-comments-shares">
                    <div class="post-comments">' . $post['comments'] . ' comments</div>
                </div>
            </div>
            <div class="divider"></div>
            <div class="post-bottom-actions">
                <div class="post-bottom-action love-button" onclick="sendLove(this, ' . $postId . ')">
                    <img src="' . $reactionImage . '" alt="Love" class="love-icon">
                    <span>Love</span>
                </div>
                <div class="post-bottom-action comment-btn" onclick="openCommentModal(' . $postId . ')">
                    <img src="img/comment.png" alt="Comment">
                    <span>Comment</span>
                </div>
                <div class="post-bottom-action">
                    <img src="img/share.png" alt="Share">
                    <span>Share</span>
                </div>
            </div>
        </div>
        ';
    }
} else {
    echo "<p>No posts available.</p>";
}

//$conn->close();
?>


<script>
function sendLove(buttonEl, postId) {
    const icon = buttonEl.querySelector('img');
    const countEl = buttonEl.closest('.post').querySelector('.reaction-count');
    let currentCount = parseInt(countEl.textContent);

    // Determine current state (by image src or a class toggle)
    const isReacted = icon.src.includes('love2.png'); // currently liked

    // --- Optimistic UI Update ---
    if (isReacted) {
        icon.src = 'img/heart.png';
        countEl.textContent = currentCount - 1;
    } else {
        icon.src = 'img/love2.png';
        countEl.textContent = currentCount + 1;
    }

    // --- Now Send to Server in Background ---
    fetch("update_reactions.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "post_id=" + encodeURIComponent(postId)
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            // Optional: Revert optimistic update on failure
            if (isReacted) {
                icon.src = 'img/love2.png';
                countEl.textContent = currentCount;
            } else {
                icon.src = 'img/heart.png';
                countEl.textContent = currentCount;
            }

            if (data.showLoginModal) {
                alert("Please log in to react.");
            } else {
                alert("Error: " + (data.error || "Unknown issue"));
            }
        }
        // Success: no need to update again since we already changed the UI
    })
    .catch(() => {
        // Revert optimistic update if request fails
        if (isReacted) {
            icon.src = 'img/love2.png';
            countEl.textContent = currentCount;
        } else {
            icon.src = 'img/heart.png';
            countEl.textContent = currentCount;
        }
        alert("Failed to update reaction. Try again.");
    });
}
</script>



<!-- Comment Modal -->
<div class="comment-modal" style="display: none;">
  <div class="comment-modal-overlay"></div>
  <div class="comment-modal-content">
    <div class="comment-modal-header">
      <h3>Comments</h3>
      <span class="close-button" onclick="closeCommentModal()">&times;</span>
    </div>
    <div class="comment-section" id="commentsContainer">
    <div class="single-comment">
      </div>
      
    </div>
    <div class="add-comment">
      <img src="<?php 
        echo (!empty($_SESSION['user_image']) && ($_SESSION['is_user_active'] ?? 0) == 1) 
            ? htmlspecialchars($_SESSION['user_image']) 
            : 'img/blank_user.png'; 
    ?>" alt="User" class="comment-user-pic">
      <input type="text" id="commentText" class="comment-input" placeholder="Write a comment...">
      <button class="send-button" onclick="submitComment()">
        <img src="img/send.png" alt="Send">
      </button>
    </div>
    <br>
  </div>
</div>






       
    </div>

    <!-- Create Post Modal -->
    <!-- Create Post Modal -->
     <br><br><br>
     <div class="post-modal" id="postModal">
    <div class="post-modal-content">
        <div class="post-modal-header">
            <div class="post-modal-title">Create Post</div>
            <div class="close-modal" id="closeModal">&times;</div>
        </div>
        <form action="upload.php" method="POST" enctype="multipart/form-data" id="postForm">
            <div class="post-modal-body">
                <div class="post-modal-profile">
                <img 
                src="<?php 
                    echo !empty($_SESSION['user_image']) ? htmlspecialchars($_SESSION['user_image']) : 'img/blank_user.png'; 
                ?>" 
                alt="Profile" 
                class="profile-pic">
                    <div class="post-user-info">
                        <div class="post-user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?></div>
                    </div>
                </div>
                <textarea class="post-textarea" placeholder="What's on your mind?" name="text" id="postText"></textarea>
                <div class="add-to-post">
                    <div class="add-item" id="photoItem">
                        <img src="img/photos.png" alt="Photo">
                        <span>Photo</span>
                        <!-- Hidden Image Input -->
                        <input type="file" name="image" id="imageInput" style="display: none;">
                    </div>
                    <div class="add-item">
                        <img src="img/text.png" alt="Text">
                        <span>Text</span>
                    </div>
                    <div class="add-item">
                        <img src="img/feelings.png" alt="Feeling">
                        <span>Feeling</span>
                    </div>
                </div>
            </div>
            <div class="post-modal-footer">
                <button class="post-button" type="submit" id="submitPost" disabled>Post</button>
            </div>
        </form>
    </div>
</div>

<br><br>





  <!-- Get Pro Button -->
<!-- Bottom Nav -->
<div class="bottom-nav fixed-bottom">
    <div class="row text-center">
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('city.php')) ?>">
                <span class="icon">
                    <img src="img/house.png" alt="Home Icon" style="width: 30px;">
                </span>
                <span>Home</span>
            </a>
        </div>
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('post.php')) ?>" class="complain-btn">
                <span class="icon">
                    <img src="img/post.png" alt="Post Icon" style="width: 27px;">
                </span>
                <span>Posts</span>
            </a>
        </div>
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('order.php')) ?>" class="complain-btn">
                <span class="icon">
                    <img src="img/add_cart.png" alt="Order Icon" style="width: 27px;">
                </span>
                <span>Order Now</span>
            </a>
        </div> 
        <div class="col">
            <a class="complain-btn" href="<?= htmlspecialchars(city_url('about.php')) ?>">
                <span class="icon">
                    <img src="img/person.png" alt="About Icon" style="width: 27px;">
                </span>
                <span>About</span>
            </a>
        </div>
    </div>
</div>
    <!-- Login Required Text Modal -->
<!-- Login Required Modal -->
<div id="loginRequiredModal" style="
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    backdrop-filter: blur(6px);
    background-color: rgba(0, 0, 0, 0.4);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
">
    <div style="
        position: relative;
        background: #fff;
        padding: 30px 35px;
        border-radius: 20px;
        text-align: center;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        animation: bounceIn 0.4s ease;
    ">
        <span onclick="document.getElementById('loginRequiredModal').style.display='none'" style="
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            color: #555;
            cursor: pointer;
        ">&times;</span>

        <img src="img/end-user.png" alt="Lock" style="width: 100px; margin-bottom: 15px;">
        <h3 style="margin-bottom: 10px; color: #333;">Login Required</h3>
        <p style="font-size: 16px; color: #666;" id="loginRequiredMessage">You need to log in to post content. Please sign in first.</p>
        <button onclick="document.getElementById('loginRequiredModal').style.display='none'" style="
            margin-top: 20px;
            padding: 10px 24px;
            background: linear-gradient(to right, #007bff, #00c6ff);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
            cursor: pointer;
            transition: transform 0.2s ease;
        " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Got It</button>
    </div>
</div>



<style>
@keyframes bounceIn {
    0% { transform: scale(0.7); opacity: 0; }
    60% { transform: scale(1.05); opacity: 1; }
    80% { transform: scale(0.98); }
    100% { transform: scale(1); }
}
</style>


<!-- Optional simple animation -->
<style>
@keyframes popIn {
    0% { transform: scale(0.8); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
</style>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    const isUserLoggedIn = <?php echo (!empty($_SESSION['user_phone']) && ($_SESSION['is_user_active'] ?? 0) == 1) ? 'true' : 'false'; ?>;

    const openPostModal = document.getElementById('openPostModal');
    const textPostAction = document.getElementById('textPostAction');
    const photoPostAction = document.getElementById('photoPostAction');
    const postModal = document.getElementById('postModal');
    const closeModal = document.getElementById('closeModal');
    const postText = document.getElementById('postText');
    const submitPost = document.getElementById('submitPost');
    const postContainer = document.querySelector('.post-container');
    const loginRequiredModal = document.getElementById('loginRequiredModal');
    const imageInput = document.getElementById('imageInput');

    // Function to show login required modal with custom message
    function showLoginRequiredModal(message) {
        const loginMessage = document.getElementById('loginRequiredMessage');
        if (loginMessage) {
            loginMessage.textContent = message;
        }
        loginRequiredModal.style.display = 'flex';
    }

    // Function to open post modal
    function openModal(focusOnImage = false) {
        if (isUserLoggedIn) {
            postModal.style.display = 'flex';
            if (focusOnImage) {
                // Trigger image upload dialog when photo button is clicked
                setTimeout(() => imageInput.click(), 100);
            } else {
                // Focus on text input when text button is clicked
                setTimeout(() => postText.focus(), 100);
            }
        } else {
            showLoginRequiredModal('You need to log in to post content. Please sign in first.');
        }
    }

    // Open modal when "What's on your mind?" is clicked
    openPostModal.addEventListener('click', () => openModal());

    // Open modal when Text button is clicked
    textPostAction.addEventListener('click', () => openModal());

    // Open modal when Photo button is clicked
    photoPostAction.addEventListener('click', () => openModal(true));

    closeModal.addEventListener('click', () => {
        postModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target === postModal) {
            postModal.style.display = 'none';
        }
        if (e.target === loginRequiredModal) {
            loginRequiredModal.style.display = 'none';
        }
    });

    postText.addEventListener('input', () => {
        submitPost.disabled = postText.value.trim() === '';
    });
</script>


  <script>
document.addEventListener('DOMContentLoaded', function () {
    let resizedFile = null;

    // Open file input when clicking the 'Photo' item
    document.getElementById('photoItem')?.addEventListener('click', function () {
        document.getElementById('imageInput').click();
    });

    // Enable or disable the Post button based on textarea content or image selection
    document.getElementById('postText').addEventListener('input', function () {
        const postButton = document.getElementById('submitPost');
        if (this.value.trim() !== '' || document.getElementById('imageInput').files.length > 0) {
            postButton.disabled = false;
        } else {
            postButton.disabled = true;
        }
    });

    // Create preview container for selected image
    const previewBox = document.createElement('div');
    previewBox.className = 'image-preview-box';
    previewBox.style.display = 'none';

    const postBody = document.querySelector('.post-modal-body');
    postBody.appendChild(previewBox);

    const imgPreview = document.createElement('img');
    previewBox.appendChild(imgPreview);

    const removeBtn = document.createElement('button');
    removeBtn.className = 'remove-image';
    removeBtn.innerHTML = '&times;';
    previewBox.appendChild(removeBtn);

    const infoContainer = document.createElement('div');
    infoContainer.className = 'image-info';
    infoContainer.style.display = 'none';
    infoContainer.style.fontSize = '12px';
    infoContainer.style.color = '#666';
    infoContainer.style.marginTop = '5px';
    previewBox.appendChild(infoContainer);

    function resizeImage(file, maxWidth = 1200, maxHeight = 1200, quality = 0.85) {
        return new Promise((resolve) => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();

            img.onload = () => {
                const ratio = Math.min(maxWidth / img.width, maxHeight / img.height);
                const newWidth = Math.floor(img.width * ratio);
                const newHeight = Math.floor(img.height * ratio);
                canvas.width = newWidth;
                canvas.height = newHeight;
                ctx.drawImage(img, 0, 0, newWidth, newHeight);
                canvas.toBlob(resolve, file.type, quality);
            };

            img.src = URL.createObjectURL(file);
        });
    }

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    const imageInput = document.getElementById('imageInput');
    imageInput.addEventListener('change', async function () {
        const file = imageInput.files[0];
        if (file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }

            const originalSize = formatBytes(file.size);
            infoContainer.style.display = 'block';
            infoContainer.innerHTML = `Original: ${originalSize} - Processing...`;

            try {
                const resizedBlob = await resizeImage(file, 1200, 1200, 0.85);
                resizedFile = new File([resizedBlob], file.name, {
                    type: file.type,
                    lastModified: Date.now()
                });

                const resizedSize = formatBytes(resizedFile.size);

                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    previewBox.style.display = 'block';
                };
                reader.readAsDataURL(resizedFile);

                infoContainer.innerHTML = `Original: ${originalSize} ? Resized: ${resizedSize}`;
                document.getElementById('submitPost').disabled = false;
            } catch (error) {
                console.error('Image processing failed:', error);
                infoContainer.innerHTML = 'Image processing failed. Using original.';
                resizedFile = file;

                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    previewBox.style.display = 'block';
                };
                reader.readAsDataURL(file);

                document.getElementById('submitPost').disabled = false;
            }
        }
    });

    removeBtn.addEventListener('click', function () {
        previewBox.style.display = 'none';
        infoContainer.style.display = 'none';
        imageInput.value = '';
        imgPreview.src = '';
        resizedFile = null;

        const postText = document.getElementById('postText');
        if (postText.value.trim() === '') {
            document.getElementById('submitPost').disabled = true;
        }
    });

    // Reset modal inputs (call this function on modal close)
    function resetPostModal() {
        document.getElementById('postText').value = '';
        document.getElementById('imageInput').value = '';
        previewBox.style.display = 'none';
        infoContainer.style.display = 'none';
        imgPreview.src = '';
        resizedFile = null;
        document.getElementById('submitPost').disabled = true;
    }

    // Optional: Attach reset function to your modal close button
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    modalCloseBtn?.addEventListener('click', resetPostModal);

    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function (e) {
            const text = document.getElementById('postText').value.trim();
            const userImage = document.getElementById('profilePicPost').dataset.image;

            if (text !== '' || resizedFile) {
                e.preventDefault();

                const formData = new FormData();
                formData.append('text', text);
                formData.append('user_image', userImage);

                if (resizedFile) {
                    formData.append('image', resizedFile);
                }

                const submitBtn = document.getElementById('submitPost');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Posting...';

                fetch(form.action || 'upload.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            throw new Error('Upload failed');
                        }
                    })
                    .catch(error => {
                        console.error('Upload error:', error);
                        alert('Upload failed. Please try again.');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Post';
                    });
            } else {
                e.preventDefault();
                alert('Please enter text or select an image before posting.');
            }
        });
    }
});
</script>


<script>
// Wait until the DOM is fully loaded
document.addEventListener("DOMContentLoaded", function () {
    // Profile picture navigation handlers
    const profilePics = [
        document.getElementById('profilePicNav'),
        document.getElementById('profilePicPost')
    ];

    // Add click event to all profile pictures
    profilePics.forEach(function(pic) {
        if (pic) {
            pic.addEventListener('click', function() {
                if (isUserLoggedIn) {
                    // Redirect to profile page if logged in
                    window.location.href = '<?= htmlspecialchars(city_url("profile.php")) ?>';
                } else {
                    // Show login required modal if not logged in
                    showLoginRequiredModal('You need to log in to view your profile. Please sign in first.');
                }
            });
        }
    });

    // Open modal when comment button is clicked
    document.querySelectorAll('.comment-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            // All users can view comments, even if not logged in
            document.querySelector('.comment-modal').style.display = 'flex';
        });
    });

    // Close modal when the close button is clicked
    document.querySelector('.close-button').addEventListener('click', function () {
        document.querySelector('.comment-modal').style.display = 'none';
    });

    // Optional: Close modal if user clicks outside modal content
    document.querySelector('.comment-modal-overlay').addEventListener('click', function () {
        document.querySelector('.comment-modal').style.display = 'none';
    });
});
</script>
<script>
let currentPostId = null;

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.comment-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            // All users can view comments
            const post = btn.closest('.post');
            currentPostId = post.getAttribute('data-post-id');
            document.querySelector('.comment-modal').style.display = 'flex';

            // Fetch comments for the selected post
            // Show loader
const commentsContainer = document.getElementById('commentsContainer');
commentsContainer.innerHTML = '<div class="comment-loader"><img src="img/loader.gif" alt="Loading..." /></div>';

// Fetch comments for the selected post
fetch(`fetch_comments.php?post_id=${currentPostId}`)
    .then(response => response.text())
    .then(data => {
        try {
            const jsonData = JSON.parse(data);
            if (jsonData.showLoginModal) {
                return;
            }
        } catch (e) {
            // Replace loader with the loaded comments
            commentsContainer.innerHTML = data;
        }
    });

                
            // Setup the comment form for non-logged in users
            setupCommentFormForGuests();
        });
    });

    document.querySelector('.close-button').addEventListener('click', function () {
        document.querySelector('.comment-modal').style.display = 'none';
    });

    document.querySelector('.comment-modal-overlay').addEventListener('click', function () {
        document.querySelector('.comment-modal').style.display = 'none';
    });

    document.querySelector('.send-button').addEventListener('click', function () {
        // Check login status first
        if (!isUserLoggedIn) {
            showLoginRequiredModal('Please sign in to post comments');
            return;
        }

        const commentText = document.querySelector('.comment-input').value.trim();

        if (commentText === '' || !currentPostId) {
            alert('Comment or Post ID is missing!');
            return;
        }

        fetch('submit_comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `comment_text=${encodeURIComponent(commentText)}&post_id=${currentPostId}`
        })
        .then(response => response.text())
        .then(data => {
            try {
                // Try to parse as JSON first
                const jsonData = JSON.parse(data);
                if (jsonData.showLoginModal) {
                    // Close comment modal
                    document.querySelector('.comment-modal').style.display = 'none';
                    // Show login required modal
                    showLoginRequiredModal('Please sign in to comment on posts');
                    return;
                }
            } catch (e) {
                // Not JSON, continue with regular processing
            }

            if (data === 'success') {
                document.querySelector('.comment-input').value = '';
                // Reload comments
                fetch(`fetch_comments.php?post_id=${currentPostId}`)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('commentsContainer').innerHTML = html;
                    });
            } else {
                alert('Failed to post comment: ' + data);
            }
        });
    });
});
</script>



<script>
function setupCommentFormForGuests() {
    if (!isUserLoggedIn) {
        // Disable the comment input
        const commentInput = document.querySelector('.comment-input');
        const sendButton = document.querySelector('.send-button');
        
        if (!commentInput.disabled) {  // Only apply once
            commentInput.disabled = true;
            commentInput.placeholder = "Please login to post comments";
            sendButton.disabled = true;
            
            // Remove any existing login messages before adding a new one
            const existingMsg = document.querySelector('.login-comment-msg');
            if (existingMsg) {
                existingMsg.remove();
            }
            
            // Add a message advising to login
            const loginMsg = document.createElement('div');
            loginMsg.className = 'login-comment-msg';
            loginMsg.style.textAlign = 'center';
            loginMsg.style.padding = '5px 0';
            loginMsg.style.color = '#888';
            loginMsg.style.fontSize = '12px';
            loginMsg.textContent = 'Login to join the conversation';
            
            const commentForm = document.querySelector('.add-comment');
            commentForm.after(loginMsg);
            
            // Add click event to the input to show login modal
            commentInput.addEventListener('click', function() {
                showLoginRequiredModal('Please sign in to post comments');
            });
        }
    }
}
</script>






</body>
</html>