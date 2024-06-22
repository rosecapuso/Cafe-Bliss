<?php
// session_start();
include ('php/login-signup.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles/intro.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@iconscout/unicons@4.0.8/css/line.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Candal&family=Lora:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <!--Header-->
    <header class="headings">
        <nav class="navi">
            <a href="#" class="Mechi-logo">Mechi<span>Connect</span></a>

            <ul class="navi-items pt-3 me-5">
                <li>
                    <a href="#" class="text-light navi-link me-3">Home</a>
                    <a href="#" class="text-light navi-link">About</a>
                </li>
            </ul>

            <button class="login-button" id="form-open">Login</button>
        </nav>
    </header>

    <section class="home" id="home">


        <div class="introduction">
            <p>We welcome you to our site, where vibrant discussions flourish, connections are made, and voices are
                heard, whether anonymously or openly.
                Join us in shaping the pulse of campus life, one conversation at a time. </p>

            <button id="get-started"> Get Started </button>
        </div>

        <div class="form-container">
            <span class="form-close">
                <i class="fa-regular fa-circle-xmark"></i>
            </span>

            <!--Login-->
            <div class="login-form">
                <form action="" method="post">
                    <h2>Login</h2>

                    <div class="input-box">
                        <input name="email" type="email" placeholder="Enter your mail" required />
                        <i class="uil uil-envelope-alt email"></i>
                        <div class="error" name="emailerr"></div>
                    </div>

                    <div class="input-box mt-4 mb-3">
                        <input type="password" name="password" placeholder="Enter your password" required />
                        <i class="uil uil-lock password"></i>
                        <i class="uil uil-eye-slash pw-hide"></i>
                    </div>

                    <div class="option-field">
                        <span class="checkbox">
                            <input type="checkbox" id="check" />
                            <label for="check">Remember me</label>
                        </span>
                        <a href="#" class="forgot-pw">Forgot Password?</a>
                    </div>
                    <input type="submit" class="login-button" id="form-open" name="submit" value="LOG IN">
                    <!-- <button class="login-button" id="form-open">Login</button> -->

                    <div class="signup">
                        Don't have an account? <a href="#" id="signup">Signup</a>
                    </div>
                </form>
            </div>


            <!--Signin-->
            <div class="signup-form">
                <form action="" method="post">
                    <h2>Signup</h2>

                    <div class="input-box">
                        <input type="text" name="username" placeholder="Create username" required />
                        <i class="uil uil-user username"></i>
                    </div>

                    <div class="input-box">
                        <input type="email" name="email" placeholder="Enter mail" required />
                        <i class="uil uil-envelope-alt email"></i>
                    </div>

                    <div class="input-box mt-4 mb-3">
                        <input type="password" placeholder="Create password" name="password" required />
                        <i class="uil uil-lock password"></i>
                        <i class="uil uil-eye-slash pw-hide"></i>
                    </div>

                    <div class="input-box mt-4 mb-3">
                        <input type="password1" placeholder="Confirm password" name="password1" required />
                        <i class="uil uil-lock password"></i>
                        <i class="uil uil-eye-slash pw-hide"></i>
                    </div>

                    <!-- <button class="login-button" type="submit" name="signup">Signup</button> -->
                    <input type="submit" class="login-button" name="signup" value="SIGN UP">

                    <div class="signup">
                        Already have an account? <a href="#" id="login">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        const formOpenBtn = document.querySelector("#form-open"),
            getStarted = document.querySelector("#get-started")
        home = document.querySelector("#home"),
            formContainer = document.querySelector(".form-container"),
            formCloseBtn = document.querySelector(".form-close"),
            signupBtn = document.querySelector("#signup"),
            loginBtn = document.querySelector("#login"),
            pwShowHide = document.querySelectorAll(".pw-hide");

        formOpenBtn.addEventListener("click", (e) => {
            home.classList.add("show");
            e.preventDefault;
            formContainer.classList.remove("active");
        });

        getStarted.addEventListener("click", (e) => {
            home.classList.add("show");
            e.preventDefault();
            formContainer.classList.add("active");
        });

        formCloseBtn.addEventListener("click", () => home.classList.remove("show"));

        signupBtn.addEventListener("click", (e) => {
            e.preventDefault();
            formContainer.classList.add("active");
        })

        loginBtn.addEventListener("click", (e) => {
            e.preventDefault();
            formContainer.classList.remove("active");
        })

        pwShowHide.forEach((icon) => {
            icon.addEventListener("click", () => {
                let getPwInput = icon.parentElement.querySelector("input");
                if (getPwInput.type === "password") {
                    getPwInput.type = "text";
                    icon.classList.replace("uil-eye-slash", "uil-eye");
                } else {
                    getPwInput.type = "password";
                    icon.classList.replace("uil-eye", "uil-eye-slash");
                }
            });
        });

    </script>
</body>

</html>