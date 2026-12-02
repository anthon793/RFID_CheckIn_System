<?php
$current_page = basename($_SERVER['PHP_SELF']);
$navigation = [
    'index.php' => ['Overview', 'fa-th-large'],
    'records.php' => ['Check-in records', 'fa-clipboard-list'],
    'users.php' => ['Users', 'fa-users'],
    'adduser.php' => ['Add user', 'fa-user-plus'],
    'profile.php' => ['Profile', 'fa-user-circle'],
];
?>
<aside class="main-sidebar sidebar-dark-primary" id="app-sidebar">
  <a href="index.php" class="brand-link" aria-label="RFID Check-In home">
    <span class="brand-mark"><i class="fas fa-fingerprint" aria-hidden="true"></i></span>
    <span class="brand-title">RFID Check-In</span>
  </a>

  <div class="sidebar">
    <nav aria-label="Main navigation">
      <ul class="nav nav-pills nav-sidebar flex-column">
        <?php foreach ($navigation as $path => [$label, $icon]): ?>
          <li class="nav-item">
            <a href="<?php echo e($path); ?>" class="nav-link<?php echo $current_page === $path ? ' active' : ''; ?>"
              aria-label="<?php echo e($label); ?>" title="<?php echo e($label); ?>"<?php if ($current_page === $path): ?> aria-current="page"<?php endif; ?>>
              <i class="nav-icon fas <?php echo e($icon); ?>" aria-hidden="true"></i>
              <p><?php echo e($label); ?></p>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</aside>
