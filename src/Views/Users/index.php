<?php use App\Support\View; use App\Support\Csrf; ?>

<div class="grid-admin">
  <!-- User Form: Create / Edit -->
  <div>
    <div class="card">
      <div class="card-header">
        <h3><?php echo $editing ? 'Edit User #' . (int)$editing['user_id'] : 'Create New User'; ?></h3>
      </div>
      <div class="card-body">
        <form method="POST" action="<?php echo $base; ?>/users/save" class="needs-validation">
          <?php echo Csrf::field(); ?>
          <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editing['user_id']; ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="username">Username</label>
            <input 
              type="text" 
              id="username" 
              name="username" 
              class="form-control" 
              required
              placeholder="e.g. driver_samuel"
              value="<?php echo View::e($editing ? $editing['username'] : \App\Support\Flash::old('username', '')); ?>"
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
              placeholder="e.g. driver@school.ac.rw"
              value="<?php echo View::e($editing ? $editing['email'] : \App\Support\Flash::old('email', '')); ?>"
            >
            <?php if (!empty($errors['email'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['email']); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="role">Role Permission</label>
            <select id="role" name="role" class="form-control" required>
              <option value="driver" <?php echo ($editing && $editing['role'] === 'driver') || \App\Support\Flash::old('role') === 'driver' ? 'selected' : ''; ?>>Driver / Bus Operator</option>
              <option value="admin" <?php echo ($editing && $editing['role'] === 'admin') || \App\Support\Flash::old('role') === 'admin' ? 'selected' : ''; ?>>Transport Administrator</option>
            </select>
          </div>

          <div class="form-group">
            <label for="password"><?php echo $editing ? 'Change Password (leave blank to keep current)' : 'Password'; ?></label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              class="form-control" 
              <?php echo $editing ? '' : 'required minlength="6"'; ?>
              placeholder="<?php echo $editing ? 'Enter new password if changing' : 'At least 6 characters'; ?>"
            >
            <?php if (!empty($errors['password'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['password']); ?></div>
            <?php endif; ?>
          </div>

          <?php if (!$editing): ?>
            <div class="form-group">
              <label for="confirm_password">Confirm Password</label>
              <input 
                type="password" 
                id="confirm_password" 
                name="confirm_password" 
                class="form-control" 
                required 
                minlength="6"
                placeholder="Re-type password"
              >
              <?php if (!empty($errors['confirm_password'])): ?>
                <div class="form-text-error"><?php echo View::e($errors['confirm_password']); ?></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <div style="display: flex; gap: 8px; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary btn-block">
              <?php echo $editing ? 'Update User' : 'Save User'; ?>
            </button>
            <?php if ($editing): ?>
              <a href="<?php echo $base; ?>/users" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Users Listing Table -->
  <div>
    <div class="card">
      <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Registered System Users</h3>
        <span class="badge badge-info"><?php echo count($users); ?> Users</span>
      </div>
      <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td>#<?php echo (int)$u['user_id']; ?></td>
                  <td><strong><?php echo View::e($u['username']); ?></strong></td>
                  <td><?php echo View::e($u['email']); ?></td>
                  <td>
                    <span class="role-pill role-<?php echo View::e($u['role']); ?>">
                      <?php echo ucfirst(View::e($u['role'])); ?>
                    </span>
                  </td>
                  <td><small style="color: #64748b;"><?php echo View::e(substr($u['created_at'], 0, 10)); ?></small></td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <a href="<?php echo $base; ?>/users?edit=<?php echo (int)$u['user_id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                      <form method="POST" action="<?php echo $base; ?>/users/delete" data-confirm="Are you sure you want to delete user '<?php echo View::e($u['username']); ?>'?" style="display: inline;">
                        <?php echo Csrf::field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$u['user_id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
