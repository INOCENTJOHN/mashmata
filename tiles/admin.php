<?php
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Handle slideshow image upload
if (isset($_POST['add_slideshow'])) {
    $title = sanitize_input($_POST['slideshow_title']);
    $description = sanitize_input($_POST['slideshow_description']);
    $image = '';
    
    // Handle image upload
    if (isset($_FILES['slideshow_image']) && $_FILES['slideshow_image']['size'] > 0) {
        $target_dir = "uploads/slideshow/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_name = basename($_FILES['slideshow_image']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = time() . '_' . $file_name;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($_FILES['slideshow_image']['tmp_name'], $target_file)) {
                $image = $new_file_name;
                
                // Insert into database
                $sql = "INSERT INTO slideshow (image, title, description) VALUES ('$image', '$title', '$description')";
                if (mysqli_query($conn, $sql)) {
                    $success = "Slideshow image added successfully!";
                } else {
                    $error = "Database error: " . mysqli_error($conn);
                }
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file format. Only JPG, PNG, GIF allowed.";
        }
    } else {
        $error = "Please select an image.";
    }
}

// Handle slideshow image delete
if (isset($_GET['delete_slideshow'])) {
    $id = (int)$_GET['delete_slideshow'];
    
    // Get image to delete
    $result = mysqli_query($conn, "SELECT image FROM slideshow WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    if ($row['image']) {
        $image_path = "uploads/slideshow/" . $row['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $sql = "DELETE FROM slideshow WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = "Slideshow image deleted successfully!";
    }
    header('Location: admin.php#slideshow-section');
    exit();
}

// Handle news actions
if (isset($_POST['add_news'])) {
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    $date = sanitize_input($_POST['date']);
    $image = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $target_dir = "uploads/news/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_name = basename($_FILES['image']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = time() . '_' . $file_name;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = $new_file_name;
            }
        }
    }
    
    $sql = "INSERT INTO news (title, content, date, image) VALUES ('$title', '$content', '$date', '$image')";
    if (mysqli_query($conn, $sql)) {
        $success = "News added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['delete_news'])) {
    $id = (int)$_GET['delete_news'];
    
    // Get image to delete
    $result = mysqli_query($conn, "SELECT image FROM news WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    if ($row['image']) {
        $image_path = "uploads/news/" . $row['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $sql = "DELETE FROM news WHERE id = $id";
    mysqli_query($conn, $sql);
    header('Location: admin.php');
    exit();
}

// Handle message actions
if (isset($_GET['delete_message'])) {
    $id = (int)$_GET['delete_message'];
    $sql = "DELETE FROM messages WHERE id = $id";
    mysqli_query($conn, $sql);
    header('Location: admin.php');
    exit();
}

if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $sql = "UPDATE messages SET is_read = 1 WHERE id = $id";
    mysqli_query($conn, $sql);
    header('Location: admin.php');
    exit();
}

// Get all slideshow images
$slideshow_result = mysqli_query($conn, "SELECT * FROM slideshow ORDER BY created_at DESC");

// Get all news
$news_result = mysqli_query($conn, "SELECT * FROM news ORDER BY date DESC");

// Get all messages
$messages_result = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
$unread_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE is_read = 0"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mashmata Investment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #1a4d7a 0%, #0e2f4d 100%);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .logout-btn {
            background: #f44336;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        .logout-btn:hover {
            background: #d32f2f;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        .section {
            background: white;
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .section-title {
            font-size: 1.5rem;
            color: #1a4d7a;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #d4af37;
            padding-bottom: 0.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #1a4d7a;
            box-shadow: 0 0 5px rgba(26, 77, 122, 0.3);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #1a4d7a;
            color: white;
        }
        .btn-primary:hover {
            background: #0e2f4d;
        }
        .btn-danger {
            background: #f44336;
            color: white;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .btn-danger:hover {
            background: #d32f2f;
        }
        .btn-warning {
            background: #ff9800;
            color: white;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .btn-warning:hover {
            background: #f57c00;
        }
        .item {
            background: #f9f9f9;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #d4af37;
            border-radius: 5px;
        }
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .item-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #1a4d7a;
        }
        .item-date {
            color: #999;
            font-size: 0.9rem;
        }
        .item-image {
            max-width: 300px;
            height: auto;
            margin: 1rem 0;
            border-radius: 5px;
        }
        .actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: #4caf50;
            color: white;
        }
        .alert-error {
            background: #f44336;
            color: white;
        }
        .badge {
            display: inline-block;
            background: #d4af37;
            color: #333;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .file-input-label {
            display: inline-block;
            padding: 0.8rem;
            background: #f0f0f0;
            border: 2px dashed #ccc;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 0.5rem;
        }
        .file-input-label:hover {
            background: #e0e0e0;
        }
        input[type="file"] {
            display: none;
        }
        .slideshow-preview {
            width: 100%;
            max-width: 500px;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .slideshow-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .slideshow-item {
            background: #f9f9f9;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .slideshow-item-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .slideshow-item-info {
            padding: 1rem;
        }
        .slideshow-item-title {
            font-weight: bold;
            color: #1a4d7a;
            margin-bottom: 0.5rem;
        }
        .slideshow-item-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">MASHMATA INVESTMENT - Admin Dashboard</div>
        <a href="admin.php?logout=1" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add Slideshow Section -->
        <div class="section" id="slideshow-section">
            <h2 class="section-title">🎬 Manage Slideshow Images</h2>
            <p style="color: #666; margin-bottom: 1.5rem;">Upload images that will appear in the homepage slideshow/banner</p>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="slideshow_title">Image Title *</label>
                    <input type="text" id="slideshow_title" name="slideshow_title" placeholder="e.g., New Product Launch" required>
                </div>
                <div class="form-group">
                    <label for="slideshow_description">Image Description *</label>
                    <textarea id="slideshow_description" name="slideshow_description" placeholder="Brief description for the slideshow" required></textarea>
                </div>
                <div class="form-group">
                    <label for="slideshow_image">Upload Image *</label>
                    <label for="slideshow_image" class="file-input-label">📁 Choose Image (JPG, PNG, GIF)</label>
                    <input type="file" id="slideshow_image" name="slideshow_image" accept="image/*" required>
                    <small style="color: #666;">Recommended size: 1920x600px or higher. Maximum file size: 5MB</small>
                </div>
                <button type="submit" name="add_slideshow" class="btn btn-primary">Add to Slideshow</button>
            </form>

            <!-- Display Slideshow Images -->
            <h3 style="color: #1a4d7a; margin-top: 2rem; margin-bottom: 1rem;">Current Slideshow Images</h3>
            <?php if (mysqli_num_rows($slideshow_result) == 0): ?>
                <p style="text-align: center; color: #999; padding: 2rem;">No slideshow images yet.</p>
            <?php else: ?>
                <div class="slideshow-grid">
                    <?php while ($slide = mysqli_fetch_assoc($slideshow_result)): ?>
                        <div class="slideshow-item">
                            <img src="uploads/slideshow/<?php echo htmlspecialchars($slide['image']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" class="slideshow-item-image">
                            <div class="slideshow-item-info">
                                <div class="slideshow-item-title"><?php echo htmlspecialchars($slide['title']); ?></div>
                                <div class="slideshow-item-desc"><?php echo htmlspecialchars(substr($slide['description'], 0, 60)); ?>...</div>
                                <a href="admin.php?delete_slideshow=<?php echo $slide['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this image?')">🗑️ Delete</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Add News Section -->
        <div class="section">
            <h2 class="section-title">➕ Add New News</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">News Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="content">News Content *</label>
                    <textarea id="content" name="content" required></textarea>
                </div>
                <div class="form-group">
                    <label for="date">Date *</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="image">Upload Image (Optional)</label>
                    <label for="image" class="file-input-label">📁 Choose Image (JPG, PNG, GIF)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small style="color: #666;">Maximum file size: 5MB. Allowed formats: JPG, PNG, GIF</small>
                </div>
                <button type="submit" name="add_news" class="btn btn-primary">Add News</button>
            </form>
        </div>

        <!-- Manage News Section -->
        <div class="section">
            <h2 class="section-title">📰 Manage News</h2>
            <?php if (mysqli_num_rows($news_result) == 0): ?>
                <p style="text-align: center; color: #999;">No news articles yet.</p>
            <?php else: ?>
                <?php while ($news = mysqli_fetch_assoc($news_result)): ?>
                    <div class="item">
                        <div class="item-header">
                            <div class="item-title"><?php echo htmlspecialchars($news['title']); ?></div>
                            <div class="item-date"><?php echo $news['date']; ?></div>
                        </div>
                        <?php if ($news['image']): ?>
                            <img src="uploads/news/<?php echo htmlspecialchars($news['image']); ?>" alt="News Image" class="item-image">
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars(substr($news['content'], 0, 150)); ?>...</p>
                        <div class="actions">
                            <a href="admin.php?delete_news=<?php echo $news['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this news?')">🗑️ Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Messages Section -->
        <div class="section">
            <h2 class="section-title">💬 Contact Messages <span class="badge"><?php echo $unread_count; ?> Unread</span></h2>
            <?php if (mysqli_num_rows($messages_result) == 0): ?>
                <p style="text-align: center; color: #999;">No messages yet.</p>
            <?php else: ?>
                <?php while ($message = mysqli_fetch_assoc($messages_result)): ?>
                    <div class="item" style="<?php echo $message['is_read'] == 0 ? 'background: #e3f2fd;' : ''; ?>">
                        <div class="item-header">
                            <div class="item-title"><?php echo htmlspecialchars($message['name']); ?></div>
                            <div class="item-date"><?php echo $message['created_at']; ?></div>
                        </div>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($message['phone']); ?></p>
                        <?php if ($message['service']): ?>
                            <p><strong>Service:</strong> <?php echo htmlspecialchars($message['service']); ?></p>
                        <?php endif; ?>
                        <p><strong>Message:</strong> <?php echo htmlspecialchars($message['message']); ?></p>
                        <div class="actions">
                            <?php if ($message['is_read'] == 0): ?>
                                <a href="admin.php?mark_read=<?php echo $message['id']; ?>" class="btn btn-warning">✓ Mark as Read</a>
                            <?php endif; ?>
                            <a href="admin.php?delete_message=<?php echo $message['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this message?')">🗑️ Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>