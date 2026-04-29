<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h1>Login</h1>
    <?php echo form_open('login-auth') ?>
    Email : <input type="text" name="email" id=""><br>
    Password : <input type="password" name="password" id=""><br>
    <input type="submit" value="Login">
    <?php echo form_close() ?>
</body>

</html>