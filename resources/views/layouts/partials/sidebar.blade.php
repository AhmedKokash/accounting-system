<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">

        {{-- إدارة --}}
        <p class="text-muted nav-heading mt-4 mb-1">
            <span>{{ __('Administration') }}</span>
        </p>
        <ul class="navbar-nav flex-fill w-100 mb-2">
        </ul>

        {{-- إعدادات المستخدم --}}
        <p class="text-muted nav-heading mt-4 mb-1">
            <span>{{ __('User Settings') }}</span>
        </p>
        <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('profile.edit') }}">
                    <i class="fe fe-user fe-16"></i>
                    <span class="ml-3 item-text">{{ __('Profile') }}</span>
                </a>
            </li>
        </ul>
        {{-- تم حذف رابط المستخدمين لأنه يعتمد على route غير معرف --}}
        <ul class="navbar-nav flex-fill w-100 mb-2">



        </ul>
        <p class="text-muted nav-heading mt-4 mb-1">
            <span>{{ __('Management') }}</span>
        </p>
        <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('accounts.index') }}">
                    <i class="fe fe-credit-card fe-16"></i>
                    <span class="ml-3 item-text">الحسابات</span>
                </a>
            </li>
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('currencies.index') }}">
                    <i class="fe fe-dollar-sign fe-16"></i>
                    <span class="ml-3 item-text">العملات</span>
                </a>
            </li>
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('categories.index') }}">
                    <i class="fe fe-list fe-16"></i>
                    <span class="ml-3 item-text">التصنيفات</span>
                </a>
            </li>
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('transactions.index') }}">
                    <i class="fe fe-repeat fe-16"></i>
                    <span class="ml-3 item-text">الحركات المالية</span>
                </a>
            </li>
            <li class="nav-item w-100">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <i class="fe fe-users fe-16"></i>
                    <span class="ml-3 item-text">المستخدمون</span>
                </a>
            </li>
        </ul>
        
        <ul class="navbar-nav flex-fill w-100 mb-2">

        </ul>

    </nav>
</aside>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const navLinks = document.querySelectorAll(".nav-link");

        navLinks.forEach(link => {
            link.addEventListener("click", function() {
                navLinks.forEach(l => l.classList.remove("active"));
                this.classList.add("active");
            });
        });
    });
</script>
