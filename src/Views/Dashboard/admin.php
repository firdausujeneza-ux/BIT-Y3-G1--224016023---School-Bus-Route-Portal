<?php use App\Support\View; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 10px;">
  <div>
    <h2>Transport Administrator Dashboard</h2>
    <p style="color: #64748b; font-size: 0.95rem;">
      Full CRUD authority over bus routes, sequential stops, bus allocations, and system capacity.
    </p>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="<?php echo $base; ?>/routes" class="btn btn-primary">+ Manage Routes</a>
    <a href="<?php echo $base; ?>/stops" class="btn btn-secondary">+ Manage Stops</a>
    <a href="<?php echo $base; ?>/buses" class="btn btn-accent">+ Manage Fleet</a>
    <a href="<?php echo $base; ?>/users" class="btn btn-secondary">+ Manage Users</a>
    <a href="<?php echo $base; ?>/tests" class="btn btn-primary">Test Plan & QA</a>
  </div>
</div>

<div class="grid-4" style="margin-bottom: 1.8rem;">
  <div class="stat-box">
    <div class="stat-icon route">ROUTES</div>
    <div class="stat-info">
      <h4>Total Routes</h4>
      <div class="num"><?php echo (int)$stats['routes_count']; ?></div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-icon stop">STOPS</div>
    <div class="stat-info">
      <h4>Total Stops</h4>
      <div class="num"><?php echo (int)$stats['stops_count']; ?></div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-icon bus">BUSES</div>
    <div class="stat-info">
      <h4>Fleet Vehicles</h4>
      <div class="num"><?php echo (int)$stats['buses_count']; ?></div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-icon user">USERS</div>
    <div class="stat-info">
      <h4>System Users</h4>
      <div class="num"><?php echo (int)$userCounts['total_users']; ?></div>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
      <h3>Active Routes Overview</h3>
      <a href="<?php echo $base; ?>/routes" class="btn btn-sm btn-secondary">Configure All</a>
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
              <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 2rem;">No routes configured yet.</td></tr>
            <?php else: ?>
              <?php foreach ($routes as $r): ?>
                <tr>
                  <td>#<?php echo (int)$r['route_id']; ?></td>
                  <td><strong><?php echo View::e($r['name']); ?></strong></td>
                  <td><span class="badge badge-info"><?php echo (int)$r['stop_count']; ?> stops</span></td>
                  <td><span class="badge badge-warning"><?php echo (int)$r['bus_count']; ?> buses</span></td>
                  <td>
                    <div style="display: flex; gap: 4px;">
                      <a href="<?php echo $base; ?>/stops?route_id=<?php echo (int)$r['route_id']; ?>" class="btn btn-sm btn-secondary">Stops</a>
                      <a href="<?php echo $base; ?>/routes?edit=<?php echo (int)$r['route_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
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

  <div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
      <h3>Fleet Vehicles & Operators</h3>
      <a href="<?php echo $base; ?>/buses" class="btn btn-sm btn-accent">Manage Fleet</a>
    </div>
    <div class="card-body" style="padding: 0;">
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Plate No</th>
              <th>Driver</th>
              <th>Route</th>
              <th>Cap</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($buses)): ?>
              <tr><td colspan="4" style="text-align: center; color: #64748b; padding: 2rem;">No buses registered yet.</td></tr>
            <?php else: ?>
              <?php foreach ($buses as $b): ?>
                <tr>
                  <td><strong><?php echo View::e($b['plate_no']); ?></strong></td>
                  <td><?php echo View::e($b['driver_name']); ?></td>
                  <td>
                    <?php if (!empty($b['route_name'])): ?>
                      <span class="badge badge-info"><?php echo View::e($b['route_name']); ?></span>
                    <?php else: ?>
                      <span class="badge badge-warning">Standby</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo (int)$b['capacity']; ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
