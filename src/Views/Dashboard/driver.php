<?php use App\Support\View; ?>

<div style="margin-bottom: 1.5rem;">
  <h2>Driver Dashboard: <?php echo View::e($user['username']); ?></h2>
  <p style="color: #64748b; font-size: 0.95rem;">
    Personalized itinerary schedule and assigned school bus operational duties.
  </p>
</div>

<?php if (empty($bus)): ?>
  <div class="alert alert-warning">
    <strong>No Bus Assigned:</strong> There is currently no active vehicle linked to your driver profile (<code><?php echo View::e($user['username']); ?></code>). Please reach out to the transport administrator to assign your vehicle.
  </div>
<?php else: ?>
  <div class="grid-2" style="margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #1e3a8a, #1e293b); color: #fff;">
      <div class="card-body">
        <span class="badge badge-warning" style="margin-bottom: 8px;">Active Vehicle</span>
        <h3 style="color: #fff; font-size: 1.5rem; margin-bottom: 8px;"><?php echo View::e($bus['plate_no']); ?></h3>
        <p style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 12px;">
          Registered Operator: <strong><?php echo View::e($bus['driver_name']); ?></strong><br>
          Student Seating Capacity: <strong><?php echo (int)$bus['capacity']; ?> Students</strong>
        </p>
        <?php if (!empty($bus['route_id'])): ?>
          <a href="<?php echo $base; ?>/route?id=<?php echo (int)$bus['route_id']; ?>" class="btn btn-sm btn-secondary">
            View Public Route Details &rarr;
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>Assigned Route Itinerary</h3>
      </div>
      <div class="card-body">
        <?php if (!empty($route)): ?>
          <h4 style="color: #1e3a8a; font-size: 1.1rem; margin-bottom: 6px;"><?php echo View::e($route['name']); ?></h4>
          <p style="color: #475569; font-size: 0.88rem; margin-bottom: 12px;">
            <?php echo View::e($route['description']); ?>
          </p>
          <span class="badge badge-info"><?php echo count($stops); ?> Pickups / Scheduled Stops</span>
        <?php else: ?>
          <p style="color: #64748b;">Vehicle is on standby with no active route assigned.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if (!empty($stops)): ?>
    <div class="card">
      <div class="card-header">
        <h3>Sequential Checkpoint Stops & Timings</h3>
      </div>
      <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width: 70px;">Sequence</th>
                <th>Stop Name</th>
                <th>Scheduled Arrival</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($stops as $s): ?>
                <tr>
                  <td><span class="badge badge-info">Stop #<?php echo (int)$s['sequence_no']; ?></span></td>
                  <td><strong><?php echo View::e($s['stop_name']); ?></strong></td>
                  <td><?php echo View::e(substr($s['arrival_time'], 0, 5)); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>
