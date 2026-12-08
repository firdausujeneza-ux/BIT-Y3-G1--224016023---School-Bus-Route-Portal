// Vanilla JavaScript (Day 1 - Day 10 skills: DOM, Events, Validation, Fetch/AJAX, Vanilla Carousel)

document.addEventListener('DOMContentLoaded', function () {
  // 1. Confirm deletion prompts on forms
  const deleteForms = document.querySelectorAll('form[data-confirm]');
  deleteForms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // 2. Auto-dismiss flash alerts after 5 seconds
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(function () {
        alert.remove();
      }, 500);
    }, 5000);
  });

  // 3. Client-Side Form Validation (Bootstrap-free)
  const forms = document.querySelectorAll('form.needs-validation');
  forms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      let isValid = true;
      const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

      inputs.forEach(function (input) {
        if (!input.value.trim()) {
          input.classList.add('is-invalid');
          isValid = false;
        } else {
          input.classList.remove('is-invalid');
        }
      });

      const pass = form.querySelector('input[name="password"]');
      const confirmPass = form.querySelector('input[name="confirm_password"]');
      if (pass && confirmPass && confirmPass.value) {
        if (pass.value !== confirmPass.value) {
          confirmPass.classList.add('is-invalid');
          alert('Passwords do not match.');
          isValid = false;
        }
      }

      if (!isValid) {
        e.preventDefault();
      }
    });
  });

  // 4. Vanilla Hero Carousel (Independent of Bootstrap JS)
  const carousel = document.getElementById('fleetHeroCarousel');
  if (carousel) {
    const items = carousel.querySelectorAll('.carousel-item');
    const indicators = carousel.querySelectorAll('.carousel-indicators button');
    const prevBtn = carousel.querySelector('.carousel-control-prev');
    const nextBtn = carousel.querySelector('.carousel-control-next');
    let currentIndex = 0;
    let autoPlayTimer;

    function showSlide(index) {
      if (index >= items.length) index = 0;
      if (index < 0) index = items.length - 1;
      currentIndex = index;

      items.forEach(function (item, idx) {
        if (idx === currentIndex) {
          item.classList.add('active');
        } else {
          item.classList.remove('active');
        }
      });

      indicators.forEach(function (btn, idx) {
        if (idx === currentIndex) {
          btn.classList.add('active');
        } else {
          btn.classList.remove('active');
        }
      });
    }

    function nextSlide() {
      showSlide(currentIndex + 1);
    }

    function prevSlide() {
      showSlide(currentIndex - 1);
    }

    function startAutoPlay() {
      stopAutoPlay();
      autoPlayTimer = setInterval(nextSlide, 4500);
    }

    function stopAutoPlay() {
      if (autoPlayTimer) clearInterval(autoPlayTimer);
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        nextSlide();
        startAutoPlay();
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        prevSlide();
        startAutoPlay();
      });
    }

    indicators.forEach(function (indicator, idx) {
      indicator.addEventListener('click', function () {
        showSlide(idx);
        startAutoPlay();
      });
    });

    carousel.addEventListener('mouseenter', stopAutoPlay);
    carousel.addEventListener('mouseleave', startAutoPlay);

    startAutoPlay();
  }

  // 5. Live Search via Fetch / AJAX API Endpoint (for Public Routes)
  const searchInput = document.getElementById('routeLiveSearch');
  const routesContainer = document.getElementById('routesListContainer');
  const searchStatus = document.getElementById('searchStatusText');
  const routesHeading = document.getElementById('publicRoutesHeading');

  if (searchInput && routesContainer) {
    let debounceTimer;

    searchInput.addEventListener('input', function () {
      clearTimeout(debounceTimer);
      const query = searchInput.value.trim();

      if (searchStatus) {
        searchStatus.innerText = 'Searching itineraries...';
      }

      debounceTimer = setTimeout(function () {
        const basePath = window.APP_BASE;
        const url = basePath + '/api/routes?q=' + encodeURIComponent(query);

        fetch(url)
          .then(function (response) {
            if (!response.ok) {
              throw new Error('Network response error');
            }
            return response.json();
          })
          .then(function (res) {
            if (res.status === 'success') {
              renderRoutes(res.data, basePath);
              if (searchStatus) {
                searchStatus.innerText = 'Showing ' + res.count + ' matching route(s).';
              }
              if (routesHeading) {
                routesHeading.innerText = query ? `Search Results for "${escapeHtml(query)}" (${res.count} found)` : 'Available School Bus Routes';
              }
            }
          })
          .catch(function (err) {
            console.error('Fetch error:', err);
            if (searchStatus) {
              searchStatus.innerText = 'Error performing live search.';
            }
          });
      }, 250);
    });
  }

  function renderRoutes(routes, basePath) {
    if (!routes || routes.length === 0) {
      routesContainer.innerHTML = `
        <p style="text-align: center; color: #64748b; padding: 2rem; grid-column: 1 / -1;">
          No bus routes found matching your criteria. Try searching for a different neighborhood or stop name.
        </p>
      `;
      return;
    }

    let html = '';
    routes.forEach(function (r) {
      const stopCount = r.stop_count || 0;
      const busCount = r.bus_count || 0;
      const desc = r.description ? escapeHtml(r.description) : 'Direct school transport itinerary with coordinated stops.';

      html += `
        <div class="card route-card" style="margin-bottom: 0; border: 1px solid #e2e8f0; display: flex; flex-direction: column;">
          <div class="route-banner-header" style="background: var(--primary); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #93c5fd; font-weight: bold;">School Transit Route</span>
              <h4 style="font-size: 1.2rem; color: #ffffff; margin-top: 2px;">
                <a href="${basePath}/route?id=${r.route_id}" style="color: #ffffff;">
                  ${escapeHtml(r.name)}
                </a>
              </h4>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: var(--radius-md); font-weight: bold; font-size: 0.9rem;">
              #${r.route_id}
            </div>
          </div>

          <div class="card-body" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <p style="color: #475569; font-size: 0.92rem; margin-bottom: 1.25rem; min-height: 48px; line-height: 1.5;">
              ${desc}
            </p>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: var(--radius-md); padding: 12px; margin-bottom: 1.25rem;">
              <div style="display: flex; justify-content: space-between; font-size: 0.88rem; color: #334155; margin-bottom: 6px;">
                <span><strong>${stopCount}</strong> Sequence Stops</span>
                <span><strong>${busCount}</strong> Assigned Vehicle(s)</span>
              </div>
              <div style="font-size: 0.82rem; color: #64748b;">
                Reliable morning boarding and return schedules.
              </div>
            </div>

            <a href="${basePath}/route?id=${r.route_id}" class="btn btn-primary btn-block">
              View Ordered Stops & Timetable &rarr;
            </a>
          </div>
        </div>
      `;
    });

    routesContainer.innerHTML = html;
  }

  function escapeHtml(text) {
    if (!text) return '';
    const map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function (m) { return map[m]; });
  }
});
