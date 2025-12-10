 <div class="theme-setting-wrapper">
        <div id="settings-trigger" style="background-color:#63bed0;"><i class="typcn typcn-cog-outline" ></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close typcn typcn-times"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
          
        </div>
      </div>
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
              <i class="typcn typcn-device-desktop menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
            </li>
          
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class="typcn typcn-user menu-icon"></i>
              <span class="menu-title">SC Details</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="manage-scdetails.php">Manage Details</a></li>
                <li class="nav-item"> <a class="nav-link" href="pendinguser.php">Pending</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#chart" aria-expanded="false" aria-controls="chart">
              <i class="typcn typcn-user menu-icon"></i>
              <span class="menu-title">Volunteer</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="chart">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="manage-volsdetails.php">Manage Details</a></li>
                <li class="nav-item"> <a class="nav-link" href="pendingVolunteer.php">Pending</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#donate" aria-expanded="false" aria-controls="donate">
            <i class="typcn typcn-shopping-bag menu-icon"></i>
              <span class="menu-title">Fund</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="donate">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="cashDonationTable.php">Cash Donation</a></li>
                <li class="nav-item"> <a class="nav-link" href="mealDonationTable.php">Meal Donation</a></li>
                <li class="nav-item"> <a class="nav-link" href="suppliesDonationTable.php">Supplies Donation</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#search" aria-expanded="false" aria-controls="search">
            <i class="typcn typcn-zoom menu-icon"></i>
              <span class="menu-title">Search</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="search">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="scsearch.php">SC</a></li>
                <li class="nav-item"> <a class="nav-link" href="vsearch.php">Volunteer</a></li>
              </ul>
            </div>
          </li>
        </ul>
      </nav>