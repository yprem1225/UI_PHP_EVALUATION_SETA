
<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"],PASSWORD_DEFAULT);
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $acc_type = $_POST["account_type"];
    $con_type = $_POST["preferred_contact"];

    if(empty($full_name) || empty($phone) || empty($email) || empty($password) || empty($dob) || empty($address) || empty($city) || empty($acc_type)|| empty($con_type)){
        $message = "ALL FIELDS ARE REQUIRED";
    }else {
        $sql=$con->prepare("insert into user(full_name,email,password,phone,dob,address,city,account_type,preferred_contact)values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param("sssssssss",$full_name,$email,$password,$phone,$dob,$address,$city,$acc_type,$con_type);

        if($sql->execute()){
            header("location:login.php");
            exit();
        }
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <title>Register | Create Account</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet" />

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff, #f5f3ff, #dbeafe);
            font-family: 'Segoe UI', sans-serif;
            padding: 40px 15px;
        }

        .register-card {
            max-width: 850px;
            margin: auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
        }

        .register-heading {
            text-align: center;
            margin-bottom: 8px;
            font-weight: 700;
            color: #1e293b;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        .form-select {
            font-size: 15px;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: #4f46e5;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #3730a3;
            transform: translateY(-2px);
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
        }

        .login-text a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .section-heading {
            font-size: 17px;
            font-weight: 700;
            color: #4f46e5;
            margin: 25px 0 18px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        @media(max-width: 576px) {
            .register-card {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="register-card">

            <h2 class="register-heading">Create Your Account</h2>

            <p class="subtitle">
                Fill in your details to get started
            </p>

            <?php if(isset($message)) { ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form action="" method="post">

                <h5 class="section-heading">Personal Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control"
                            name="full_name" placeholder="Enter your full name" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control"
                            name="email" placeholder="example@gmail.com" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control"
                            name="password" placeholder="Create a password" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control"
                            name="phone" placeholder="Enter phone number" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control"
                            name="dob" required>
                    </div>

                </div>

                <h5 class="section-heading">Address Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control"
                            name="address" placeholder="Enter your address" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control"
                            name="city" placeholder="Enter your city" required>
                    </div>

                </div>

                <h5 class="section-heading">Account Preferences</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Type</label>
                        <select class="form-select" name="account_type" required>
                            <option value="" selected disabled>Select Account Type</option>
                            <option value="cutomer">Customer</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Preferred Contact</label>
                        <select class="form-select" name="preferred_contact" required>
                            <option value="" selected disabled>Select Contact Method</option>
                            <option value="phone">Phone</option>
                            <option value="sms">SMS</option>
                            <option value="email">Email</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-register mt-3">
                    Create Account
                </button>

            </form>

            <p class="login-text">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
