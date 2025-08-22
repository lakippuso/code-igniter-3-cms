<div class="login-card">
    <h2>Sign In</h2>
    <?php if(isset($error)) echo '<div class="error">'.$error.'</div>'; ?>
    <form method="post" action="<?php echo site_url('auth/login'); ?>">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="login-btn">Login</button>
    </form>
</div>