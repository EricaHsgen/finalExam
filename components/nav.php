<nav class="navbar navbar-expand-sm" style=" background-color: #e3f2fd;" data-bs-theme="light">
    <div class="container-fluid">

        <ul class="navbar-nav me-auto">

        </ul>

        <ul class="navbar-nav ms-auto">

        <!-- if there is a logged in admin -->
            <?php if (!empty($_SESSION['user_id'])): ?>
                <li class="nav-item"><a class="nav-link" href="?view=registrations">List Registrations</a></li>
                <li class="nav-item"><a class="nav-link" href="?view=create">Add Event</a></li>
                <li class="nav-item"><a class="nav-link" href="?view=admin_all_events">All Events</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="?view=cart">Cart</a></li> -->
                <li class="nav-item">
                    <form method="post">
                        <input type="hidden" name="action" value="logout">
                        <button class="btn btn-sm btn-outline-secondary">Logout</button>
                    </form>
                </li>
            <!-- public facing navbar -->
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="?view=events">Upcoming Events</a></li>
                <li class="nav-item"><a class="nav-link" href="?view=register">Register Event</a></li>
                <li class="nav-item"><a class="nav-link" href="?view=login">Login</a></li>
            <?php endif; ?>
        </ul>

    </div>
</nav>