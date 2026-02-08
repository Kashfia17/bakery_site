<?php
// manage_items.php
// NOTE: This assumes 'db.php' exists in the same directory and correctly initializes $conn (mysqli connection).
// Check if db.php exists before including (Good practice)
if (!file_exists("db.php")) {
    die("❌ Error: db.php file not found. Database connection cannot be initialized.");
}
include("db.php");
// Set up the directory structure.
$target_dir_root = __DIR__ . "/img/item/"; // Use absolute path for security and reliability
$message = ''; // Variable to hold success/error messages
// --- Image Upload Function (Secured & Cleaned) ---
/**
 * Handles image file upload, validation, and returns the relative path.
 * Returns false on failure and sets the global $message variable.
 */
function uploadImage($file_data, $target_dir_root) {
    global $message;
    // 1. Check for basic upload errors
    if ($file_data['error'] !== UPLOAD_ERR_OK || $file_data['size'] <= 0) {
        $message = "Upload failed: " . match ($file_data['error']) {
            UPLOAD_ERR_INI_SIZE => 'File too large (PHP limit).',
            UPLOAD_ERR_FORM_SIZE => 'File too large (FORM limit).',
            UPLOAD_ERR_PARTIAL => 'Partial upload.',
            UPLOAD_ERR_NO_FILE => 'No file selected.',
            default => 'Unknown upload error.'
        };
        return false;
    }
    $file_name = basename($file_data["name"]);
    $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // 2. Only allow specific file types
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($imageFileType, $allowed_types)) {
        $message = "Upload failed: Only JPG, JPEG, PNG, and GIF files are allowed.";
        return false;
    }
    // 3. Ensure the target directory exists and is writable
    if (!is_dir($target_dir_root)) {
        if (!mkdir($target_dir_root, 0755, true)) { // Use 0755 for better security than 0777
            $message = "Upload failed: Target directory could not be created or is not writable.";
            return false;
        }
    }
    // 4. Create a unique filename and define the absolute target file path
    $unique_name = uniqid('item_') . "." . $imageFileType;
    $target_file_absolute = $target_dir_root . $unique_name;
    // 5. Attempt to move the file
    if (move_uploaded_file($file_data["tmp_name"], $target_file_absolute)) {
        // Return the path relative to the script directory for DB storage
        return "img/item/" . $unique_name;
    }
    $message = "Upload failed: Could not move uploaded file. Check directory permissions (should be 0755).";
    return false;
}
// --- 1. Add New Item (using Prepared Statements) ---
if (isset($_POST['add_item'])) {
    $category = $_POST['category'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $nutrition_info = $_POST['nutrition_info'] ?? '';
    $image_path = '';
    // Perform input sanitization
    $category = htmlspecialchars($category);
    $name = htmlspecialchars($name);
    $price = (float)$price;
    $nutrition_info = htmlspecialchars($nutrition_info);
    // Check if image file was selected and try to upload it
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded_path = uploadImage($_FILES['image'], $target_dir_root);
        if ($uploaded_path) {
            $image_path = $uploaded_path;
        } else {
            // If upload failed, $message is set by uploadImage()
        }
    } else if (empty($_POST['id'])) {
        $message = "Error: Image file is required for new items.";
    }
    if (empty($message)) {
        // UPDATED SQL: Added nutrition_info column
        $sql = "INSERT INTO items (category, name, price, image_path, nutrition_info) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            // UPDATED BIND: Added 's' for nutrition_info
            // FIX: 5 type definitions for 5 variables (s = string, d = double/float)
$stmt->bind_param("ssdss", $category, $name, $price, $image_path, $nutrition_info);

            if ($stmt->execute()) {
                 $message = "✅ Item '$name' added successfully!";
            } else {
                $message = "❌ Database insert failed: " . $conn->error;
            }
            $stmt->close();
        } else {
            $message = "❌ Database prepare failed: " . $conn->error;
        }
    }
}
// --- 2. Delete Item (Refactored) ---

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // A. Retrieve image path
    $sql_select = "SELECT image_path FROM items WHERE id = ?";
    if ($stmt_select = $conn->prepare($sql_select)) {
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $result_select = $stmt_select->get_result();
        if ($row = $result_select->fetch_assoc()) {
            $old_image_path_relative = $row['image_path'];
            // B. Delete the record from the database
            $sql_delete = "DELETE FROM items WHERE id=?";
            if ($stmt_delete = $conn->prepare($sql_delete)) {
                $stmt_delete->bind_param("i", $id);
                if ($stmt_delete->execute()) {
                    $message = "✅ Item ID $id deleted successfully.";
                    // C. Delete the file only if DB delete succeeded
                    if (!empty($old_image_path_relative)) {
                        $absolute_path = __DIR__ . "/" . $old_image_path_relative;
                        if (file_exists($absolute_path)) {
                            unlink($absolute_path);
                        }
                    }
                } else {
                    $message = "❌ Database delete failed: " . $conn->error;
                }
                $stmt_delete->close();
            }
        }
        $stmt_select->close();
    }
}
// --- 3. Edit Item (Refactored) ---
if (isset($_POST['edit_item'])) {
    $id = (int)$_POST['id'];
    $name = htmlspecialchars($_POST['name']);
    $price = (float)$_POST['price'];
    $nutrition_info = htmlspecialchars($_POST['nutrition_info'] ?? '');
    $old_image_path_to_delete = null;
    $new_image_path = null;
    // UPDATED: Include nutrition_info in the initial update string
    $update_fields = "name=?, price=?, nutrition_info=?";
    $bind_types = "sds";
    $bind_values = [$name, $price, $nutrition_info]; // Append new field value
    // Check if a new image was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size'] > 0) {
        // 1. Get the current image path BEFORE updating the database
        $sql_select_old_img = "SELECT image_path FROM items WHERE id = ?";
        if ($stmt_select_old = $conn->prepare($sql_select_old_img)) {
            $stmt_select_old->bind_param("i", $id);
            $stmt_select_old->execute();
            $result_old_img = $stmt_select_old->get_result();
            if ($row = $result_old_img->fetch_assoc()) {
                $old_image_path_to_delete = $row['image_path'];
            }
            $stmt_select_old->close();
        }
        // 2. Upload the new image
        $new_image_path = uploadImage($_FILES['image'], $target_dir_root);
        if ($new_image_path) {
            // New path successfully generated, prepare to update DB
            $update_fields .= ", image_path=?";
            $bind_types .= "s";
            $bind_values[] = $new_image_path; // Append new image path
        } else {
            // If upload failed, keep the old path and skip file deletion
            $old_image_path_to_delete = null;
            // $message is already set by uploadImage()
        }
    }
    // Always append the WHERE clause ID last
    $update_sql = "UPDATE items SET $update_fields WHERE id=?";
    $bind_types .= "i";
    $bind_values[] = $id;
    if (empty($message) && $stmt = $conn->prepare($update_sql)) {
        // Dynamic binding for PHP 5.6+
        $stmt->bind_param($bind_types, ...$bind_values);
        if ($stmt->execute()) {
            $message = "✅ Item ID $id updated successfully.";
            // 3. Delete old image file *after* DB update is successful AND we have a new path
            if ($new_image_path && !empty($old_image_path_to_delete)) {
                $absolute_path = __DIR__ . "/" . $old_image_path_to_delete;
                if (file_exists($absolute_path)) {
                    unlink($absolute_path);
                }
            }
        } else {
             $message = "❌ Database update failed: " . $conn->error;
        }
        $stmt->close();
    } else if (empty($message)) {
        $message = "❌ Database prepare failed: " . $conn->error;
    }
}
// --- 4. Fetch all items (Refreshed after operations) ---
// Note: Ensure the 'nutrition_info' column is fetched for display in the edit form
$result = $conn->query("SELECT id, category, name, price, image_path, nutrition_info FROM items ORDER BY category, name");
// --- Determine if we should redirect (after a successful operation without previous error) ---
if (isset($_POST['add_item']) || isset($_POST['edit_item']) || isset($_GET['delete'])) {
    if (str_starts_with($message, '✅')) {
        // If successful, redirect to avoid form resubmission on refresh
        header("Location: manage_items.php?msg=" . urlencode($message));
        exit;
    }
}
// Check for and display a redirected success message
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}
// Close the database connection at the end
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Items</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #fffaf5;
        margin: 0;
        padding: 20px;
        color: #5b3a29;
    }
    h2 {
        text-align: center;
        color: #5b3a29;
    }
    .message-box {
        padding: 10px;
        margin: 15px auto;
        border-radius: 8px;
        max-width: 800px;
        text-align: center;
        font-weight: 600;
    }
    .message-success {
        background-color: #e6ffe6;
        color: #38761d;
        border: 1px solid #70a653;
    }
    .message-error {
        background-color: #ffe6e6;
        color: #cc0000;
        border: 1px solid #d9534f;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    th, td {
        border: 1px solid #d1bfa7;
        padding: 8px 5px;
        text-align: center;
        vertical-align: middle;
    }
    th {
        background-color: #f8e9d9;
        font-weight: 600;
    }
    tr:nth-child(even) {
        background-color: #fcf6f0;
    }
    button, input[type=submit], .action-btn {
        background-color: #c48b5a;
        border: none;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.1s;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
        margin: 2px;
        font-weight: 500;
    }
    button:hover, input[type=submit]:hover, .action-btn:hover {
        background-color: #a46a3a;
        transform: translateY(-1px);
    }
    .inline-edit-form input[type=submit] {
        background-color: #5a9c3d; /* Distinct save color */
    }
    .inline-edit-form input[type=submit]:hover {
        background-color: #45782e;
    }
    .file-upload-wrapper {
        display: inline-block;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        background-color: #926343;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        max-width: 130px;
        font-size: 14px;
        text-align: center;
        line-height: 1;
    }
    .file-upload-wrapper input[type="file"] {
        font-size: 100px;
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }
    form {
        margin-top: 20px;
        text-align: center;
        padding: 15px;
        border: 1px dashed #d1bfa7;
        border-radius: 10px;
        background-color: #fcf6f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        max-width: 800px; /* Constrain width of ADD form */
        margin: 20px auto;
    }
    input[type=text], input[type=number], select {
        padding: 8px;
        margin: 5px;
        border: 1px solid #d1bfa7;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
    }
    .img-preview {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .nutrition-textarea {
        width: 95%;
        max-width: 700px;
        min-height: 80px;
        padding: 8px;
        margin: 10px 0;
        border: 1px solid #d1bfa7;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        resize: vertical;
        display: block; /* Make it take up its own row */
        margin: 10px auto;
    }
    /* 1. Flex container for better alignment in the action cell */
    .inline-edit-form {
        display: flex;
        flex-direction: column; /* Stack elements vertically */
        align-items: center; /* Center items horizontally */
        gap: 5px; /* Small space between elements */
        padding: 5px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background-color: #ffffff;
        margin-bottom: 5px;
    }
    /* 2. Style for inline inputs */
    .inline-edit-form input[type=text]
    .inline-edit-form input[type=number] {
        margin: 0;
        padding: 4px;
        font-size: 13px;
        text-align: center;
        width: 100%;
        max-width: 100px;
        box-sizing: border-box;
    }
    .inline-edit-form input[name="price"] {
         max-width: 70px;
    }
    /* 3. Style for inline nutritional textarea */
    .inline-edit-form textarea {
        height: 60px !important;
        min-height: 50px;
        font-size: 12px !important;
        resize: vertical;
        padding: 4px;
        margin: 0;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #a46a3a; /* Use a darker color for emphasis */
        border-radius: 6px;
        line-height: 1.2;
    }
    /* 4. Style for file upload button (Change Img) */
    .inline-edit-form .file-upload-wrapper {
        margin: 0 auto;
    }
    /* 5. Style for Save button */
    .inline-edit-form input[type=submit] {
        margin-top: 5px;
    }
    /* Style for the separate Delete button */
    td > button {
        margin-top: 5px;
    }
    /* Modal styles remain unchanged */
    .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); }
    .modal-content { background-color: #fffaf5; margin: 15% auto; padding: 25px; border: 2px solid #c48b5a; width: 80%; max-width: 350px; border-radius: 12px; text-align: center; box-shadow: 0 8px 16px rgba(0,0,0,0.4); }

    .modal-actions button, .modal-actions a { background-color: #e04f4f; }
    #cancelDelete { background-color: #ccc; color: #444; }
</style>
</head>
<body>
<h2>Manage Bakery Items 🧁</h2>
<?php if (!empty($message)):
    // Display error/success message
    $class = str_starts_with($message, '✅') ? 'message-success' : 'message-error';
?>
<div class="message-box <?= $class ?>">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Cakes">Cakes</option>
        <option value="Donuts">Donuts</option>
        <option value="Desserts">Desserts</option>
    </select>
    <input type="text" name="name" placeholder="Item Name" required>
    <input type="number" name="price" placeholder="Price" step="0.01" required>
    <span class="file-upload-wrapper">
        Choose Image
        <input type="file" name="image" accept="image/*" required>
    </span>
    <textarea name="nutrition_info" class="nutrition-textarea" placeholder="Nutritional Info (e.g., 250 Cal, 5g Fat, Allergens - This will be visible to subscribed users)"></textarea>

    <input type="submit" name="add_item" value="Add Item">
</form>
<table>
    <tr>
        <th>ID</th>
        <th>Category</th>
        <th>Picture</th>
        <th>Name</th>
        <th>Price</th>
        <th>Nutrition Info</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td>
            <?php
                $image_path = htmlspecialchars($row['image_path']);
                // Check if the relative path exists on the file system
                $file_exists = !empty($image_path) && file_exists(__DIR__ . "/" . $image_path);
            ?>
            <?php if ($file_exists): ?>
                <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="img-preview">
            <?php else: ?>
                <img src="https://placehold.co/50x50/ccc/white?text=Missing" alt="Missing Image" class="img-preview">
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars(number_format($row['price'], 2)) ?> tk</td>
    <td style="font-size: 12px; max-width: 200px; text-align: left;">
            <?= nl2br(htmlspecialchars($row['nutrition_info'])) ?>
        </td>
        <td>
            <form method="POST" class="inline-edit-form" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required placeholder="Name">
                <input type="number" name="price" value="<?= htmlspecialchars($row['price']) ?>" step="0.01" required placeholder="Price">
                <textarea name="nutrition_info" placeholder="Nutr. Info (edit)"><?= trim(htmlspecialchars($row['nutrition_info'])) ?></textarea>
                <span class="file-upload-wrapper" style="max-width: 110px;">
                    Change Img
                    <input type="file" name="image" accept="image/*">
                </span>
                <input type="submit" name="edit_item" value="Save" class="action-btn">
            </form>
            <button onclick="showDeleteConfirmation(<?= $row['id'] ?>, '<?= addslashes(htmlspecialchars($row['name'])) ?>')">Delete</button>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<div style="text-align:center; margin-top:30px;">
    <button onclick="window.location.href='admin.php'">⬅ Back to Admin</button>
</div>
<div id="confirmationModal" class="modal">
    <div class="modal-content">
        <p id="confirmationMessage">Are you sure?</p>
        <div class="modal-actions">
            <button id="cancelDelete" onclick="closeModal()">Cancel</button>
            <a id="confirmDeleteLink" href="#" class="action-btn">Delete Item</a>
        </div>
    </div>
</div>

<script>
// --- MODAL JAVASCRIPT LOGIC ---
const deleteModal = document.getElementById('confirmationModal');
const deleteMessage = document.getElementById('confirmationMessage');
const deleteLink = document.getElementById('confirmDeleteLink');
function showDeleteConfirmation(itemId, itemName) {
    deleteMessage.innerText = `Are you sure you want to permanently delete "${itemName}"?`;
    deleteLink.href = `manage_items.php?delete=${itemId}`;
    deleteModal.style.display = 'block';
}
function closeModal() {
     deleteModal.style.display = 'none';
}
window.onclick = function(event) {
if (event.target === deleteModal) {
       closeModal();
      }
}
</script>
</body>
</html> 