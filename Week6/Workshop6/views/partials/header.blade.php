<header class="site-header">
  <nav>
    <a href="index.php" class="logo">Otter <span>Studies</span></a>
    <ul class="nav-links">
      <li><a href="index.php">Topics</a></li>
      <li><a href="add.php">Add Topic</a></li>
      <li><a href="index.php#about">About</a></li>
      <li><a href="index.php#contact">Contact</a></li>
      @if ($username !== null)
        <li><a href="logout.php">Logout</a></li>
        <li><span>{{ $username }}</span></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
</header>
