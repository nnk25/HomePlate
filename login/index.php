<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/login.css" />
    <script>
        function login() {
            const username = document.getElementById("username").value
            const password = document.getElementById("password").value
            
            fetch('../api/auth/check/?email='+username)
                .then(res => res.json())
                .then(res => validate(res))

            function validate(response) {
                if(response.error) {
                    document.querySelectorAll(".form-container")[1].style.display="";
                    document.getElementById("password").style.display = "none";
                    document.getElementById("error").innerText = "User not found! Create an account now.";
                    const cpassword = document.getElementById("cpassword").value
                    if(cpassword) {

                        const confirmPassword = document.getElementById("cpassword2").value;
                        if(cpassword == confirmPassword) {
                            fetch('../api/auth/register/', 
                                {method: "POST", 
                                body: JSON.stringify({email: username, password: password})
                                }
                            )
                                .then((res) => {
                                    if(!res.ok) throw new Error("Registration failed.")
                                        return res.json()
                                })
                                .then(data => {
                                    window.location.href= "../feed"
                                })
                        } else {
                    document.getElementById("error").innerText = "Passwords don't match";
                        }
                    }
                } else {
                    document.getElementById("error").innerText = "";
                    document.getElementById("password").style.display = "";
                    if(password) {
                        fetch('../api/auth/login/', {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({ email: username, password: password })
                        })
                        .then(res => {
                            document.getElementById("error").innerText = "Incorrect password";
                            if (!res.ok) {throw new Error("Login failed");
                            }

                            return res.json();
                        })
                        .then(data => {
                            console.log(data)
                            console.log(data.data.token)
                            localStorage.setItem("token", data.data.token)
                            window.location.href = "../feed/"
                        })
                        .catch(err => {
                            console.error("Error:", err);
                        });
                        
                    }
                }
            }
        }
    </script>
</head>

<body>
    <div class="main">

        <?php
            include "../includes/components/searchnav.php";
            ?>

        <div class="login-container">
            <h1>Welcome to <img src="../assets/img/green-logo.svg" alt=""></h1>
            <div class="form-container">
                <input type="text" placeholder="Username/Email" id="username" value=""/><br>
                <input type="text" style="display:none" placeholder="Password" id="password" value=""/><br>
                <div class="form-container" style="display: none;">
                    <input type="password" id="cpassword" placeholder="Password">
                    <input type="password" id="cpassword2" placeholder="Confirm Password">
                </div>
                <div id="error"></div>
                <button class="login-btn" onClick={login()}>Login</button><br>
                <a href="/forgot-password">Forgot password?</a>
            </div>
        </div>



        <div class="bottom">
            <a href="/chef">Become a Chef</a>
            |
            <a href="/deliver">Join as a Delivery Driver</a>
        </div>

        <?php
        include "../includes/components/footer.php";
        ?>
    </div>

    
</body>

</html>