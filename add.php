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

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class="text-center">Add Station</h2>
            <div
                class="container col-5 p-4 border rounded shadow my-3"
            >
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="City"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Station name</label>
                        <textarea class="form-control" name="name" id="" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Choose file</label>
                        <input
                            type="file"
                            class="form-control"
                            name="image"
                            id=""
                            placeholder=""
                            aria-describedby="fileHelpId"
                        />
                      
                    </div>
                    
                    
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </form>
            </div>
            

        </main>
           <!-- Footer -->
    <footer>

        <p class="mb-0">
            © 2026 Charging Station. All Rights Reserved.
        </p>

    </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
