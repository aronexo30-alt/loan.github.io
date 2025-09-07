<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sign Up </title> 
    <link rel="stylesheet" href="Register.css">

   </head>
<body>
  <div class="wrapper">
    <h2>Registration</h2>
    <form method="POST" action="registerscript.php">
      <div class="input-box">
        <input type="text" placeholder="Enter your name" name = "Name">
      </div>
      <div class="input-box">
        <input type="text" placeholder="Enter your email" name = "Email">
      </div>
      <div class="input-box">
        <input type="password" placeholder="Create password" name = "Password">
      </div>
      <div class="input-box">
        <input type="password" placeholder="Confirm password" name= "Cpassword">
      </div>
      <div class="policy">
        <input type="checkbox">
        <h3>I accept all terms & condition</h3>
      </div>
      <div class="input-box button">
			<input type="submit" value="Register Now" name = "submit_btn">
      </div>
      <div class="text">
        <h3>Already have an account? <a href="login.php">Login now</a></h3>
      </div>
    </form>
  </div>
</body>
</html>