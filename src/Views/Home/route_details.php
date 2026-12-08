<?php use App\Support\View; ?>

<div style="margin-bottom: 1.5rem;">
  <a href="<?php echo $base; ?>/#public-routes" class="btn btn-sm btn-secondary">&larr; Back to All Routes</a>
</div>

<div class="card" style="margin-bottom: 2rem;">
  <div class="card-header">
    <span class="badge badge-info" style="margin-bottom: 6px;">Official Route Schedule</span>
    <h2 style="color: #1e3a8a; font-size: 1.6rem;"><?php echo View::e($route['name']); ?></h2>
    <p style="color: #64748b; font-size: 0.95rem; margin-top: 4px;">
      <?php echo View::e($route['description']); ?>
    </p>
  </div>
</div>

<div class="grid-admin">
  <!-- Sequential Stops Table -->
  <div class="card">
    <div class="card-header">
      <h3>Sequential Stop Timeline & Arrival Times</h3>
    </div>
    <div class="card-body" style="padding: 0;">
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th style="width: 70px;">Order</th>
              <th>Checkpoint Stop</th>
              <th>Scheduled Time</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($route['stops'])): ?>
              <tr><td colspan="3" style="text-align: center; color: #64748b; padding: 2rem;">No stops mapped to this route.</td></tr>
            <?php else: ?>
              <?php foreach ($route['stops'] as $stop): ?>
                <tr>
                  <td><span class="badge badge-info">Stop #<?php echo (int)$stop['sequence_no']; ?></span></td>
                  <td><strong><?php echo View::e($stop['stop_name']); ?></strong></td>
                  <td><?php echo View::e(substr($stop['arrival_time'], 0, 5)); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Assigned Vehicles -->
  <div>
    <div class="card" style="margin-bottom: 1.5rem;">
      <div class="card-header">
        <h3>Assigned Vehicles & Drivers</h3>
      </div>
      <div class="card-body">
        <?php if (empty($route['buses'])): ?>
          <p style="color: #64748b; font-size: 0.9rem;">No vehicle assigned to this route currently.</p>
        <?php else: ?>
          <?php foreach ($route['buses'] as $bus): ?>
            <div style="padding: 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 6px; margin-bottom: 10px;">
              <div style="font-weight: 700; color: #1e3a8a; font-size: 1.1rem;"><?php echo View::e($bus['plate_no']); ?></div>
              <div style="font-size: 0.88rem; color: #475569; margin-top: 4px;">
                Driver: <strong><?php echo View::e($bus['driver_name']); ?></strong>
              </div>
              <div style="font-size: 0.82rem; color: #64748b; margin-top: 2px;">
                Vehicle Capacity: <?php echo (int)$bus['capacity']; ?> Student Seats
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="card" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
      <div class="card-body">
        <h4 style="color: #166534; font-size: 0.95rem; margin-bottom: 8px;">Student Pickup Advisory</h4>
        <p style="font-size: 0.85rem; color: #14532d; line-height: 1.5;">
          Students are strongly advised to be present at their assigned stop <strong>5 minutes prior</strong> to the scheduled arrival time.
        </p>
      </div>
    </div>
  </div>
</div>
