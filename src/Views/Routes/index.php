<?php use App\Support\View; use App\Support\Csrf; ?>

<div class="grid-admin">
  <!-- Route Form: Create / Edit -->
  <div>
    <div class="card">
      <div class="card-header">
        <h3><?php echo $editing ? 'Edit Route #' . (int)$editing['route_id'] : 'Create New Route'; ?></h3>
      </div>
      <div class="card-body">
        <form method="POST" action="<?php echo $base; ?>/routes/save" class="needs-validation">
          <?php echo Csrf::field(); ?>
          <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editing['route_id']; ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="name">Route Name / Identifier</label>
            <input 
              type="text" 
              id="name" 
              name="name" 
              class="form-control" 
              required
              placeholder="e.g. Route 3 - Gisozi Express"
              value="<?php echo View::e($editing ? $editing['name'] : \App\Support\Flash::old('name', '')); ?>"
            >
            <?php if (!empty($errors['name'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['name']); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="description">Route Description / Itinerary Notes</label>
            <textarea 
              id="description" 
              name="description" 
              class="form-control" 
              rows="4" 
              placeholder="Key stops, target schools, morning/afternoon schedules..."
            ><?php echo View::e($editing ? $editing['description'] : \App\Support\Flash::old('description', '')); ?></textarea>
            <?php if (!empty($errors['description'])): ?>
              <div class="form-text-error"><?php echo View::e($errors['description']); ?></div>
            <?php endif; ?>
          </div>

          <div style="display: flex; gap: 8px; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary btn-block">
              <?php echo $editing ? 'Update Route' : 'Save Route'; ?>
            </button>
            <?php if ($editing): ?>
              <a href="<?php echo $base; ?>/routes" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Routes Listing Table -->
  <div>
    <div class="card">
      <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Configured Bus Routes</h3>
        <span class="badge badge-info"><?php echo count($routes); ?> Routes</span>
      </div>
      <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Route Name</th>
                <th>Stops</th>
                <th>Buses</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($routes)): ?>
                <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 2rem;">No bus routes configured yet.</td></tr>
              <?php else: ?>
                <?php foreach ($routes as $r): ?>
                  <tr>
                    <td>#<?php echo (int)$r['route_id']; ?></td>
                    <td>
                      <strong><?php echo View::e($r['name']); ?></strong>
                      <div style="font-size: 0.8rem; color: #64748b;"><?php echo View::e($r['description']); ?></div>
                    </td>
                    <td>
                      <a href="<?php echo $base; ?>/stops?route_id=<?php echo (int)$r['route_id']; ?>" class="badge badge-info">
                        <?php echo (int)$r['stop_count']; ?> Stops
                      </a>
                    </td>
                    <td>
                      <span class="badge badge-warning"><?php echo (int)$r['bus_count']; ?> Buses</span>
                    </td>
                    <td>
                      <div style="display: flex; gap: 6px;">
                        <a href="<?php echo $base; ?>/routes?edit=<?php echo (int)$r['route_id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form method="POST" action="<?php echo $base; ?>/routes/delete" data-confirm="Are you sure you want to delete route '<?php echo View::e($r['name']); ?>'? All stops on this route will also be removed." style="display: inline;">
                          <?php echo Csrf::field(); ?>
                          <input type="hidden" name="id" value="<?php echo (int)$r['route_id']; ?>">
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
