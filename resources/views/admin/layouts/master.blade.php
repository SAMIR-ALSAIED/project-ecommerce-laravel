<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { min-height: 100vh; display: flex; flex-direction: column; }

    /* Sidebar */
    .sidebar {
      height: 100vh; position: fixed; top: 0; left: 0;
      width: 220px; background-color: #343a40; padding-top: 60px;
      transition: all 0.3s;
    }
    .sidebar a {
      color: #fff; display: block; padding: 12px 20px; text-decoration: none;
      transition: all 0.2s;
    }
    .sidebar a:hover { background-color: #495057; color: #fcbf07; }

    /* Main Content */
    .main-content { margin-left: 220px; padding: 20px; transition: all 0.3s; }

    /* Cards Hover Effect */
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); transition: 0.3s; }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar { left: -220px; }
      .sidebar.show { left: 0; position: fixed; z-index: 1030; }
      .main-content { margin-left: 0; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container-fluid">
    <button class="btn btn-outline-light d-md-none me-2" id="sidebarToggle"><i class="fa fa-bars"></i></button>
    <a class="navbar-brand fw-bold text-warning fw-bold" href="{{ route('dashbord.index') }}">Atom Dashboard</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item">
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <a href="{{ route('dashbord.index') }}"><i class="fa fa-home me-2"></i>Dashboard</a>
  <a href="{{ route('product.index') }}"><i class="fa fa-box me-2"></i>Products</a>
  <a href="{{ route('catgorey.index') }}"><i class="fa fa-tags me-2"></i>Categories</a>
  <a href="#"><i class="fa fa-cogs me-2"></i>Settings</a>
  <a class="" href="{{ url('/') }}"  target='_blank'><i class="fa fa-globe me-1" ></i>View Website</a>

</div>

<!-- Main Content -->
<div class="main-content">
  @yield('admin_content')
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('sidebarToggle').addEventListener('click', function() {
  document.querySelector('.sidebar').classList.toggle('show');
});
</script>
@yield('extra-js')
</body>
</html>
