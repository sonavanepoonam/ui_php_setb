
<?php


include 'db.php';


?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Home</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: linear-gradient(
                120deg,
                #5d97e2,
                #e298c2,
                #8b5cf6,
                #5d97e2
            );

            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .container {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
        }

        .navbar {
            background: linear-gradient(120deg, #ffffff, #fca7d7);
            padding: 20px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar .container {
            border-radius: 15px;
            padding: 20px 30px;
        }

        .navbar-brand {
            color: #bf0b62;
            font-weight: bold;
            font-size: 28px;
        }

        .nav-link {
            color: #333;
            font-weight: 500;
            margin: 0 8px;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #bf0b62;
        }

        .nav-link.active {
            font-weight: bold;
        }

        .btn-outline-success {
            color: #bf0b62;
            border-color: #bf0b62;
            border-radius: 8px;
        }

        .btn-outline-success:hover {
            background-color: #bf0b62;
            color: white;
            border-color: #bf0b62;
        }

        .btn-primary {
            background-color: #bf0b62;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #5b21b6;
        }

        .carousel-item img {
            height: 400px;
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            padding: 15px;
        }

        .event-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-card img {
            height: 220px;
            object-fit: cover;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media (max-width: 576px) {
            .navbar .container {
                padding: 15px !important;
            }

            .carousel-item img {
                height: 250px;
            }

            .navbar-brand {
                font-size: 20px;
            }
        }
    </style>

</head>

<body>

    <!-- Navbar Section -->
    <header>

        <nav class="navbar navbar-expand-sm navbar-light">

            <div class="container">

                <a class="navbar-brand" href="#">
                    <h3>Hello <?php echo htmlspecialchars($_SESSION['email']); ?></h3>
                </a>

                <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse" id="collapsibleNavId">

                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">

                        <li class="nav-item">
                            <a class="nav-link active" href="home.php">
                                Home
                            </a>
                        </li>

                     <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="add.php" aria-current="page"
                                    > ➕ Add Station
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                Dashboard
                            </a>
                        </li>
                            
                        </ul>

                    </ul>

                    <div class="d-flex flex-wrap gap-2 my-2 my-lg-0">

                        <a class="btn btn-outline-success"
                            href="csv.php">
                            Generate CSV
                        </a>

                        <a class="btn btn-outline-success"
                            href="pdf.php">
                            Generate PDF
                        </a>

                        <a class="btn btn-outline-success"
                            href="logout.php">
                            Logout
                        </a>

                    </div>

                </div>

            </div>

        </nav>

    </header>


    <!-- Carousel Section -->
    <div class="container mt-4">

        <h2 class="text-center mb-4">
            Welcome to Charging Station
        </h2>

        <div id="eventCarousel"
            class="carousel slide"
            data-bs-ride="carousel">

            <!-- Carousel Indicators -->
            <div class="carousel-indicators">

                <button type="button"
                    data-bs-target="#eventCarousel"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true">
                </button>

                <button type="button"
                    data-bs-target="#eventCarousel"
                    data-bs-slide-to="1">
                </button>

                <button type="button"
                    data-bs-target="#eventCarousel"
                    data-bs-slide-to="2">
                </button>

            </div>


            <!-- Carousel Images -->
            <div class="carousel-inner">

                <div class="carousel-item active">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSrX35ge0jAi4H3-Jc23nAJqAZf5gSWQtuUIcfgVHG7yQ&s"
                        class="d-block w-100"
                        alt="Music Concert">

                    <div class="carousel-caption">
                        <h3>FULL CHAHRGING STATION</h3>
                        <p>Charging & Payments: Open 24/7 with NFC mobile payments, though users note fast charging is not available at this hub.</p>
                    </div>

                </div>


                <div class="carousel-item">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRnBfVwsDg0cYlVdslvi74tD2jD0EN3yFUrGHRpKl20lw&s=10"
                        class="d-block w-100"
                        alt="Conference">

                    <div class="carousel-caption">
                        <h3>PUBLIC EV CHARGING</h3>
                        <p>Location: Situated in the basement of the BMC parking lot near Vasant Pride in Thakur Complex.</p>
                    </div>

                </div>


                <div class="carousel-item">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQxhdo1NoCFKnYv8DEhF17qBIjrJw0ePJITTW8GjLfKtQ&s=10"
                        class="d-block w-100"
                        alt="Workshop">

                    <div class="carousel-caption">
                        <h3>SMART CHARGING INFRASTRUCTUTRE</h3>
                        <p>Status & Access: Primarily geared toward two-wheelers with dedicated scooter parking; recent check-ins note 1 of the 2 chargers is operational.</p>
                    </div>

                </div>

            </div>


            <!-- Previous Button -->
            <button class="carousel-control-prev"
                type="button"
                data-bs-target="#eventCarousel"
                data-bs-slide="prev">

                <span class="carousel-control-prev-icon"></span>

            </button>


            <!-- Next Button -->
            <button class="carousel-control-next"
                type="button"
                data-bs-target="#eventCarousel"
                data-bs-slide="next">

                <span class="carousel-control-next-icon"></span>

            </button>

        </div>

    </div>


    <!-- Featured Events Section -->
    <div class="container mt-5">

        <h2 class="text-center mb-4">
            Featured Devices
        </h2>

        <div class="row g-4">


            <!-- Event Card 1 -->
            <div class="col-md-4">

                <div class="card event-card h-100">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRnBfVwsDg0cYlVdslvi74tD2jD0EN3yFUrGHRpKl20lw&s=10"
                        class="card-img-top"
                        alt="Technology Conference">

                    <div class="card-body">

                        <h5 class="card-title">
                            Tech Devices 2025
                        </h5>

                        <p class="card-text">
                            Status & Access: Primarily geared toward two-wheelers with dedicated scooter parking; recent check-ins note 1 of the 2 chargers is operational.
                        </p>

                        <a href="register.php" class="btn btn-primary">
                            Register Now
                        </a>

                    </div>

                </div>

            </div>


            <!-- Event Card 2 -->
            <div class="col-md-4">

                <div class="card event-card h-100">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4moXL5f_uRWYcjHCDBZIIaFCV9DGyig-ibN51YQh2wQ&s"
                        class="card-img-top"
                        alt="Music Concert">

                    <div class="card-body">

                        <h5 class="card-title">
                         Location
                        </h5>

                        <p class="card-text">
                         Location: Situated in the basement of the BMC parking lot near Vasant Pride in Thakur Complex and also have the places in vasai virar.
                        </p>

                        <a href="register.php" class="btn btn-primary">
                            Register Now
                        </a>

                    </div>

                </div>

            </div>


            <!-- Event Card 3 -->
            <div class="col-md-4">

                <div class="card event-card h-100">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTM-AmWMeLiZYbatbF2IOcl99YB3w-lw6WEaFPUNREB4Q&s"
                        class="card-img-top"
                        alt="Workshop">

                    <div class="card-body">

                        <h5 class="card-title">
                            Technology
                        </h5>

                        <p class="card-text">
                           Status & Access: Primarily geared toward two-wheelers with dedicated scooter parking; recent check-ins note 1 of the 2 chargers is operational.
                        </p>

                        <a href="register.php" class="btn btn-primary">
                            Register Now
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Footer -->
    <footer>

        <p class="mb-0">
            © 2026 Charging Station. All Rights Reserved.
        </p>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
