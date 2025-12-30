<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <h2 class="auth-title">Welcome Back</h2>
            <p class="auth-subtitle">Login to your account to continue</p>
        </div>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div style="margin-bottom: 1.5rem;">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" required placeholder="user@example.com">
            </div>

            <div style="margin-bottom: 2rem;">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Don't have an account? <a href="<?= base_url('register') ?>" style="color: var(--primary); font-weight: 600;">Register</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>