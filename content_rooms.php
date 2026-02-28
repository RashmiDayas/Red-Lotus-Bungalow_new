<?php
// admin/content_rooms.php

// 1. Connect to Database explicitly at the top
require_once '../config/database.php';

// 2. Handle ADD ROOM LOGIC (At the very top)
 $message = "";
 $msgType = ""; // success or danger

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_room_submit'])) {
    
    try {
        // Get Text Data
        $title = $_POST['title'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        
        // Convert Features (comma separated string -> JSON Array)
        $featuresArray = array_map('trim', explode(',', $_POST['features']));
        $featuresJson = json_encode($featuresArray);

        // Handle Image Uploads
        $imagePaths = [];
        if (isset($_FILES['room_images']) && $_FILES['room_images']['error'][0] != UPLOAD_ERR_NO_FILE) {
            
            // Ensure uploads folder exists
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $files = $_FILES['room_images'];
            $fileCount = count($files['name']);

            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $tmpName = $files['tmp_name'][$i];
                    $fileName = time() . '_' . basename($files['name'][$i]);
                    $uploadPath = $uploadDir . $fileName;

                    if (move_uploaded_file($tmpName, $uploadPath)) {
                        // Save path as 'uploads/filename.jpg'
                        $imagePaths[] = 'uploads/' . $fileName; 
                    }
                }
            }
        } else {
            // Fallback: If no images uploaded, use placeholders (So room still saves)
            for($i=0; $i<3; $i++) {
                $imagePaths[] = 'https://via.placeholder.com/400?text=No+Image';
            }
        }

        // Check if we have images
        if (empty($imagePaths)) {
            throw new Exception("No images were uploaded successfully.");
        }

        $imagesJson = json_encode($imagePaths);

        // Insert into Database
        $sql = "INSERT INTO rooms (title, price, description, features, images_json) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $price, $description, $featuresJson, $imagesJson]);

        $message = "Room Added Successfully!";
        $msgType = "success";

    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $msgType = "danger";
    }
}

// 3. Handle DELETE LOGIC
if (isset($_GET['action']) && $_GET['action'] == 'delete_room' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo "<script>window.location='index.php?page=rooms';</script>";
        exit;
    } catch (Exception $e) {
        $message = "Delete Failed: " . $e->getMessage();
        $msgType = "danger";
    }
}
?>

<!-- HTML SECTION -->
<h2>Manage Rooms</h2>

<?php if($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card mt-4 p-4">
    <button class="btn btn-gold mb-3" color="#D4AF37" data-bs-toggle="modal" data-bs-target="#addRoomModal" style="color: #f8f7f5;"><i class="fas fa-plus"></i> Add New Room</button>
    
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM rooms ORDER BY id DESC");
            while ($row = $stmt->fetch()) {
                $imgs = json_decode($row['images_json'], true);
                // Handle old data format if it was stored as an array of URLs previously
                if (!is_array($imgs)) { $imgs = []; } 
                
                $firstImg = isset($imgs[0]) ? $imgs[0] : 'https://via.placeholder.com/50';
            ?>
            <tr>
                <td><img src="<?= $firstImg ?>" width="50" height="30" style="object-fit:cover;"></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                    <a href="?action=delete_room&id=<?= $row['id'] ?>&page=rooms" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- ADD ROOM MODAL -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background: #1e1e1e; color: white;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" style="color: #f8f7f5;">Add New Room</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- IMPORTANT: Form action must point to the current page with query params -->
            <form method="POST" action="index.php?page=rooms" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Room Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Price</label>
                            <input type="text" name="price" class="form-control" placeholder="LKR 15,000" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Features (Comma Separated)</label>
                            <input type="text" name="features" class="form-control" placeholder="WiFi, AC, Balcony..." required>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Upload Images</label>
                            <input type="file" name="room_images[]" class="form-control" multiple accept="image/*" required>
                            <small class="text-muted">Select multiple images (e.g. 3-5).</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" name="add_room_submit" class="btn btn-gold" style="color: #f8f7f5;">Save Room</button>
                </div>
            </form>
        </div>
    </div>
</div>