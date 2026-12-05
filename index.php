<?php
session_start();
include 'config.php';
$conn=mysqli_connect($host, $user, $pass, $database);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    if (isset($_POST['bookid'])) {
        if (!isset($_SESSION['userid'])) {
            header("Location: login.php");
            exit();
        }
        $bookid=$_POST['bookid'];
        $userid=$_SESSION['userid'];
        $date=date("Y-m-d");
        $conn->query("INSERT INTO requests (userid, bookid, date, payment, status, review) VALUES ($userid, $bookid, '$date', 'Наличными', 'Новый', '')");
        header("Location: requests.php");
        exit();
    }
}
$result=$conn->query("SELECT * FROM books");
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<div class="container">
    <h1>Книжная полка</h1>
    <div class="row">
        <?php foreach($result as $row): ?>
            <div class="col-md-4 mb-3">
                <div class="card text-dark bg-light mb-3" style="max-width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['title']; ?></h5>
                        <p class="card-text"><?php echo $row['author']; ?></p>
                        <p class="card-text"><?php echo $row['genre']; ?></p>
                        <p class="card-text"><?php echo $row['price']; ?>Р</p>
                        <form method="POST">
                            <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn btn-primary">Заказать</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'temp/footer.php'; ?>