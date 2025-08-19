<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <?php if(!isset($_GET['page'])){?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link" id="status" style="color: red">Terputus</a>
      </li>
      <?php } ?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="https://wa.me/6285174352325" class="nav-link">Contact</a>
      </li>
    </ul>

   <ul class= "navbar-nas ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>