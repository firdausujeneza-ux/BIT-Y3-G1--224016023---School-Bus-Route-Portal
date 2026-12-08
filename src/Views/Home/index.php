<?php use App\Support\View; ?>

<section class="hero-banner">
  <div class="hero-content">
    <h2>Safe, Punctual & Predictable Student Transportation</h2>
    <p>
      Discover sequential stops, pickup arrival times, and assigned school buses with plate numbers and driver contacts. Search by stop, neighborhood, or route name below.
    </p>

    <form method="GET" action="<?php echo $base; ?>/" class="search-box-wrap" id="heroSearchForm">
      <input 
        type="text" 
        id="routeLiveSearch"
        name="q" 
        value="<?php echo View::e($searchQuery); ?>" 
        placeholder="Search by neighborhood, stop name, or route..." 
        aria-label="Search routes"
        autocomplete="off"
      >
      <button type="submit" class="btn btn-accent">Search Routes</button>
      <?php if ($searchQuery !== ''): ?>
        <a href="<?php echo $base; ?>/" class="btn btn-secondary" style="padding: 10px 14px;">Clear</a>
      <?php endif; ?>
    </form>
    <div id="searchStatusText" style="margin-top: 8px; font-size: 0.82rem; color: #bfdbfe;">
      Live Fetch search active — type to filter routes instantly.
    </div>
  </div>

  <div id="fleetHeroCarousel" class="hero-carousel" aria-label="Featured buses">
    <div class="carousel-indicators">
      <button type="button" data-slide-to="0" class="active" aria-label="Show school bus"></button>
      <button type="button" data-slide-to="1" aria-label="Show red transit bus"></button>
      <button type="button" data-slide-to="2" aria-label="Show electric transit bus"></button>
      <button type="button" data-slide-to="3" aria-label="Show coach bus"></button>
      <button type="button" data-slide-to="4" aria-label="Show modern city bus"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="<?php echo $base; ?>/assets/images/download%20(3).jpg" alt="Yellow school bus parked on a tree-lined street">
      </div>
      <div class="carousel-item">
        <img src="<?php echo $base; ?>/assets/images/Affordable%20Private%20Charters%20for%20Officer%20Groups.jpg" alt="Red transit bus on a city street">
      </div>
      <div class="carousel-item">
        <img src="<?php echo $base; ?>/assets/images/download%20(4).jpg" alt="Blue and white electric transit bus">
      </div>
      <div class="carousel-item">
        <img src="<?php echo $base; ?>/assets/images/download%20(5).jpg" alt="Modern coach bus">
      </div>
      <div class="carousel-item">
        <img src="<?php echo $base; ?>/assets/images/download%20(6).jpg" alt="Modern electric city bus">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" aria-label="Previous slide">
      <span class="carousel-arrow-icon" aria-hidden="true">&lsaquo;</span>
      <span class="visually-hidden">Previous image</span>
    </button>
    <button class="carousel-control-next" type="button" aria-label="Next slide">
      <span class="carousel-arrow-icon" aria-hidden="true">&rsaquo;</span>
      <span class="visually-hidden">Next image</span>
    </button>
  </div>
</section>

<!-- Visual Quick Stats Bar -->
<div class="grid-3" style="margin-bottom: 2rem;">
  <div class="stat-box">
    <div class="stat-icon route">ROUTES</div>
    <div class="stat-info">
      <h4>Active Routes</h4>
      <div class="num"><?php echo View::e($stats['routes']); ?></div>
      <small style="color: #64748b;">Coordinated itineraries across town</small>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-icon stop">STOPS</div>
    <div class="stat-info">
      <h4>Scheduled Stops</h4>
      <div class="num"><?php echo View::e($stats['stops']); ?></div>
      <small style="color: #64748b;">Timed morning pickup & drop-offs</small>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-icon bus">FLEET</div>
    <div class="stat-info">
      <h4>Fleet Vehicles</h4>
      <div class="num"><?php echo View::e($stats['buses']); ?></div>
      <small style="color: #64748b;">Inspected buses with seat limits</small>
    </div>
  </div>
</div>

<div class="card" id="public-routes">
  <div class="card-header">
    <h3 id="publicRoutesHeading">
      <?php if ($searchQuery !== ''): ?>
        Search Results for "<?php echo View::e($searchQuery); ?>" (<?php echo count($routes); ?> found)
      <?php else: ?>
        Available School Bus Routes
      <?php endif; ?>
    </h3>
    <span class="badge badge-info">Public Directory</span>
  </div>
  <div class="card-body">
    <div id="routesListContainer" class="grid-2">
      <?php if (empty($routes)): ?>
        <p style="text-align: center; color: #64748b; padding: 2rem; grid-column: 1 / -1;">
          No bus routes found matching your criteria. Try searching for a different neighborhood or stop name.
        </p>
      <?php else: ?>
        <?php foreach ($routes as $route): ?>
          <div class="card route-card" style="margin-bottom: 0; border: 1px solid #e2e8f0; display: flex; flex-direction: column;">
            <div class="route-banner-header" style="background: var(--primary); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
              <div>
                <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #93c5fd; font-weight: bold;">School Transit Route</span>
                <h4 style="font-size: 1.2rem; color: #ffffff; margin-top: 2px;">
                  <a href="<?php echo $base; ?>/route?id=<?php echo (int)$route['route_id']; ?>" style="color: #ffffff;">
                    <?php echo View::e($route['name']); ?>
                  </a>
                </h4>
              </div>
              <div style="background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: var(--radius-md); font-weight: bold; font-size: 0.9rem;">
                #<?php echo (int)$route['route_id']; ?>
              </div>
            </div>

            <div class="card-body" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
              <p style="color: #475569; font-size: 0.92rem; margin-bottom: 1.25rem; min-height: 48px; line-height: 1.5;">
                <?php echo View::e($route['description'] ? $route['description'] : 'Direct school transport itinerary with coordinated stops.'); ?>
              </p>

              <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: var(--radius-md); padding: 12px; margin-bottom: 1.25rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.88rem; color: #334155; margin-bottom: 6px;">
                  <span><strong><?php echo (int)$route['stop_count']; ?></strong> Sequence Stops</span>
                  <span><strong><?php echo (int)$route['bus_count']; ?></strong> Assigned Vehicle(s)</span>
                </div>
                <div style="font-size: 0.82rem; color: #64748b;">
                  Reliable morning boarding and return schedules.
                </div>
              </div>

              <a href="<?php echo $base; ?>/route?id=<?php echo (int)$route['route_id']; ?>" class="btn btn-primary btn-block">
                View Ordered Stops & Timetable &rarr;
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
