<div class="card" style="max-width:460px;margin:60px auto;">
    <h2 style="margin-bottom:20px;">Create Account</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="/register">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required autocomplete="name">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="password">Password <small style="font-weight:400;">(min 8 chars)</small></label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <div class="form-group">
            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
    </form>

    <p style="margin-top:16px;font-size:14px;">
        Already have an account? <a href="/login">Login</a>
    </p>
</div>
