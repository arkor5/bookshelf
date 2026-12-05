<?php
session_start();
include 'config.php';
$conn=mysqli_connect($host, $user, $pass, $database);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $login=$_POST['login'];
    $password=$_POST['password'];
    if ($login != 'admin') {
        $result=$conn->query("SELECT * FROM users WHERE login = '$login'");
        $row=$result->fetch_assoc();
        if ($row != false) {
            if ($row['password']==$password) {
                $_SESSION['login']=$login;
                $_SESSION['userid']=$row['id'];
                header("Location: requests.php");
                exit();
            } else {
                echo "Неверный логин или пароль";
            }
        } else {
            echo "Неверный логин или пароль";
        }
    } else {
        if ($password=="admin") {
            $_SESSION['login']=$login;
            $_SESSION['userid']=2;
            header("Location: admin.php");
            exit();
        } else {
            echo "Неверный логин или пароль";
        }
    }
}
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<div class="container mt-4">
    <h1>Вход</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" id="login" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Вход</button>
    </form>
</div>
<?php include 'temp/footer.php'; ?>