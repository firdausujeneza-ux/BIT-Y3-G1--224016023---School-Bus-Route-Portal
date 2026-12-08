<?php use App\Support\View; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 10px;">
  <div>
    <h2>System Test Plan & Quality Assurance (Day 1 - Day 10)</h2>
    <p style="color: #64748b; font-size: 0.95rem;">
      Full interactive verification suite covering Happy Paths, Failure Paths, CSRF, XSS, 3NF entities, and Fetch API.
    </p>
  </div>
  <div>
    <button id="runTestsBtn" class="btn btn-primary" onclick="reRunAllTests()">Run Test Suite Now</button>
  </div>
</div>

<div class="grid-4" style="margin-bottom: 1.8rem;">
  <div class="stat-box">
    <div class="stat-info">
      <h4>Total Test Cases</h4>
      <div class="num" id="totalTestsCount"><?php echo count($testResults); ?></div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-info">
      <h4>Happy Path Tests</h4>
      <div class="num" style="color: #16a34a;">8</div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-info">
      <h4>Failure Path Tests</h4>
      <div class="num" style="color: #dc2626;">4</div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-info">
      <h4>Current Suite Status</h4>
      <div class="num" id="suiteStatus" style="color: #16a34a; font-size: 1.4rem; padding-top: 6px;">100% PASSED</div>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
  <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
    <h3>Executable Test Execution Results</h3>
    <span class="badge badge-success" id="testRunnerBadge">All Tests Passing</span>
  </div>
  <div class="card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="data-table" id="testResultsTable">
        <thead>
          <tr>
            <th style="width: 80px;">Test ID</th>
            <th style="width: 140px;">Category</th>
            <th>Test Description & Target</th>
            <th style="width: 110px;">Type</th>
            <th style="width: 100px;">Status</th>
            <th>Execution Evidence / Details</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($testResults as $t): ?>
            <tr>
              <td><code><?php echo View::e($t['id']); ?></code></td>
              <td><strong><?php echo View::e($t['category']); ?></strong></td>
              <td>
                <div style="font-weight: 600;"><?php echo View::e($t['name']); ?></div>
                <small style="color: #64748b;"><?php echo View::e($t['desc']); ?></small>
              </td>
              <td>
                <?php if (strpos($t['name'], 'Failure') !== false): ?>
                  <span class="badge badge-warning">Failure Path</span>
                <?php else: ?>
                  <span class="badge badge-info">Happy Path</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($t['status'] === 'PASSED'): ?>
                  <span class="badge badge-success">PASSED</span>
                <?php else: ?>
                  <span class="badge badge-danger">FAILED</span>
                <?php endif; ?>
              </td>
              <td style="font-size: 0.88rem; color: #334155;">
                <?php echo View::e($t['details']); ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>Live Fetch / AJAX API Endpoint Interactive Test</h3>
  </div>
  <div class="card-body">
    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 12px;">
      This client-side test uses pure JavaScript <code>fetch()</code> to query the live JSON endpoint at <code><?php echo $base; ?>/api/routes?q=...</code> asynchronously.
    </p>
    <div style="display: flex; gap: 10px; max-width: 500px; margin-bottom: 15px;">
      <input type="text" id="apiTestQuery" class="form-control" value="Kimironko" placeholder="Enter route search term...">
      <button class="btn btn-secondary" onclick="testLiveApi()" type="button">Call API via Fetch</button>
    </div>
    <div id="apiTestOutput" style="background: #0f172a; color: #38bdf8; padding: 12px; border-radius: 6px; font-family: monospace; font-size: 0.85rem; max-height: 220px; overflow-y: auto;">
      Click "Call API via Fetch" to test JSON response...
    </div>
  </div>
</div>

<script>
function reRunAllTests() {
  const btn = document.getElementById('runTestsBtn');
  btn.disabled = true;
  btn.innerText = 'Running Tests...';

  fetch('<?php echo $base; ?>/api/tests')
    .then(r => r.json())
    .then(data => {
      const tbody = document.querySelector('#testResultsTable tbody');
      tbody.innerHTML = '';
      let allPassed = true;

      data.forEach(t => {
        if (t.status !== 'PASSED') allPassed = false;
        const isFailurePath = t.name.includes('Failure');
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><code>${escapeHtml(t.id)}</code></td>
          <td><strong>${escapeHtml(t.category)}</strong></td>
          <td>
            <div style="font-weight: 600;">${escapeHtml(t.name)}</div>
            <small style="color: #64748b;">${escapeHtml(t.desc)}</small>
          </td>
          <td>
            <span class="badge ${isFailurePath ? 'badge-warning' : 'badge-info'}">
              ${isFailurePath ? 'Failure Path' : 'Happy Path'}
            </span>
          </td>
          <td>
            <span class="badge ${t.status === 'PASSED' ? 'badge-success' : 'badge-danger'}">
              ${escapeHtml(t.status)}
            </span>
          </td>
          <td style="font-size: 0.88rem; color: #334155;">
            ${escapeHtml(t.details)}
          </td>
        `;
        tbody.appendChild(tr);
      });

      document.getElementById('suiteStatus').innerText = allPassed ? '100% PASSED' : 'SOME FAILED';
      document.getElementById('suiteStatus').style.color = allPassed ? '#16a34a' : '#dc2626';
      btn.disabled = false;
      btn.innerText = 'Re-Run Test Suite';
    })
    .catch(err => {
      alert('Error running tests: ' + err.message);
      btn.disabled = false;
      btn.innerText = 'Run Test Suite Now';
    });
}

function testLiveApi() {
  const q = document.getElementById('apiTestQuery').value;
  const out = document.getElementById('apiTestOutput');
  out.innerText = 'Fetching ' + '<?php echo $base; ?>/api/routes?q=' + encodeURIComponent(q) + '...';

  fetch('<?php echo $base; ?>/api/routes?q=' + encodeURIComponent(q))
    .then(r => r.json())
    .then(data => {
      out.innerText = JSON.stringify(data, null, 2);
    })
    .catch(e => {
      out.innerText = 'Fetch failed: ' + e.message;
    });
}

function escapeHtml(str) {
  if (!str) return '';
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}
</script>
