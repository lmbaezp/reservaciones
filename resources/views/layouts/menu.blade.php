<div class="app-menu navbar-menu">

    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark my-3">
            <span class="logo-sm">
                <img class="mt-3" src="{{ asset('assets/images/logo-AF.png') }}" alt="" height="35">
            </span>
            <span class="logo-lg">
                <img class="my-3" src="{{ asset('assets/images/logo-AF.png') }}" alt="" height="50">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img class="mt-3" src="{{ asset('assets/images/logo-AF.png') }}" alt="" height="35">
            </span>
            <span class="logo-lg">
                <img class="my-3" src="{{ asset('assets/images/logo-AF.png') }}" alt="" height="75">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

                @if (Auth::user()->rol_id == 3)

                <li class="menu-title"><span>Cliente</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('client.create') }}">
                        <i class="ri-add-box-fill"></i> <span>Nueva Reserva</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('client.index') }}">
                        <i class="ri-file-list-2-fill"></i> <span>Consultar Reserva</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('client.calendar') }}">
                        <i class="ri-calendar-event-fill"></i> <span>Calendario</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('client.payments') }}">
                        <i class="ri-money-dollar-circle-fill"></i> <span>Ver Pagos</span>
                    </a>
                </li>

                @endif

                @if (Auth::user()->rol_id == 2)

                <li class="menu-title"><span>Asesor</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('consultant.index') }}">
                        <i class="ri-file-list-2-fill"></i> <span>Consultar reserva</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('consultant.calendar') }}">
                        <i class="ri-calendar-event-fill"></i> <span>Calendario</span>
                    </a>
                </li>

                @endif

                @if (Auth::user()->rol_id == 1)

                <li class="menu-title"><span>Administrador</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('reservations.create') }}">
                        <i class="ri-add-box-fill"></i> <span>Nueva Reserva</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('reservations.index') }}">
                        <i class=" ri-file-list-2-fill"></i> <span>Consultar reserva</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('reservations.calendar') }}">
                        <i class="ri-calendar-event-fill"></i> <span>Calendario</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('reservations.payments') }}">
                        <i class="ri-money-dollar-circle-fill"></i> <span>Ver pagos</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('users.index') }}">
                        <i class="ri-user-fill"></i> <span>Gestión de usuarios</span>
                    </a>
                </li>

                @endif

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
