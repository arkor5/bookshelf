<nav class="navbar navbar-expand-lg navbar-light bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Книжняя полка</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Главная</a>
        </li>
        <?php if(isset($_SESSION['login'])): ?>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="requests.php">Заказы</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="create.php">Офромить заказ</a>
          </li>
          <?php if($_SESSION['login']=='admin'): ?>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="admin.php">Панель</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="report.php">Отчет</a>
            </li>
          <?php endif; ?>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="logout.php">Выход</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="login.php">Вход</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="register.php">Регистрация</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>