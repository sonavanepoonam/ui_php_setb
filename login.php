<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    $sql = $conn->prepare("SELECT id, password FROM user WHERE email=?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $sql->bind_result($id, $db_password);
    if ($sql->fetch()) {
        if (password_verify($pass, $db_password)) {
            $_SESSION["id"] = $id;
            $_SESSION["email"] = $email;
            header("Location: home.php");
            exit();
        } else {
            echo "Invalid Password";
        }
    } else {
        echo "User not found";
    }
    $sql->close();
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <title>Title</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
        <style>
            body {
                background: linear-gradient(120deg, #5d97e2, #e298c2);
                min-height: 100vh;
                padding-top: 30px;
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

            .form-control {
                border-radius: 8px;
            }

            .form-control:focus {
                border-color: #8b5cf6;
                box-shadow: 0 0 5px #a318d5;
            }

            .btn-primary {
                background-color: #ba1586;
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
    <header></header>

    <main>
        <h2 class="text-center">Login With Us</h2>

        <div class="container col-5 p-3 border rounded shadow mt-4">
            <form action="" method="POST">

                <div class="form-floating mb-3">
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id="formId1"
                        placeholder=""
                        required
                    >
                    <label for="formId1">Email</label>
                </div>

                <div class="form-floating mb-3">
                    <input
                        type="password"
                        class="form-control"
                        name="pass"
                        id="formId2"
                        placeholder=""
                        required
                    >
                    <label for="formId2">Password</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit
                </button>

            </form>
        </div>
    </main>

    <footer></footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



