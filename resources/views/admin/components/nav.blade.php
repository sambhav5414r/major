@php
    $adminSearchLinks = [
        ['title' => 'Dashboard', 'subtitle' => 'Overview and analytics', 'icon' => 'bi-speedometer2', 'url' => route('admin.dashboard')],
        ['title' => 'Menus', 'subtitle' => 'Manage website menus', 'icon' => 'bi-list', 'url' => route('admin.menus.index')],
        ['title' => 'Add Menu', 'subtitle' => 'Create a new menu', 'icon' => 'bi-plus-circle', 'url' => route('admin.menus.create')],
        ['title' => 'Hero Section', 'subtitle' => 'Manage hero banners', 'icon' => 'bi-image', 'url' => route('admin.hero.index')],
        ['title' => 'Add Hero Banner', 'subtitle' => 'Create a hero section', 'icon' => 'bi-plus-circle', 'url' => route('admin.hero.create')],
        ['title' => 'Headers', 'subtitle' => 'Manage page headers', 'icon' => 'bi-layout-text-window', 'url' => route('admin.headers.index')],
        ['title' => 'Footers', 'subtitle' => 'Manage page footers', 'icon' => 'bi-layout-text-window-reverse', 'url' => route('admin.footers.index')],
        ['title' => 'Products', 'subtitle' => 'Manage products', 'icon' => 'bi-box-seam', 'url' => route('admin.products.index')],
        ['title' => 'Add Product', 'subtitle' => 'Create a new product', 'icon' => 'bi-plus-circle', 'url' => route('admin.products.create')],
        ['title' => 'Categories', 'subtitle' => 'Manage categories', 'icon' => 'bi-folder', 'url' => route('admin.categories.index')],
        ['title' => 'Payments', 'subtitle' => 'Payment records', 'icon' => 'bi-credit-card', 'url' => route('admin.payments.index')],
        ['title' => 'All Orders', 'subtitle' => 'View all orders', 'icon' => 'bi-bag-check', 'url' => route('admin.orders.all')],
        ['title' => 'Pending Orders', 'subtitle' => 'Orders awaiting completion', 'icon' => 'bi-hourglass-split', 'url' => route('admin.orders.pending')],
        ['title' => 'Completed Orders', 'subtitle' => 'Delivered and completed orders', 'icon' => 'bi-check-circle', 'url' => route('admin.orders.completed')],
        ['title' => 'Failed Orders', 'subtitle' => 'Failed order records', 'icon' => 'bi-x-circle', 'url' => route('admin.orders.failed')],
        ['title' => 'Refunded Orders', 'subtitle' => 'Refunded order records', 'icon' => 'bi-arrow-counterclockwise', 'url' => route('admin.orders.refunded')],
        ['title' => 'Contact Messages', 'subtitle' => 'Customer inquiries', 'icon' => 'bi-envelope', 'url' => route('admin.contacts.index')],
        ['title' => 'Setup', 'subtitle' => 'Admin setup options', 'icon' => 'bi-gear', 'url' => route('admin.setup')],
        ['title' => 'My Profile', 'subtitle' => 'Account settings and security', 'icon' => 'bi-person-circle', 'url' => route('profile.edit')],
    ];
@endphp

<nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <li class="nav-item position-relative admin-nav-search">
              <a class="nav-link" href="#" role="button" id="admin-nav-search-toggle" aria-label="Open admin search">
                <i class="bi bi-search"></i>
              </a>
              <div class="admin-nav-search-panel shadow-lg border" id="admin-nav-search-panel" hidden>
                <div class="admin-nav-search-box">
                  <i class="bi bi-search admin-nav-search-icon"></i>
                  <input
                    type="text"
                    id="admin-nav-search-input"
                    class="form-control border-0 shadow-none"
                    placeholder="Search admin pages..."
                    autocomplete="off"
                  >
                </div>
                <div class="admin-nav-search-results" id="admin-nav-search-results">
                  @foreach ($adminSearchLinks as $link)
                    <a
                      href="{{ $link['url'] }}"
                      class="admin-nav-search-result"
                      data-search-item
                      data-search-text="{{ strtolower($link['title'].' '.$link['subtitle']) }}"
                    >
                      <i class="bi {{ $link['icon'] }}"></i>
                      <span>
                        <strong>{{ $link['title'] }}</strong>
                        <small>{{ $link['subtitle'] }}</small>
                      </span>
                    </a>
                  @endforeach
                  <div class="admin-nav-search-empty" id="admin-nav-search-empty" hidden>No matching admin page found.</div>
                </div>
              </div>
            </li>
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->
            <!--begin::User Menu Dropdown-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/user2-160x160.jpg') }}" class="user-image border border-gray-200 rounded-circle shadow-sm" alt="User Image" style="width: 32px; height: 32px;" />
                </div>
                <span class="d-none d-md-inline fw-bold text-gray-700">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end border-0 shadow-lg rounded-4 overflow-hidden mt-2">
                <!--begin::User Image-->
                <li class="user-header bg-gradient-to-br from-[#173152] to-[#192F51] text-white py-4 d-flex flex-column align-items-center">
                  <div class="position-relative mb-2">
                      <img src="{{ asset('assets/images/user2-160x160.jpg') }}" class="rounded-circle border-4 border-white/20 shadow-lg" alt="User Image" style="width: 80px; height: 80px;" />
                  </div>
                  <p class="m-0 fw-bold fs-5 text-white">{{ Auth::user()->name }}</p>
                  <small class="opacity-75">Member since {{ Auth::user()->created_at->format('M Y') }}</small>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Body-->
                <li class="user-body p-0">
                    <div class="list-group list-group-flush border-0">
                        <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center gap-3">
                            <i class="bi bi-person-circle text-primary fs-5"></i>
                            <div>
                                <div class="fw-bold text-dark">My Profile</div>
                                <div class="small text-muted">Account settings & security</div>
                            </div>
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center gap-3">
                            <i class="bi bi-bag-check text-success fs-5"></i>
                            <div>
                                <div class="fw-bold text-dark">Manage Orders</div>
                                <div class="small text-muted">Recent sales & fulfillment</div>
                            </div>
                        </a>
                    </div>
                </li>
                <!--end::Menu Body-->
                <!--begin::Menu Footer-->
                <li class="user-footer bg-light p-3 border-top border-gray-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-bold d-flex align-items-center justify-content-center gap-2 py-2 logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            Log out
                        </button>
                    </form>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>

<style>
  .admin-nav-search-panel {
    position: absolute;
    top: calc(100% + 0.5rem);
    right: 0;
    width: min(26rem, 88vw);
    background: #fff;
    border-radius: 1rem;
    border-color: rgba(23, 49, 82, 0.12) !important;
    z-index: 1100;
    overflow: hidden;
  }

  .admin-nav-search-box {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.9rem 1rem;
    border-bottom: 1px solid rgba(23, 49, 82, 0.08);
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
  }

  .admin-nav-search-icon {
    color: #173152;
    font-size: 1rem;
  }

  .admin-nav-search-box .form-control {
    padding-left: 0;
    font-size: 0.95rem;
  }

  .admin-nav-search-box .form-control:focus {
    box-shadow: none;
  }

  .admin-nav-search-results {
    max-height: 22rem;
    overflow-y: auto;
    padding: 0.4rem;
  }

  .admin-nav-search-result {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    padding: 0.8rem 0.9rem;
    border-radius: 0.85rem;
    text-decoration: none;
    color: #173152;
    transition: background-color 0.2s ease, transform 0.2s ease;
  }

  .admin-nav-search-result:hover,
  .admin-nav-search-result:focus {
    background: rgba(246, 115, 37, 0.08);
    color: #173152;
    transform: translateY(-1px);
  }

  .admin-nav-search-result i {
    font-size: 1.05rem;
    color: #f67325;
    margin-top: 0.15rem;
  }

  .admin-nav-search-result span {
    display: flex;
    flex-direction: column;
  }

  .admin-nav-search-result small {
    color: #6b7280;
    font-size: 0.77rem;
    margin-top: 0.1rem;
  }

  .admin-nav-search-empty {
    padding: 1rem;
    color: #6b7280;
    text-align: center;
    font-size: 0.9rem;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('admin-nav-search-toggle');
    const panel = document.getElementById('admin-nav-search-panel');
    const input = document.getElementById('admin-nav-search-input');
    const emptyState = document.getElementById('admin-nav-search-empty');
    const results = Array.from(document.querySelectorAll('[data-search-item]'));

    if (!toggle || !panel || !input) {
      return;
    }

    function filterResults() {
      const query = input.value.trim().toLowerCase();
      let visibleCount = 0;

      results.forEach(function (item) {
        const text = item.dataset.searchText || '';
        const isVisible = !query || text.includes(query);
        item.hidden = !isVisible;

        if (isVisible) {
          visibleCount += 1;
        }
      });

      emptyState.hidden = visibleCount !== 0;
    }

    function openSearch() {
      panel.hidden = false;
      requestAnimationFrame(function () {
        input.focus();
        input.select();
        filterResults();
      });
    }

    function closeSearch() {
      panel.hidden = true;
    }

    toggle.addEventListener('click', function (event) {
      event.preventDefault();
      panel.hidden ? openSearch() : closeSearch();
    });

    input.addEventListener('input', filterResults);

    input.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeSearch();
        toggle.focus();
        return;
      }

      if (event.key === 'Enter') {
        const firstVisibleResult = results.find(function (item) {
          return !item.hidden;
        });

        if (firstVisibleResult) {
          event.preventDefault();
          window.location.href = firstVisibleResult.href;
        }
      }
    });

    document.addEventListener('click', function (event) {
      if (!panel.hidden && !panel.contains(event.target) && !toggle.contains(event.target)) {
        closeSearch();
      }
    });
  });
</script>
