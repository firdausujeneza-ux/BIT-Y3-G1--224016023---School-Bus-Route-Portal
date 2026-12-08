<?php use App\Support\View; use App\Support\Csrf; ?>

<div style="max-width: 500px; margin: 2rem auto;">
  <div class="card">
    <div class="card-header" style="text-align: center; display: block;">
      <h2>Create an Account</h2>
      <p style="color: #64748b; font-size: 0.88rem; margin-top: 4px;">
        Register as a Driver or Transport Administrator.
      </p>
    </div>
    <div class="card-body">
      <form method="POST" action="<?php echo $base; ?>/register/post" class="needs-validation">
        <?php echo Csrf::field(); ?>

        <div class="form-group">
          <label for="username">Username</label>
          <input 
            type="text" 
            id="username" 
            name="username" 
            class="form-control" 
            required 
            placeholder="e.g. driver_samuel"
            value="<?php echo View::e(\App\Support\Flash::old('username', '')); ?>"
          >
          <?php if (!empty($errors['username'])): ?>
            <div class="form-text-error"><?php echo View::e($errors['username']); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            class="form-control" 
            required 
            placeholder="e.g. samuel@school.ac.rw"
            value="<?php echo View::e(\App\Support\Flash::old('email', '')); ?>"
          >
          <?php if (!empty($errors['email'])): ?>
            <div class="form-text-error"><?php echo View::e($errors['email']); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="role">Account Role</label>
          <select id="role" name="role" class="form-control" required>
            <option value="driver" <?php echo \App\Support\Flash::old('role') === 'driver' ? 'selected' : ''; ?>>Driver / Bus Operator</option>
            <option value="admin" <?php echo \App\Support\Flash::old('role') === 'admin' ? 'selected' : ''; ?>>Transport Administrator</option>
          </select>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="form-control" 
            required 
            minlength="6"
            placeholder="At least 6 characters"
          >
          <?php if (!empty($errors['password'])): ?>
            <div class="form-text-error"><?php echo View::e($errors['password']); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input 
            type="password" 
            id="confirm_password" 
            name="confirm_password" 
            class="form-control" 
            required 
            minlength="6"
            placeholder="Re-type your password"
          >
          <?php if (!empty($errors['confirm_password'])): ?>
            <div class="form-text-error"><?php echo View::e($errors['confirm_password']); ?></div>
          <?php endif; ?>
        </div>

        <div style="margin-top: 1.5rem;">
          <button type="submit" class="btn btn-primary btn-block">Complete Registration</button>
        </div>
      </form>

      <div style="margin-top: 1.25rem; text-align: center; font-size: 0.9rem;">
        Already have an account? <a href="<?php echo $base; ?>/login"><strong>Sign in here</strong></a>
      </div>
    </div>
  </div>
</div>
