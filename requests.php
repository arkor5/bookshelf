<?php
session_start();
include 'config.php';
$conn=mysqli_connect($host, $user, $pass, $database);
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
$userid=$_SESSION['userid'];
$sql="SELECT r.id, r.date, r.payment, r.status, r.review, b.title, b.author FROM requests r JOIN books b ON r.bookid=b.id WHERE r.userid='$userid' ORDER BY r.id DESC";
$result=$conn->query($sql);
?>
<?php include 'temp/head.php'; ?>
<?php include 'temp/nav.php'; ?>
<div class="container mt-4">
    <h1>Мои заказы</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Книга</th>
                <th>Автор</th>
                <th>Дата</th>
                <th>Оплата</th>
                <th>Отзыв</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row): ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['author']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['payment']; ?></td>
                    <td><?php echo $row['review']; ?></td>
                    <td>
                        <?php if ($row['status']=='Выполненный'): ?>
                            <form method="POST">
                                <input type="hidden" name="orderid" value="<?php echo $row['id']; ?>">
                                <input type="text" name="review">
                                <button type="submit" name="review">Отправить</button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'temp/footer.php'; ?>