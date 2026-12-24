<!doctype html><html><head><meta charset="utf-8"><title>Campus Flow Login</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="login">
<form method="post" class="card login-card"><h1>Maintenance Staff Login</h1>
<?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<input type="hidden" name="csrf" value="<?=e(csrf())?>">
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<button>Log in</button><p class="hint">Demo: maintenance@campusflow.test / password</p></form></body></html>
