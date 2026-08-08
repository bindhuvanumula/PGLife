<?php
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
?>
<div class="header sticky-top">
<nav class="navbar navbar-expand-md navbar-light">
<a class="navbar-brand" href="index.php">
<img src="img/logo.png">
</a>
<div class="collapse navbar-collapse justify-content-end">
<?php if(isset($_SESSION["user_id"])): ?>
<span class="mr-3">Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
<a href="dashboard.php" class="btn btn-secondary mr-2">Dashboard</a>
<a href="logout.php" class="btn btn-secondary">Logout</a>
<?php else: ?>
<button class="btn btn-secondary mr-2" data-toggle="modal" data-target="#signup-modal">Signup</button>
<button class="btn btn-secondary" data-toggle="modal" data-target="#login-modal">Login</button>
<?php endif; ?>
</div>
</nav>
</div>
