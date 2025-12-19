<?php ?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-lg" id="mainNavbar">
    <div class="container">


        <a class="navbar-brand fw-bold" href="#">
            <i class="fas fa-umbrella-beach me-2"></i>
            Bulinaw Resort
            <span class="portal-text d-none d-sm-inline">Employee Portal</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i>
                        Portal Access
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow">

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               id="showLoginFormLink"
                               onclick="toggleForm('loginForm'); setActiveLink(this);">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Employee Login
                            </a>
                        </li>

                     
                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               id="showRegisterFormLink"
                               onclick="toggleForm('registerForm'); setActiveLink(this);">
                                <i class="fas fa-user-plus me-2"></i>
                                New Hire Registration
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger fw-semibold"
                               href="javascript:void(0)"
                               id="showAdminFormLink"
                               onclick="toggleForm('adminLoginForm'); setActiveLink(this);">
                                <i class="fas fa-user-shield me-2"></i>
                                Admin Login
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
