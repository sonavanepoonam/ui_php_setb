


<?php 

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $pass = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $dateofbirth = $_POST["dob"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $utype = $_POST["utype"];
    $preferred_vehicle = $_POST["preferred_vehicle"];

    $sql = $conn->prepare("INSERT INTO user 
    (name, email, password, phone, dateofbirth, address, city, utype, `preferred vehicle`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $sql->bind_param(
        "sssssssss",
        $name,
        $email,
        $pass,
        $phone,
        $dateofbirth,
        $address,
        $city,
        $utype,
        $preferred_vehicle
    );

    if ($sql->execute()) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $sql->error;
    }

    $sql->close();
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
            padding-top: 30px;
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
            border-radius: 15px !important;
            padding: 30px !important;
        }

        .navbar {
            background: linear-gradient(120deg, #ffffff, #fce7f3);
            padding: 20px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar .container {
            border-radius: 15px;
            padding: 20px 30px !important;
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

        .nav-link:hover {
            color: #bf0b62;
        }

        .nav-link.active {
            color: #bf0b62;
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

        .form-control {
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 5px #c4b5fd;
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

    </style>
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class="text-center">Register With Us</h2>
            <div class="container col-5 p-3 border rounded shadow mt-4">
                <form action="" method="POST">
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id="formId1"
                            placeholder=""
                        required/>
                        <label for="formId1"> Full Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id="formId2"
                            placeholder=""
                       required />
                        <label for="formId2">Email</label>
                    </div>
                     <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="phone"
                            id="formId1"
                            placeholder=""
                        required/>
                        <label for="formId1">Phone</label>
                    </div>
                     <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="password"
                            id="formId1"
                            placeholder=""
                       required />
                        <label for="formId1">Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="datetime-local"
                            class="form-control"
                            name="dob"
                            id="formId3"
                            placeholder=""
                       required />
                        <label for="formId3">Date of Birth</label>
                    </div>
                     <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id="formId1"
                            placeholder=""
                        required/>
                        <label for="formId1">Address</label>
                         <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id="formId1"
                            placeholder=""
                        required/>
                        <label for="formId1">City</label>
                    </div>
                      <div class="form-floating mb-3">
        
                        <select name="category" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="individual">individual</option>
                            <option value="Business">Business</option>
                            
                        </select>
                         <label for="formId3">User Type</label>
                    </div>
                      <div class="form-floating mb-3">
        
                        <select name="category" class="form-control" required>
                            <option value="">Preferred Vehicle</option>
                            <option value="Concert">Two Wheeler</option>
                            <option value="Workshop">Four Wheeler</option>
                            <option value="Conference">Commercial</option>
                          
                        </select>
                         <label for="formId3">Preferred Vehicle</label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                </form>
            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>

        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

read my daatabase values..and change the values of code like the db...just modify it










