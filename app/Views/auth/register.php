<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Register<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 20px;">Create Account</h2>

        <?php if (session()->has('errors')): ?>
            <div style="background: #FFE5E5; color: #D63031; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul>
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="<?= base_url('register') ?>" method="post">
            <?= csrf_field() ?>

            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: 500;">Full Name</label>
                <input type="text" name="name" id="name" value="<?= old('name') ?>" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--radius-sm);">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; margin-bottom: 5px; font-weight: 500;">Email Address</label>
                <input type="email" name="email" id="email" value="<?= old('email') ?>" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--radius-sm);">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="phone" style="display: block; margin-bottom: 5px; font-weight: 500;">Phone Number</label>
                <input type="text" name="phone" id="phone" value="<?= old('phone') ?>" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--radius-sm);">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="role" style="display: block; margin-bottom: 5px; font-weight: 500;">I am a...</label>
                <select name="role" id="role"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--radius-sm);">
                    <option value="patient">Patient (Looking for a doctor)</option>
                    <option value="doctor">Doctor (I want to offer services)</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="password" style="display: block; margin-bottom: 5px; font-weight: 500;">Password</label>
                <input type="password" name="password" id="password" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--radius-sm);">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>

        <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">
            Already have an account? <a href="<?= base_url('login') ?>"
                style="color: var(--primary); font-weight: 600;">Login</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>