<aside id="sidebar">
    <div class="d-flex">
        <button class="toggle-btn" type="button">
            <i class="bi bi-grid"></i>
        </button>
        <div class="sidebar-logo">
            <a href="./index.php">PLASULJ</a>
        </div>
    </div>
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="./index.php" class="sidebar-link">
                <i class="bi bi-house"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="./users.php" class="sidebar-link">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#auth" aria-expanded="false" aria-controls="auth">
                <i class="bi bi-shield-lock"></i>
                <span>Manuscripts</span>
            </a>
            <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="./create_edition.php" class="sidebar-link">Create Edition</a>
                </li>
                <li class="sidebar-item">
                    <a href="./submit_manuscript.php" class="sidebar-link">Submit Journal</a>
                </li>
                <li class="sidebar-item">
                    <a href="./submitted_manuscript.php" class="sidebar-link">Submitted Journal</a>
                </li>
                <li class="sidebar-item">
                    <a href="./published_manuscript.php" class="sidebar-link">Published Journal</a>
                </li>
            </ul>
        </li>
        <li class="sidebar-item">
            <a href="#" class="sidebar-link">
                <i class="bi bi-file-bar-graph"></i>
                <span>Reports</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="#" class="sidebar-link">
                <i class="bi bi-gear"></i>
                <span>Setting</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <form action="../auth/logout.php" method="POST">
            <button href="#" type="submit" name="logout_btn" class="text-dark bg-0 border-0 sidebar-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
