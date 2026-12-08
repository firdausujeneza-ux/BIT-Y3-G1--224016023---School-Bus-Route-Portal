<?php use App\Support\View; use App\Support\Csrf; ?>

<div class="grid-admin">
  <!-- Bus Form: Create / Edit -->
  <div>
    <div class="card">
      <div class="card-header">
        <h3><?php echo $editing ? 'Edit Bus #' . (int)$editing['bus_id'] : 'Register Fleet Vehicle'; ?></h3>
      </div>
      <div class="card-body">
        <form method="POST" action="<?php echo $base; ?>/buses/save" class="needs-validation">
          <?php echo Csrf::field(); ?>
          <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editing['bus_id']; ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="plate_no">Plate Number / Registration</label>
            <input 
              type="text" 
              id="plate_no" 
              name="plate_no" 
              class="form-control" 
              required
              placeholder="e.g. RAE 452 A"
              value="<?php echo View::e($editing ? $editing['plate_no'] : \App\Support\Flash::old('plate_no', '')); ?>"
            >
            <?php if (!empty($errors['plate_no'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['plate_no']); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="driver_name">Assigned Driver</label>
            <input 
              type="text" 
              id="driver_name" 
              name="driver_name" 
              class="form-control" 
              required
              placeholder="e.g. John Mugisha (driver_john)"
              value="<?php echo View::e($editing ? $editing['driver_name'] : \App\Support\Flash::old('driver_name', '')); ?>"
            >
            <?php if (!empty($errors['driver_name'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['driver_name']); ?></div>
            <?php endif; ?>
          </div>

          <div class="grid-2">
            <div class="form-group">
              <label for="capacity">Student Capacity</label>
              <input 
                type="number" 
                id="capacity" 
                name="capacity" 
                class="form-control" 
                min="1" 
                max="120"
                required
                placeholder="Seats (e.g. 35)"
                value="<?php echo View::e($editing ? $editing['capacity'] : \App\Support\Flash::old('capacity', '30')); ?>"
              >
              <?php if (!empty($errors['capacity'])): ?>
                <div class="form-text-error"><?php echo View::e($errors['capacity']); ?></div>
              <?php endif; ?>
            </div>

            <div class="form-group">
              <label for="route_id">Assigned Route</label>
              <select id="route_id" name="route_id" class="form-control">
                <option value="">-- No Route (Standby) --</option>
                <?php foreach ($routes as $r): ?>
                  <option 
                    value="<?php echo (int)$r['route_id']; ?>"
                    <?php 
                      $currRId = $editing ? $editing['route_id'] : \App\Support\Flash::old('route_id');
                      echo (int)$r['route_id'] === (int)$currRId ? 'selected' : ''; 
                    ?>
                  >
                    <?php echo View::e($r['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div style="display: flex; gap: 8px; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary btn-block">
              <?php echo $editing ? 'Update Vehicle' : 'Register Vehicle'; ?>
            </button>
            <?php if ($editing): ?>
              <a href="<?php echo $base; ?>/buses" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bus Listing Table -->
  <div>
    <div class="card">
      <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Registered Fleet Buses</h3>
        <span class="badge badge-warning"><?php echo count($buses); ?> Buses</span>
      </div>
      <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Plate No</th>
                <th>Assigned Driver</th>
                <th>Assigned Route</th>
                <th>Capacity</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($buses)): ?>
                <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 2rem;">No buses registered in the fleet yet.</td></tr>
              <?php else: ?>
                <?php foreach ($buses as $b): ?>
                  <tr>
                    <td><strong><?php echo View::e($b['plate_no']); ?></strong></td>
                    <td><?php echo View::e($b['driver_name']); ?></td>
                    <td>
                      <?php if (!empty($b['route_name'])): ?>
                        <span class="badge badge-info"><?php echo View::e($b['route_name']); ?></span>
                      <?php else: ?>
                        <span class="badge badge-warning">Standby Fleet</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo (int)$b['capacity']; ?> seats</td>
                    <td>
                      <div style="display: flex; gap: 6px;">
                        <a href="<?php echo $base; ?>/buses?edit=<?php echo (int)$b['bus_id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form method="POST" action="<?php echo $base; ?>/buses/delete" data-confirm="Remove bus vehicle '<?php echo View::e($b['plate_no']); ?>' from fleet?" style="display: inline;">
                          <?php echo Csrf::field(); ?>
                          <input type="hidden" name="id" value="<?php echo (int)$b['bus_id']; ?>">
                          <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
