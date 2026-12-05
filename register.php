<?php
session_start();
include 'config.php';
$conn=mysqli_connect($host, $user, $pass, $database);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $name=$_POST['name'];
    $login=$_POST['login'];
    $mail=$_POST['mail'];
    $password=$_POST['password'];
    $sql="INSERT INTO users (name, login, mail, password) VALUES ('$name', '$login', '$mail', '$password')";
    $result=$conn->query($sql);
    if ($result !== false) {
        header("Location: login.php");
        exit();
    } else {
        echo "Ошибка регистрации";
    }
}
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<div class="container mt-4">
    <h1>Вход</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Почта</label>
            <input type="email" name="mail" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Вход</button>
    </form>
</div>
<?php include 'temp/footer.php'; ?>