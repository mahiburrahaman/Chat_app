<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ragistration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <div class="form flex-column">
            <div class="form-header">
                <h2>realtime chat app</h2>
            </div>
            <div class="form-box">
                <div class="form-box-massage">
                    <p>All input fields should be required</p>
                </div>
                <div class="form-box-inputs">
                    <form action="" method="post" class="form-box-form">
                        <div class="name justify-space-between">
                            <div class="first_name flex-column">
                                <label>first name</label>
                                <input type="text" name="fname" value="">
                            </div>
                            <div class="last_name flex-column">
                                <label>Last Name</label>
                                <input type="text" name="lname" value="">
                            </div>
                        </div>
                        <div class="email">
                            <label> Email</label>
                            <input type="email" name="email" value="">
                        </div>
                        <div class="pass password">
                            <label>Password</label>
                            <input type="password" name="pass" value=""><i class='fa-regular fa-eye'></i>
                        </div>
                        <div class="con_pass password">
                            <label>confirm Password</label>
                            <input type="password" name="confirm_pass" value=""><i class='fa-regular fa-eye'></i>
                        </div>
                        <div class="image">
                            <label> Select Image</label>
                            <input type="file" name="file" class="image" value="">
                        </div>
                        <div class="button">
                            <button type="submit" class="button_submit" name="submit"> Continue to chat</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="form-footer">
                <p> <span>Already signed up? </span> <a href="login.php">Login Now</a></p>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="js/index.js"></script>
    <script src="js/signup.js"></script>
    
</body>
</html>