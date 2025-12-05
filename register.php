<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
</head>
<body>

<form method="POST" action="process_register.php" style="text-align: center;margin-top: 50px;">
    <label for="username">Username: </label><br>
    <input type="text" name="username" placeholder="Username"><br>
    <label for="Email">Email: </label><br>
    <input type="email" name="email" placeholder="Email"><br>
    <label for="phone">Phone Number: </label><br>
    <input type="text" name="phone" placeholder="Phone Number"><br>
    <label for="password">Passowrd: </label><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit" name="submit">Register</button>
    <button type="reset" name="cancel">Cancel</button>
</form>

</body>
</html>
