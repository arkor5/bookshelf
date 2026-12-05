<?php
session_start();
include 'config.php';
$conn=mysqli_connect($host, $user, $pass, $database);
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit();
}
if (isset($_SESSION['login']) && $_SESSION['login'] !== 'admin') {
    header("location: login.php");
    exit();
}
if (isset($_SESSION['login']) && isset($_POST['bookid']) && isset($_POST['review']) && isset($_POST['status'])) {
    $bookid=$_POST['bookid'];
    $review=$_POST['review'];
    $status=$_POST['status'];
    $sql="UPDATE requests SET status='$status', review='$review' WHERE id=$bookid";
    $result=$conn->query($sql);
    header("Location: admin.php");
    exit();
}
$userid=$_SESSION['userid'];
$sql="SELECT r.id, r.date, r.payment, r.status, r.review, u.name AS username, a.title AS booktitle FROM requests r JOIN users u ON r.userid=u.id JOIN books a ON r.bookid=a.id ORDER BY r.id DESC";
$result=$conn->query($sql);
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<html>
    <head>
        <title>Панель</title>
    </head>
    <body>
        <h1>Все заказы</h1>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Имя</th>
                    <th scope="col">Книга</th>
                    <th scope="col">Дата</th>
                    <th scope="col">Оплата</th>
                    <th scope="col">Отзыв</th>
                    <th scope="col">Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['booktitle']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['payment']; ?></td>
                        <td>
                            <?php if ($row['review']): ?>
                                <?php echo $row['review']; ?>
                            <?php else: ?>
                                <form method="POST">
                                    <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $row['status']; ?>">
                                    <input type="text" id="review" name="review">
                                    <button type="submit">Отправить</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="review" value="<?php echo $row['review']; ?>">
                                <button type="submit" name="status" value="Новая">Новый</button>
                            </form>
                            <p>
                            <form method="POST">
                                <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="review" value="<?php echo $row['review']; ?>">
                                <button type="submit" name="status" value="В занятий">В занятий</button>
                            </form>
                            <p>
                            <form method="POST">
                                <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="review" value="<?php echo $row['review']; ?>">
                                <button type="submit" name="status" value="Выполненный">Выполненный</button>
                            </form>
                            <p>
                            <form method="POST">
                                <input type="hidden" name="bookid" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="review" value="<?php echo $row['review']; ?>">
                                <button type="submit" name="status" value="Отказанный">Отказанный</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </body>
</html>
<?php include 'temp/footer.php'; ?>