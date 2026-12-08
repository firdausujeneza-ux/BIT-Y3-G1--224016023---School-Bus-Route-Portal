<?php use App\Support\View; use App\Support\Csrf; ?>

<div style="max-width: 480px; margin: 2rem auto;">
  <div class="card">
    <div class="card-header" style="text-align: center; display: block;">
      <h2>Portal Login</h2>
      <p style="color: #64748b; font-size: 0.88rem; margin-top: 4px;">
        Administrator and driver access. Public routes and schedules do not require an account.
      </p>
    </div>
    <div class="card-body">
      <form method="POST" action="<?php echo $base; ?>/login/post" class="needs-validation">
        <?php echo Csrf::field(); ?>

        <div class="form-group">
          <label for="login">Username or Email</label>
          <input 
            type="text" 
            id="login" 
            name="login" 
            class="form-control" 
            required 
            placeholder="Enter your username or email"
            value="<?php echo View::e(\App\Support\Flash::old('login', '')); ?>"
          >
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="form-control" 
            required 
            placeholder="Enter your account password"
          >
        </div>

        <div style="margin-top: 1.5rem;">
          <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </div>
      </form>

      <div style="margin-top: 1.25rem; text-align: center; font-size: 0.9rem;">
        Need an account? <a href="<?php echo $base; ?>/register"><strong>Register here</strong></a>
      </div>
    </div>
  </div>
</div>
