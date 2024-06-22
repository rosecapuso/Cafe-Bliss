<?php
session_start();
include('php/Conn.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: intro.php");
  exit;
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Candal&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="/styles/profile.css">
</head>

<body>
  <!-- MechiConnect Heading -->
  <nav class="MechiLogo ps-3 pe- pt-2 pb-2 navbar navbar-dark navbar-expand-lg fixed-top">
    <div class="container-fluid">

      <!--Logo-->
      <a class="pe-4 me-3 navbar-brand logo" href="index.php">Mechi<span>Connect</span></a>

      <!--Menubar-->
      <button class="menubar navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navigation Menus -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <!--Searchbox-->
        <div class="pt-2 pb-2">
          <div class="d-flex input-group bg-light searchbox">
            <input type="text" class="expand searchbox form-control" id="searchbox" placeholder="Search.." aria-label="Recipient's username" aria-describedby="basic-addon2">
            <div class="input-group-append">
              <button class="ms-2 btn btn-light rounded-circle" type="button">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </div>
          </div>
        </div>

        <ul class="navg navbar-nav ms-auto mb-2 mb-lg-0">

          <!--home-->
          <li class="nav-item me-3">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>

          <!--Notification-->
          <li class="notifmenu nav-item me-3" id="notifmenu">
            <button class="notif-button nav-link">
              <i class="fa-regular fa-bell"></i>
              <div class="notifications bg-light">
                <div class="onenotif pt-3" id="onenotif">
                  Notification will appear here
                  <hr>
                </div>
                <div class="More mb-3">
                  <a href="#">
                    More <i class="fa-solid fa-caret-down"></i>
                  </a>
                </div>
              </div>
            </button>
          </li>

          <!--Profile-->
          <li class="profilemenu nav-item" id="profilemenu">
            <button class="profile-button nav-link">
              <i class="fa-regular fa-user"></i>
              <ul class="ps-2 pt-2 pb-2 profile-drop bg-light text-dark">
                <li onclick="window.location = '/userprofile.php'"><i class="fa-regular fa-user"></i> &nbsp; My Profile</li>
                <li onclick="window.location = '/logout.php'"><i class="fa-solid fa-right-from-bracket"></i> <span href="/logout.php">&nbsp; Logout</span></li>
              </ul>
            </button>
      </div>
      </li>

      </ul>
    </div>
    </div>
  </nav>

  <!--Main Section (Create Post and News Section) -->
  <section class="main-section">

    <?php
    $usernameError = null;
    $passwordError = null;

    // Update account
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $email = isset($_POST["email"]) ? $_POST["email"] : false;
      $username = isset($_POST["username"]) ? $_POST['username'] : false;
      $password = isset($_POST["password"]) ? $_POST['password'] : false;
      $confirm_password = isset($_POST["confirm_password"]) ? $_POST['confirm_password'] : false;
      $phone = isset($_POST["phone"]) ? $_POST['phone'] : "";
      $address = isset($_POST["address"]) ? $_POST['address'] : "";
      $profile = isset($_FILES['profile']) ? $_FILES['profile'] : false;

      if ($profile) {

        $from = $profile['tmp_name'];
        $filename = $profile['full_path'];
        $target_dir = "images/";

        if (!file_exists($target_dir)) {
          mkdir($target_dir, 777, true);
        }
        $to = $target_dir . $filename;


        if (!move_uploaded_file($from, $to)) {
          $error = "failed to save image to $to";
          $profile = false;
        } else {
          $profile = $to;
        }
      } else {
        $profile = false;
      }

      if (empty($_POST['username'])) {
        $usernameError = 'User name field should not be empty';
      } else {
        $username = $_POST['username'];
      }

      if ($password && $confirm_password) {
        if ($password != $confirm_password) {
          $passwordError = "Both password don't match.";
        } else {
          $password = password_hash($password, PASSWORD_DEFAULT);
        }
      }

      function isValidEmail($email)
      {
        // Define the regular expression pattern for validating an email address
        $pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";

        // Use preg_match to check if the email matches the pattern
        if (preg_match($pattern, $email)) {
          return true;
        } else {
          return false;
        }
      }

      $email_error = null;
      if ($email && !isValidEmail($email)) {
        $email_error = "Invalid email address";
      }

      function isValidPhone($phone)
      {
        // Define the regular expression pattern for validating an email address
        $ph_pattern = "/^(?:\+97798|\b98)\d{8}$/";


        // Use preg_match to check if the email matches the pattern
        if (preg_match($ph_pattern, $phone)) {
          return true;
        } else {
          return false;
        }
      }

      $phoneError = null;
      if (!$profile && $email && $phone && !isValidPhone($phone)) {
        $phoneError = "Invalid phone number";
      }

      // If no errors, continue
      if (!$email_error && !$usernameError && !$passwordError && !$phoneError) {
        $sql = "SELECT * FROM user WHERE user_id='$user_id' LIMIT 1";

        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if (!$password) {
          $password = htmlspecialchars($row['password']);
        }

        if (!$profile) {
          $profile = $row['profile'];
        }

        $update_sql = "UPDATE user SET username='$username', email='$email', password='$password', phone='$phone', address='$address', profile='$profile' WHERE user_id='$user_id'";
        $conn->query($update_sql);

        $sql = "SELECT * FROM user WHERE user_id='$user_id' LIMIT 1";

        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        echo '<script>window.location = "/profileinfo.php" </script>';
      } else {

        $sql = "SELECT * FROM user WHERE user_id='$user_id' LIMIT 1";

        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
      }
    } else {
      $sql = "SELECT * FROM user WHERE user_id='$user_id' LIMIT 1";

      $result = $conn->query($sql);
      $row = $result->fetch_assoc();
    }

    ?>
    <!-- Profile Section -->
    <div class="col-4 p-5 profile-section">
      <div class="profilepn">
        <form method="POST" action="profileinfo.php">
        </form>
        <img onclick="document.getElementById('profile').click()" src="<?php echo $row['profile'] ?>" class="rounded-circle profile-pic" width="240" height="240">
        <div class="profile-name p-4"> <?php echo $_SESSION["username"]; ?> </div>
        <table class="profile-info">
          <tr>
            <td>1</td>
            <td>1B</td>
            <td>999+</td>
          </tr>
          <tr>
            <td>Posts</td>
            <td>Followers</td>
            <td>Following</td>
          </tr>
        </table>
        <a href="userprofile.php" class="edit-profile-btn btn btn-info text-light m-4"><i class="fa-solid fa-arrow-right-from-bracket"></i> Back</a>
      </div>
    </div>

    <!--Profile Edit Section-->
    <div class="col-8 Userpage px-3">
      <form class="card m-3" method="POST" enctype="multipart/form-data">
        <input class="d-none" type="file" accept="image/*" id="profile" name="profile" onchange="this.form.submit()">

        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Username</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              <input type="text" name="username" class="form-control" required value="<?php echo isset($_POST['username']) ? $_POST['username'] : $row['username'] ?> ">
              <span class="error text-danger"><?php if (isset($usernameError))
                                                echo $usernameError ?></span>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Email</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              <input type="text" name="email" class="form-control" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : $row['email']; ?>">

              <span class="error text-danger"><?php if (isset($email_error))
                                                echo $email_error ?></span>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Phone</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              <input type="text" name="phone" class="form-control" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : $row['phone'] ?>">
              <span class="error text-danger"><?php if (isset($phoneError))
                                                echo $phoneError ?></span>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Address</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              <input type="text" name="address" class="form-control" value="<?php echo isset($_POST['address']) ? $_POST['address'] : $row['address'] ?>">
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Password</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              <input type="password" name="password" class="form-control" placeholder="******"> (New password)
            </div>
            <div class="col-sm-3">
              <!-- blank -->
            </div>
            <div class="col-sm-9 text-secondary mt-1">
              <input type="password" name="confirm_password" class="form-control" placeholder="******"> (Confirm
              password)
              <div class="error text-danger col-sm-9"><?php if (isset($passwordError))
                                                        echo $passwordError ?></div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-12">
              <button type="submit" class="edit-button btn btn-info text-light" href="profileinfo.php" id="save-changes"><i class="fa-regular fa-bookmark"></i> &nbsp;Save Changes</button>
              <a class="edit-button btn btn-info text-light" href="profileinfo.php" id="cancel-changes"><i class="fa-solid fa-xmark"></i> &nbsp; Cancel</a>
            </div>
          </div>
        </div>
    </div>
    </div>
    </div>

  </section>


  <!-- cev <br> brnfr <br> rfrk <br> brjfr <br>rkbfe <br> rbfjr <br> rbf <br> rbfr <br> rjfkr <br> rfkr rhfr <br> rhifr <br> brfjr <br> rbjkfhr <br> uefigsf <br> fbesf <br> rbf <br> -->


</body>

</html>
