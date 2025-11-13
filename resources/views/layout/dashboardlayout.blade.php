
<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet"/>

     @yield('css')

</head>
<body class="@yield('class')">
    @yield('content')
<nav>
    <div class="dashlog">
        <i class="bx bx-menu menu-icon"></i>
        <span class="log-img"><strong>DEX</strong>pressWay</span>
    </div>
    <div class="userprofile" data-bs-toggle="dropdown">
        <img src="{{asset('images/profile.png')}}" alt="Profile" class="profileimg" style="height: 50px; width: 50px;">
        <span class="dropdown-toggle ps-2 profilename">@yield('usernameside')</span>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow mb-3" aria-labelledby="dropdownUser">
            <div class="custom-arrow"></div>
            <li>
                <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                    <i class="bi bi-person" style="font-size: 20px; padding-right: 5px;"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <hr class="dropdown-divider">
            <li>
                <a class="dropdown-item d-flex align-items-center" href="#">
                    <i class="bi bi-box-arrow-right" style="font-size: 20px; padding-right: 5px;"></i>
                    <span>Sign Out</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-log">
        <div class="dashlog">
            <i class="bx bx-menu menu-icon"></i>
            <span class="log-img"><strong>DEX</strong>pressWay</span>
        </div>

        <div class="sidebar-content">
            <ul class="sidebar-list">
                <li class="sidebar-item">
                    <a href="#" class="nav-link">
                        <i class="bx bx-home-alt icon"></i>
                        <span class="link-text">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    @yield('sidebar1')
                </li>
                <li class="sidebar-item">
                    @yield('sidebar2')
                </li>
                <li class="sidebar-item">
                    @yield('sidebar3')
                </li>
            </ul>

            <div class="sidebar-list-outer">
                <li class="sidebar-item subsidebar">
                    @yield('sidebar4')
                </li>

                <li class="sidebar-item subsidebar">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                           @csrf
                        </form>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                        <i class="bx bx-log-out icon"></i>
                             <span class="link-text">Logout</span>
                    </a>
                </li>
            </div>
        </div>
    </div>
</nav>

 
<div class="container-md main-box">
    @yield('errorhandling')
    <div class="row">
        <!-- Welcome Section -->
        <div class="col-md-8 col-12 outer-box">
            <div class="inner-box">
                <p class="text-box">Welcome <strong>@yield('username')</strong></p>
            </div>
        </div>

        <!-- Profile Section -->
        <div class="col-md-4 col-12 profile-box-main">
            <div class="profile-box">
                <h5 class="mb-3 fw-bold fs-4">My Profile</h5>
                <div class="profile-boximg">
                    <img src="{{asset('images/profile.png')}}" class="img-fluid" alt="Profile Image">
                </div>
                <h4 class="mt-3 fw-bold">@yield('username')</h4>
                <p class="text-muted mb-1">@yield('Usertype') <i class="bi bi-patch-check-fill profile-icon"></i></p>
                <div class="d-flex justify-content-center mt-3">
                    <a href="#" class="btn btn-outline-primary me-2"><i class="bi bi-pencil"></i></a>
                    <a href="#" class="btn btn-custom">View full profile</a>
                </div>
            </div>
        </div>

        @yield('bodycontent')
       

        
    </div>
</div>


     <section class="overlay"></section>

     <!-- footer -->
<div class=" mt-5">

    <footer class="bg-light text-center text-white">
    <!-- Grid container -->
    <div class="container-fluid p-4 pb-0">
      <!-- Section: Social media -->
      <section class="mb-1">
        <!-- Facebook -->
        <a class="btn btn-primary btn-floating m-1 rounded-5" href="#" id="facebook" role="button"><i class="fab fa-facebook-f"></i></a>
        <!-- Twitter -->
        <a
          class="btn btn-primary btn-floating m-1 rounded-5" href="#!" id="twitter" role="button"><i class="fab fa-twitter"></i></a>
  
        <!-- Google -->
        <a
          class="btn btn-primary btn-floating m-1 rounded-5" href="#!" id="google" role="button"><i class="fab fa-google"></i
        ></a>
  
        <!-- Instagram -->
        <a
          class="btn btn-primary btn-floating m-1 rounded-5" href="#!" id="instagram" role="button"><i class="fab fa-instagram"></i></a>
  
        <!-- Linkedin -->
        <a class="btn btn-primary btn-floating m-1 rounded-5" href="#!" id="linkedin" role="button"><i class="fab fa-linkedin-in"></i></a>
        <!-- Github -->
        <a class="btn btn-primary btn-floating m-1 rounded-5" href="#!" id="github" role="button"><i class="fab fa-github"></i></a>
      </section>
      <!-- Section: Social media -->
    </div>
    <!-- Grid container -->
  
    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
      © 2024 Copyright:
      <a class="text-white" href="#"><span id="footer-info">DexpressWay.com</span>,All rights reserved</a>
    </div>
    <!-- Copyright -->
  </footer>
    
  </div>
  <!-- End of .container -->





@yield('js')
</body>
</html>


