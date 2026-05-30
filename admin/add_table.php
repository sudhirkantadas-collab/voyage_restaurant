<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

$message = "";
if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $sql = "INSERT INTO `tables` (`name`, `price`) VALUES ('$name', '$price')";
    
    if ($conn->query($sql)) {
        $message = "success";
    } else {
        $message = "error";
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($message == "success"): ?>
    <script>Swal.fire('Success', 'Record added successfully!', 'success');</script>
<?php elseif ($message == "error"): ?>
    <script>Swal.fire('Error', 'Failed to add record.', 'error');</script>
<?php endif; ?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 500px;">
        <h3 class="text-center text-primary mb-4">Add New Entry</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Item Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter name" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
            </div>
            <button type="submit" name="save" class="btn btn-primary w-100">Save Record</button>
            <a href="manage_tables.php" class="btn btn-link w-100 mt-2">Back to List</a>
        </form>
    </div>
</div>

<?php include "include/footer.php"; ?>