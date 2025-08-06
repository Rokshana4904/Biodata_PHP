<?php
require './config/database.php';

if (!isset($_SESSION['user-id'])) {
    header('location: login.php');
    die();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('location: login.php');
    die();
}

$query = "SELECT * FROM biodata ORDER BY created_at DESC";
$result = mysqli_query($connection, $query);

if (isset($_GET['delete_id'])) {
    $delete_id = filter_var($_GET['delete_id'], FILTER_SANITIZE_NUMBER_INT);

    $delete_query = "DELETE FROM biodata WHERE id=$delete_id";
    $delete_result = mysqli_query($connection, $delete_query);

    if (mysqli_errno($connection)) {
        $_SESSION['view-biodata-error'] = "Failed to delete biodata";
    } else {
        $_SESSION['view-biodata-success'] = "Biodata deleted successfully";
        header('location: index.php');
        die();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Biodata - Marriage Biodata System</title>
    <link rel="stylesheet" href="./style.css">
    <style>
        .table-container {
    overflow-x: auto;
    margin-top: 30px;
    width: 100%;
    border-radius: var(--border-radius);
    background: white;
    box-shadow: var(--box-shadow);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
    font-size: 0.9em;
    border-radius: var(--border-radius);
    overflow: hidden;
}

table thead tr {
    background-color: var(--primary-color);
    color: white;
    text-align: left;
    font-weight: 600;
    letter-spacing: 0.3px;
}

table th,
table td {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
}

table tbody tr {
    transition: var(--transition);
}

table tbody tr:nth-of-type(even) {
    background-color: #f8fafc;
}

table tbody tr:last-of-type {
    border-bottom: 2px solid var(--primary-color);
}

table tbody tr:hover {
    background-color: var(--light-color);
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-edit {
    background-color: #3b82f6;
    color: white;
    padding: 6px 12px;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-edit:hover {
    background-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
}

.btn-delete {
    background-color: #ef4444;
    color: white;
    padding: 6px 12px;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-delete:hover {
    background-color: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.btn-logout {
    background-color: #f97316;
    color: white;
    padding: 6px 12px;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-logout:hover {
    background-color: #ea580c;
    transform: translateY(-2px);
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.3);
}

.no-records {
    text-align: center;
    padding: 30px;
    color: #64748b;
    font-size: 1em;
    background: white;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.btn-add {
    background-color: var(--primary-color);
    color: white;
    padding: 10px 20px;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    font-size: 14px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 8px rgba(42, 157, 143, 0.3);
}

.btn-add:hover {
    background-color: #24857a;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(42, 157, 143, 0.4);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    table th,
    table td {
        padding: 10px 12px;
        font-size: 0.85em;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 6px;
    }
    
    .btn-edit,
    .btn-delete,
    .btn-logout {
        width: 100%;
        justify-content: center;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
    </style>
</head>

<body style="width: 100%;">
    <div style="width: 100%;">
        <?php if (isset($_SESSION['view-biodata-error'])): ?>
            <div class="alert-message error">
                <p><?= $_SESSION['view-biodata-error'];
                    unset($_SESSION['view-biodata-error']); ?></p>
            </div>
        <?php elseif (isset($_SESSION['view-biodata-success'])): ?>
            <div class="alert-message success">
                <p><?= $_SESSION['view-biodata-success'];
                    unset($_SESSION['view-biodata-success']); ?></p>
            </div>
        <?php endif ?>

        <div class="page-header">
            <div class="form-header">
                <h1>All Biodata Records</h1>
                <p>View, edit or delete marriage biodata records</p>
            </div>
            <div class="header-actions">
                <a href="add-biodata.php" class="btn-add">Add New Biodata</a>
                <a href="index.php?logout=true" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="table-container" style="width: 100%;">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Religion</th>
                            <th>Education</th>
                            <th>Occupation</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($biodata = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $biodata['id'] ?></td>
                                <td><?= htmlspecialchars($biodata['full_name']) ?></td>
                                <td><?= $biodata['age'] ?></td>
                                <td><?= ucfirst($biodata['gender']) ?></td>
                                <td><?= ucfirst($biodata['religion']) ?></td>
                                <td><?= ucfirst(str_replace('-', ' ', $biodata['education'])) ?></td>
                                <td><?= htmlspecialchars($biodata['occupation']) ?></td>
                                <td><?= date('M j, Y', strtotime($biodata['created_at'])) ?></td>
                                <td class="action-buttons">
                                    <a href="edit-biodata.php?id=<?= $biodata['id'] ?>" class="btn-edit">Edit</a>
                                    <a href="index.php?delete_id=<?= $biodata['id'] ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-records">
                    <p>No biodata records found. <a href="index.php">Create your first biodata</a></p>
                </div>
            <?php endif ?>
        </div>
    </div>
</body>

</html>