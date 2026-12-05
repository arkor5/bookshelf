<?php
session_start();
include 'config.php';
$host='localhost';
$user='root';
$pass='';
$database='bookshelf';
$conn=mysqli_connect($host, $user, $pass, $database);
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $userid=$_SESSION['userid'];
    $bookid=$_POST['bookid'];
    $date=$_POST['date'];
    $payment=$_POST['payment'];
    $sql="INSERT INTO requests (userid, bookid, date, payment, status, review) VALUES ('$userid', '$bookid', '$date', '$payment', 'Новый', '')";
    $result=$conn->query($sql);
    if ($result !== false) {
        header("Location: requests.php");
        exit();
    } else {
        echo "Ошибка";
    }
}
$result=$conn->query("SELECT * FROM books");
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<h1>Оформить заказ</h1>
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Книга</label>
        <select name="bookid" class="form-select" required>
            <?php foreach ($result as $row): ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['title']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Дата</label>
        <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Способ оплаты</label>
        <div class="form-check">
            <input type="radio" name="payment" value="Наличными" class="form-check-input" required>
            <label class="form-check-label">Наличными</label>
        </div>
        <div class="form-check">
            <input type="radio" name="payment" value="Переводом" class="form-check-input">
            <label class="form-check-label">Переводом</label>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Отправить</button>
</form>
<?php include 'temp/footer.php'; ?>