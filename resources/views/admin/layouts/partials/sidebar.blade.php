<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('admin.dashboard.index') }}" class="app-brand-link">
      <img src="/assets/img/favicon/logo.webp" alt="Logo" width="90%" height="auto" />
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}">
      <a href="{{ route('admin.dashboard.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>

    <!-- Products -->
    <li class="menu-item {{ request()->routeIs('admin.products.*', 'admin.categories.*', 'admin.attributes.*', 'admin.attribute-options.*', 'admin.materials.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-layout"></i>
        <div data-i18n="Products">Products</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
          <a href="{{ route('admin.products.index') }}" class="menu-link">
            <div data-i18n="Products">Products</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
          <a href="{{ route('admin.categories.index') }}" class="menu-link">
            <div data-i18n="Categories">Categories</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }}">
          <a href="{{ route('admin.attributes.index') }}" class="menu-link">
            <div data-i18n="Attributes">Attributes</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.attribute-options.*') ? 'active' : '' }}">
          <a href="{{ route('admin.attribute-options.index') }}" class="menu-link">
            <div data-i18n="Attribute Options">Attribute Options</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}">
          <a href="{{ route('admin.materials.index') }}" class="menu-link">
            <div data-i18n="Materials">Materials</div>
          </a>
        </li>
      </ul>
    </li>

    <!-- Orders -->
    <li class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-dock-top"></i>
        <div data-i18n="Orders">Orders</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <a href="{{ route('admin.orders.index') }}" class="menu-link">
            <div data-i18n="Orders">Orders</div>
          </a>
        </li>
      </ul>
    </li>

    <li class="menu-item {{ request()->routeIs('admin.file-managers.*') ? 'active' : '' }}">
      <a href="{{ route('admin.file-managers.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-folder"></i>
        <div data-i18n="File Manager">File Manager</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase"><span class="menu-header-text">Site Settings</span></li>

    <li class="menu-item {{ request()->routeIs('admin.customers.*', 'admin.categories.*', 'admin.partners.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-dock-top"></i>
        <div data-i18n="Account Settings">Account Settings</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <a href="{{ route('admin.customers.index') }}" class="menu-link">
            <div data-i18n="Customers">Customers</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.home-sliders.*', 'admin.home-slider-items.*') ? 'active' : '' }}">
          <a href="{{ route('admin.home-sliders.index') }}" class="menu-link">
            <div data-i18n="Home Slider">Home Slider</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.marquees.*', 'admin.home-slider-items.*') ? 'active' : '' }}">
          <a href="{{ route('admin.marquees.index') }}" class="menu-link">
            <div data-i18n="Marquees">Marquees</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.pages.*', 'admin.home-slider-items.*') ? 'active' : '' }}">
          <a href="{{ route('admin.pages.index') }}" class="menu-link">
            <div data-i18n="Pages">Pages</div>
          </a>
        </li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
        <div data-i18n="Authentications">Authentications</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
          <a href="auth-login-basic.html" class="menu-link" target="_blank"><div data-i18n="Basic">Login</div></a>
        </li>
        <li class="menu-item">
          <a href="auth-register-basic.html" class="menu-link" target="_blank"><div data-i18n="Basic">Register</div></a>
        </li>
        <li class="menu-item">
          <a href="auth-forgot-password-basic.html" class="menu-link" target="_blank"><div data-i18n="Basic">Forgot Password</div></a>
        </li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-cube-alt"></i>
        <div data-i18n="Misc">Misc</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
          <a href="pages-misc-error.html" class="menu-link"><div data-i18n="Error">Error</div></a>
        </li>
        <li class="menu-item">
          <a href="pages-misc-under-maintenance.html" class="menu-link"><div data-i18n="Under Maintenance">Under Maintenance</div></a>
        </li>
      </ul>
    </li>

    <!-- Components -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Components</span></li>

    <li class="menu-item">
      <a href="cards-basic.html" class="menu-link">
        <i class="menu-icon tf-icons bx bx-collection"></i>
        <div data-i18n="Basic">Cards</div>
      </a>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0)" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-box"></i>
        <div data-i18n="User interface">User interface</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item"><a href="ui-accordion.html" class="menu-link"><div data-i18n="Accordion">Accordion</div></a></li>
        <li class="menu-item"><a href="ui-alerts.html" class="menu-link"><div data-i18n="Alerts">Alerts</div></a></li>
        <li class="menu-item"><a href="ui-badges.html" class="menu-link"><div data-i18n="Badges">Badges</div></a></li>
        <li class="menu-item"><a href="ui-buttons.html" class="menu-link"><div data-i18n="Buttons">Buttons</div></a></li>
        <li class="menu-item"><a href="ui-carousel.html" class="menu-link"><div data-i18n="Carousel">Carousel</div></a></li>
        <li class="menu-item"><a href="ui-collapse.html" class="menu-link"><div data-i18n="Collapse">Collapse</div></a></li>
        <li class="menu-item"><a href="ui-dropdowns.html" class="menu-link"><div data-i18n="Dropdowns">Dropdowns</div></a></li>
        <li class="menu-item"><a href="ui-footer.html" class="menu-link"><div data-i18n="Footer">Footer</div></a></li>
        <li class="menu-item"><a href="ui-list-groups.html" class="menu-link"><div data-i18n="List Groups">List groups</div></a></li>
        <li class="menu-item"><a href="ui-modals.html" class="menu-link"><div data-i18n="Modals">Modals</div></a></li>
        <li class="menu-item"><a href="ui-navbar.html" class="menu-link"><div data-i18n="Navbar">Navbar</div></a></li>
        <li class="menu-item"><a href="ui-offcanvas.html" class="menu-link"><div data-i18n="Offcanvas">Offcanvas</div></a></li>
        <li class="menu-item"><a href="ui-pagination-breadcrumbs.html" class="menu-link"><div data-i18n="Pagination &amp; Breadcrumbs">Pagination &amp; Breadcrumbs</div></a></li>
        <li class="menu-item"><a href="ui-progress.html" class="menu-link"><div data-i18n="Progress">Progress</div></a></li>
        <li class="menu-item"><a href="ui-spinners.html" class="menu-link"><div data-i18n="Spinners">Spinners</div></a></li>
        <li class="menu-item"><a href="ui-tabs-pills.html" class="menu-link"><div data-i18n="Tabs &amp; Pills">Tabs &amp; Pills</div></a></li>
        <li class="menu-item"><a href="ui-toasts.html" class="menu-link"><div data-i18n="Toasts">Toasts</div></a></li>
        <li class="menu-item"><a href="ui-tooltips-popovers.html" class="menu-link"><div data-i18n="Tooltips & Popovers">Tooltips &amp; popovers</div></a></li>
        <li class="menu-item"><a href="ui-typography.html" class="menu-link"><div data-i18n="Typography">Typography</div></a></li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0)" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-copy"></i>
        <div data-i18n="Extended UI">Extended UI</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item"><a href="extended-ui-perfect-scrollbar.html" class="menu-link"><div data-i18n="Perfect Scrollbar">Perfect scrollbar</div></a></li>
        <li class="menu-item"><a href="extended-ui-text-divider.html" class="menu-link"><div data-i18n="Text Divider">Text Divider</div></a></li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="icons-boxicons.html" class="menu-link">
        <i class="menu-icon tf-icons bx bx-crown"></i>
        <div data-i18n="Boxicons">Boxicons</div>
      </a>
    </li>

    <!-- Forms & Tables -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Forms &amp; Tables</span></li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-detail"></i>
        <div data-i18n="Form Elements">Form Elements</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item"><a href="forms-basic-inputs.html" class="menu-link"><div data-i18n="Basic Inputs">Basic Inputs</div></a></li>
        <li class="menu-item"><a href="forms-input-groups.html" class="menu-link"><div data-i18n="Input groups">Input groups</div></a></li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-detail"></i>
        <div data-i18n="Form Layouts">Form Layouts</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item"><a href="form-layouts-vertical.html" class="menu-link"><div data-i18n="Vertical Form">Vertical Form</div></a></li>
        <li class="menu-item"><a href="form-layouts-horizontal.html" class="menu-link"><div data-i18n="Horizontal Form">Horizontal Form</div></a></li>
      </ul>
    </li>

    <li class="menu-item">
      <a href="tables-basic.html" class="menu-link">
        <i class="menu-icon tf-icons bx bx-table"></i>
        <div data-i18n="Tables">Tables</div>
      </a>
    </li>
  </ul>
</aside>
<!-- / Menu -->