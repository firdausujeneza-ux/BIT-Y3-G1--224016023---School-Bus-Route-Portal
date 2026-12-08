<?php use App\Support\View; use App\Support\Csrf; ?>

<div class="grid-admin">
  <!-- Stop Form: Create / Edit -->
  <div>
    <div class="card">
      <div class="card-header">
        <h3><?php echo $editing ? 'Edit Stop #' . (int)$editing['stop_id'] : 'Add Sequential Stop'; ?></h3>
      </div>
      <div class="card-body">
        <form method="POST" action="<?php echo $base; ?>/stops/save" class="needs-validation">
          <?php echo Csrf::field(); ?>
          <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editing['stop_id']; ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="route_id">Target Bus Route</label>
            <select id="route_id" name="route_id" class="form-control" required>
              <option value="">-- Choose Route --</option>
              <?php foreach ($routes as $r): ?>
                <option 
                  value="<?php echo (int)$r['route_id']; ?>"
                  <?php 
                    $currRId = $editing ? $editing['route_id'] : $selectedRouteId;
                    echo (int)$r['route_id'] === (int)$currRId ? 'selected' : ''; 
                  ?>
                >
                  <?php echo View::e($r['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['route_id'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['route_id']); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="stop_name">Stop Location Name</label>
            <input 
              type="text" 
              id="stop_name" 
              name="stop_name" 
              class="form-control" 
              required
              placeholder="e.g. Kimironko Market Terminal"
              value="<?php echo View::e($editing ? $editing['stop_name'] : \App\Support\Flash::old('stop_name', '')); ?>"
            >
            <?php if (!empty($errors['stop_name'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['stop_name']); ?></div>
            <?php endif; ?>
          </div>

          <div class="grid-2">
            <div class="form-group">
              <label for="sequence_no">Sequence Order</label>
              <input 
                type="number" 
                id="sequence_no" 
                name="sequence_no" 
                class="form-control" 
                min="1" 
                required
                placeholder="1, 2, 3..."
                value="<?php echo View::e($editing ? $editing['sequence_no'] : \App\Support\Flash::old('sequence_no', count($stops) + 1)); ?>"
              >
              <?php if (!empty($errors['sequence_no'])): ?>
                <div class="form-text-error"><?php echo View::e($errors['sequence_no']); ?></div>
              <?php endif; ?>
            </div>

            <div class="form-group">
              <label for="arrival_time">Scheduled Arrival</label>
              <input 
                type="text" 
                id="arrival_time" 
                name="arrival_time" 
                class="form-control" 
                required
                placeholder="06:30 or 06:30:00"
                value="<?php echo View::e($editing ? $editing['arrival_time'] : \App\Support\Flash::old('arrival_time', '07:00')); ?>"
              >
              <?php if (!empty($errors['arrival_time'])): ?>
                <div class="form-text-error"><?php echo View::e($errors['arrival_time']); ?></div>
              <?php endif; ?>
            </div>
          </div>

          <div style="display: flex; gap: 8px; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary btn-block">
              <?php echo $editing ? 'Update Stop' : 'Add Stop'; ?>
            </button>
            <?php if ($editing): ?>
              <a href="<?php echo $base; ?>/stops?route_id=<?php echo (int)$selectedRouteId; ?>" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Stops Listing Table -->
  <div>
    <div class="card">
      <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div>
          <h3>Stops Sequence</h3>
          <span class="badge badge-info"><?php echo count($stops); ?> Stops</span>
        </div>

        <form method="GET" action="<?php echo $base; ?>/stops" style="margin: 0; display: flex; align-items: center; gap: 6px;">
          <label for="routeFilter" style="font-size: 0.85rem; color: #64748b; margin: 0;">Route:</label>
          <select id="routeFilter" name="route_id" class="form-control" onchange="this.form.submit()" style="padding: 4px 8px; font-size: 0.85rem; width: auto;">
            <?php foreach ($routes as $r): ?>
              <option value="<?php echo (int)$r['route_id']; ?>" <?php echo (int)$r['route_id'] === (int)$selectedRouteId ? 'selected' : ''; ?>>
                <?php echo View::e($r['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
      <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width: 70px;">Seq</th>
                <th>Stop Name</th>
                <th>Arrival Time</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($stops)): ?>
                <tr><td colspan="4" style="text-align: center; color: #64748b; padding: 2rem;">No stops added for this route yet.</td></tr>
              <?php else: ?>
                <?php foreach ($stops as $s): ?>
                  <tr>
                    <td><span class="badge badge-info">#<?php echo (int)$s['sequence_no']; ?></span></td>
                    <td><strong><?php echo View::e($s['stop_name']); ?></strong></td>
                    <td><?php echo View::e(substr($s['arrival_time'], 0, 5)); ?></td>
                    <td>
                      <div style="display: flex; gap: 6px;">
                        <a href="<?php echo $base; ?>/stops?route_id=<?php echo (int)$selectedRouteId; ?>&edit=<?php echo (int)$s['stop_id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form method="POST" action="<?php echo $base; ?>/stops/delete" data-confirm="Remove stop '<?php echo View::e($s['stop_name']); ?>'?" style="display: inline;">
                          <?php echo Csrf::field(); ?>
                          <input type="hidden" name="id" value="<?php echo (int)$s['stop_id']; ?>">
                          <input type="hidden" name="route_id" value="<?php echo (int)$selectedRouteId; ?>">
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
