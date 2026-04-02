<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard" />
    <meta name="keywords" content="bootstrap 5, admin dashboard" />
    <meta name="supported-color-schemes" content="light dark" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" crossorigin="anonymous" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              'primary': '#173152',
              'secondary': '#F67325',
              'primary-dark': '#192F51',
              'secondary-light': '#FFA366',
            },
            fontFamily: {
              'sans': ['Inter', 'system-ui', 'sans-serif'],
            },
          },
        },
      }
    </script>
    <style>
      :root { --primary: #173152; --secondary: #F67325; }

      .admin-table-scroll {
        overflow-x: auto;
        overflow-y: visible;
        padding-bottom: 0.5rem;
      }

      .admin-table-scroll .dropdown-menu {
        min-width: 14rem;
        max-height: min(60vh, 22rem);
        overflow-y: auto;
        z-index: 1080;
      }

      /* Fix white text on admin tables */
      .admin-table-scroll .table {
        color: #212529;
      }
      .admin-table-scroll .table th {
        background-color: #f8f9fa !important;
        color: #495057 !important;
        border-color: #dee2e6;
      }
      .admin-table-scroll .table td {
        color: #212529 !important;
        border-color: #dee2e6;
      }
      .admin-table-scroll .table-hover tbody tr:hover td {
        background-color: rgba(0,0,0,0.075) !important;
        color: #212529 !important;
      }
      .admin-table-scroll .table .text-muted {
        color: #6c757d !important;
      }
      .admin-table-scroll .badge {
        color: #212529;
      }
    </style>
  </head>
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
      @include('admin.components.nav')
      @include('admin.components.sidebar')
      <main class="app-main m-2">
        @yield('content')
        {{ $slot ?? '' }}
      </main>
      @include('admin.components.footer')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "3000" };
        @if(session('success')) toastr.success("{{ session('success') }}"); @endif
        @if(session('error')) toastr.error("{{ session('error') }}"); @endif
        @if(session('warning')) toastr.warning("{{ session('warning') }}"); @endif
        @if(session('info')) toastr.info("{{ session('info') }}"); @endif
        @if ($errors->any()) toastr.error("{{ $errors->first() }}"); @endif
    </script>

    <!-- SweetAlert Delete Confirmation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form[data-live-search]').forEach(function(form) {
                const searchInput = form.querySelector('input[name="search"]');
                const trackedFields = form.querySelectorAll('input[name="search"], select[name]');
                const submitBtn = form.querySelector('button[type="submit"]');

                if (!searchInput || trackedFields.length === 0) {
                    return;
                }

                let timer = null;
                const delay = Number(form.dataset.liveSearchDelay || 200);

                function getTableBody(form) {
                    let tableBody = null;
                    
                    const tbodyWithId = form.closest('.content-wrapper, .stat-card, .card')?.querySelector('tbody[id]');
                    if (tbodyWithId) {
                        return tbodyWithId;
                    }
                    
                    let parent = form.closest('.stat-card');
                    if (parent) {
                        const table = parent.querySelector('table');
                        if (table) {
                            tableBody = table.querySelector('tbody');
                        }
                    }
                    
                    if (!tableBody) {
                        parent = form.closest('.card');
                        if (parent) {
                            const table = parent.querySelector('table');
                            if (table) {
                                tableBody = table.querySelector('tbody');
                            }
                        }
                    }
                    
                    if (!tableBody) {
                        parent = form.closest('.content-wrapper, .content, .container-fluid');
                        while (parent && tableBody === null) {
                            const table = parent.querySelector('table');
                            if (table) {
                                tableBody = table.querySelector('tbody');
                            }
                            parent = parent.parentElement;
                        }
                    }
                    
                    return tableBody;
                }

                function submitLiveSearch() {
                    const tableBody = getTableBody(form);
                    
                    if (tableBody) {
                        const url = form.action || window.location.href;
                        const formData = new FormData(form);
                        const params = new URLSearchParams(formData);
                        
                        fetch(url + '?' + params.toString(), {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.html) {
                                tableBody.innerHTML = data.html;
                            }
                        })
                        .catch(error => {
                            form.submit();
                        });
                    } else {
                        form.submit();
                    }
                }

                searchInput.addEventListener('input', function() {
                    clearTimeout(timer);
                    timer = setTimeout(submitLiveSearch, delay);
                });

                trackedFields.forEach(function(field) {
                    if (field === searchInput) {
                        return;
                    }

                    field.addEventListener('change', function() {
                        clearTimeout(timer);
                        submitLiveSearch();
                    });
                });
            });

            // Delete confirmation
            document.querySelectorAll('.delete-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    const title = this.getAttribute('data-title') || 'Are you sure?';
                    const text = this.getAttribute('data-text') || 'You won\'t be able to revert this!';
                    
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Logout confirmation
            document.querySelectorAll('.logout-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetFormId = this.getAttribute('data-logout-form');
                    const form = targetFormId ? document.getElementById(targetFormId) : this.closest('form');
                    if (!form) {
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Logout?',
                        text: 'Are you sure you want to logout?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#173152',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, logout!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.admin-table-scroll .dropdown').forEach(function(dropdown) {
                const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
                if (toggle) {
                    toggle.setAttribute('data-bs-display', 'static');
                    bootstrap.Dropdown.getOrCreateInstance(toggle, {
                        display: 'static'
                    });
                }

                dropdown.addEventListener('show.bs.dropdown', function() {
                    dropdown.classList.remove('dropup');

                    const menu = dropdown.querySelector('.dropdown-menu');
                    if (!toggle) {
                        return;
                    }

                    let menuHeight = 280;
                    if (menu) {
                        const menuClone = menu.cloneNode(true);
                        menuClone.style.visibility = 'hidden';
                        menuClone.style.display = 'block';
                        menuClone.style.position = 'absolute';
                        menuClone.style.top = '-9999px';
                        menuClone.style.left = '-9999px';
                        document.body.appendChild(menuClone);
                        menuHeight = menuClone.offsetHeight || menuHeight;
                        menuClone.remove();
                    }

                    const toggleRect = toggle.getBoundingClientRect();
                    const viewportPadding = 16;
                    const spaceBelow = window.innerHeight - toggleRect.bottom - viewportPadding;
                    const spaceAbove = toggleRect.top - viewportPadding;

                    if (spaceBelow < menuHeight && spaceAbove > spaceBelow) {
                        dropdown.classList.add('dropup');
                    }
                });

                dropdown.addEventListener('hidden.bs.dropdown', function() {
                    dropdown.classList.remove('dropup');
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/adminlte.js') }}"></script>
    @stack('scripts')
  </body>
</html>
