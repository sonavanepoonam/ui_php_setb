
<?php

include 'db.php';

if (isset($_POST['add_station'])) {

    $station_name = $_POST['station_name'];
    $station_location = $_POST['station_location'];
    $city = $_POST['city'];
    $connector_type = $_POST['connector_type'];
    $charging_power = $_POST['charging_power'];
    $station_status = $_POST['station_status'];
    $technician_name = $_POST['technician_name'];
    $technician_email = $_POST['technician_email'];
    $last_inspection_date = $_POST['last_inspection_date'];

    $sql = "INSERT INTO charging_stations
    (station_name, station_location, city, connector_type,
    charging_power, station_status, technician_name,
    technician_email, last_inspection_date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssdssss",
        $station_name,
        $station_location,
        $city,
        $connector_type,
        $charging_power,
        $station_status,
        $technician_name,
        $technician_email,
        $last_inspection_date
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: dashboard.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM charging_stations ORDER BY id DESC");

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Charging Station Dashboard</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #5d97e2, #e298c2, #8b5cf6, #5d97e2);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            background: linear-gradient(120deg, #ffffff, #fca7d7);
            padding: 15px;
        }

        .navbar-brand {
            color: #bf0b62;
            font-weight: bold;
        }

        .main-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
        }

        h2 {
            color: #bf0b62;
            font-weight: bold;
        }

        .btn-primary {
            background: #bf0b62;
            border: none;
        }

        .btn-primary:hover {
            background: #5b21b6;
        }

        .form-control {
            border-radius: 8px;
        }

        .table-responsive {
            margin-top: 20px;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand fs-4" href="dashboard.php">
            Charging Station Dashboard
        </a>

        <div class="ms-auto">
            <span class="me-3">
                Hello <?php echo clean($_SESSION['email']); ?>
            </span>

            <a href="logout.php" class="btn btn-outline-danger">
                Logout
            </a>
        </div>

    </div>
</nav>


<div class="container main-container">

    <h2 class="text-center mb-4">
        Add Charging Station
    </h2>

  
    <form method="POST" action="dashboard.php">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Station Name</label>
                <input type="text" name="station_name"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Station Location</label>
                <input type="text" name="station_location"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Connector Type</label>
                <input type="text" name="connector_type"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Charging Power (kW)</label>
                <input type="number" name="charging_power"
                    class="form-control" step="0.01" min="0" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Station Status</label>
                <input type="text" name="station_status"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Technician Name</label>
                <input type="text" name="technician_name"
                    class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Technician Email</label>
                <input type="email" name="technician_email"
                    class="form-control" required>
            </div>

     <button type="submit" class="btn btn-primary">
                        Submit
                    </button>

        

    </form>


    <hr class="my-5">


    <h2 class="text-center mb-4">
        Charging Station Records
    </h2>

    <div class="table-responsive">

        <table class="table table-bordered table-striped table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Station Name</th>
                    <th>Station Location</th>
                    <th>City</th>
                    <th>Connector Type</th>
                    <th>Charging Power (kW)</th>
                    <th>Station Status</th>
                    <th>Technician Name</th>
                    <th>Technician Email</th>
                    <th>Last Inspection Date</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td><?php echo clean($row['id']); ?></td>

                            <td><?php echo clean($row['station_name']); ?></td>

                            <td><?php echo clean($row['station_location']); ?></td>

                            <td><?php echo clean($row['city']); ?></td>

                            <td><?php echo clean($row['connector_type']); ?></td>

                            <td><?php echo clean($row['charging_power']); ?></td>

                            <td><?php echo clean($row['station_status']); ?></td>

                            <td><?php echo clean($row['technician_name']); ?></td>

                            <td><?php echo clean($row['technician_email']); ?></td>

                            <td><?php echo clean($row['last_inspection_date']); ?></td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="edit.php?id=<?php echo (int)$row['id']; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this charging station?');">
                                        Delete
                                    </a>

                                </div>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="11" class="text-center">
                            No Charging Station Records Found
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>


<footer>
    <p class="mb-0">
        © 2026 Charging Station. All Rights Reserved.
    </p>
</footer>

</body>
</html>
