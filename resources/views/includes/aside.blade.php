<aside class="app-sidebar sticky" id="sidebar">
    <div class="main-sidebar-header">
        <a href="{{ route('dashboardController.main') }}" class="header-logo">
            <img src="{{ asset('assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo">
            <img src="{{ asset('assets/images/brand-logos/toggle-logo.png') }}" alt="logo" class="toggle-logo">
            <img src="{{ asset('assets/images/brand-logos/desktop-dark.png') }}" alt="logo" class="desktop-dark">
            <img src="{{ asset('assets/images/brand-logos/toggle-dark.png') }}" alt="logo" class="toggle-dark">
            <img src="{{ asset('assets/images/brand-logos/desktop-white.png') }}" alt="logo" class="desktop-white">
            <img src="{{ asset('assets/images/brand-logos/toggle-white.png') }}" alt="logo" class="toggle-white">
        </a>
    </div>

    <div class="main-sidebar" id="sidebar-scroll">
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>

            @php
                $currentUser = auth()->user();
                $canManagePatients = $currentUser?->hasPermission('patients.manage');
                $canManageDoctors = $currentUser?->hasPermission('doctors.manage');
                $canManageAppointments = $currentUser?->hasPermission('appointments.manage');
                $canManageVisits = $currentUser?->hasPermission('visits.manage');
                $canManagePrescriptions = $currentUser?->hasPermission('prescriptions.manage');
                $canManageMedicalOrders = $currentUser?->hasPermission('medical_orders.manage');
                $canManagePharmacy = $currentUser?->hasPermission('pharmacy.manage');
                $canManageInsurance = $currentUser?->hasPermission('insurance.manage');
                $canManageInvoices = $currentUser?->hasPermission('invoices.manage');
                $canManagePayrolls = $currentUser?->hasPermission('payrolls.manage');
                $canViewReports = $currentUser?->hasPermission('reports.view');
                $canViewAuditLogs = $currentUser?->hasPermission('audit_logs.view');
                $canManageUsers = $currentUser?->hasPermission('users.manage');
                $canManageRoles = $currentUser?->hasPermission('roles.manage');
                $canManageSettings = $currentUser?->hasPermission('settings.manage');
            @endphp

            <ul class="main-menu">
                <li class="slide">
                    <a href="{{ route('dashboardController.main') }}" class="side-menu__item {{ request()->routeIs('dashboardController.main') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 side-menu__icon"></i>
                        <span class="side-menu__label">لوحة القيادة</span>
                    </a>
                </li>

                @if ($canManagePatients)
                    <li class="slide has-sub {{ request()->routeIs('patients.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                            <i class="bi bi-person-vcard side-menu__icon"></i>
                            <span class="side-menu__label">المرضى</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            <li class="slide"><a href="{{ route('patients.index') }}" class="side-menu__item {{ request()->routeIs('patients.index') ? 'active' : '' }}">قائمة المرضى</a></li>
                            <li class="slide"><a href="{{ route('patients.create') }}" class="side-menu__item {{ request()->routeIs('patients.create') ? 'active' : '' }}">إضافة مريض</a></li>
                        </ul>
                    </li>
                @endif

                @if ($canManageDoctors)
                    <li class="slide has-sub {{ request()->routeIs('doctors.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                            <i class="bi bi-heart-pulse side-menu__icon"></i>
                            <span class="side-menu__label">الأطباء</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            <li class="slide"><a href="{{ route('doctors.index') }}" class="side-menu__item {{ request()->routeIs('doctors.index') ? 'active' : '' }}">قائمة الأطباء</a></li>
                            <li class="slide"><a href="{{ route('doctors.create') }}" class="side-menu__item {{ request()->routeIs('doctors.create') ? 'active' : '' }}">إضافة طبيب</a></li>
                        </ul>
                    </li>
                @endif

                @if ($canManageAppointments || $canManageVisits || $canManagePrescriptions || $canManageMedicalOrders)
                    <li class="slide has-sub {{ request()->routeIs('appointments.*') || request()->routeIs('visits.*') || request()->routeIs('prescriptions.*') || request()->routeIs('medical-orders.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('appointments.*') || request()->routeIs('visits.*') || request()->routeIs('prescriptions.*') || request()->routeIs('medical-orders.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-check side-menu__icon"></i>
                            <span class="side-menu__label">التشغيل الطبي</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            @if ($canManageAppointments)
                                <li class="slide"><a href="{{ route('appointments.index') }}" class="side-menu__item {{ request()->routeIs('appointments.*') ? 'active' : '' }}">المواعيد</a></li>
                            @endif
                            @if ($canManageVisits)
                                <li class="slide"><a href="{{ route('visits.index') }}" class="side-menu__item {{ request()->routeIs('visits.*') ? 'active' : '' }}">الزيارات الطبية</a></li>
                            @endif
                            @if ($canManagePrescriptions)
                                <li class="slide"><a href="{{ route('prescriptions.index') }}" class="side-menu__item {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}">الوصفات الطبية</a></li>
                            @endif
                            @if ($canManageMedicalOrders)
                                <li class="slide"><a href="{{ route('medical-orders.index') }}" class="side-menu__item {{ request()->routeIs('medical-orders.*') ? 'active' : '' }}">المختبر والأشعة</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if ($canManagePharmacy)
                    <li class="slide">
                        <a href="{{ route('pharmacy.index') }}" class="side-menu__item {{ request()->routeIs('pharmacy.*') ? 'active' : '' }}">
                            <i class="bi bi-capsule side-menu__icon"></i>
                            <span class="side-menu__label">الصيدلية والمخزون</span>
                        </a>
                    </li>
                @endif

                @if ($canManageInvoices || $canManagePayrolls || $canManageInsurance)
                    <li class="slide has-sub {{ request()->routeIs('invoices.*') || request()->routeIs('payrolls.*') || request()->routeIs('insurance.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('invoices.*') || request()->routeIs('payrolls.*') || request()->routeIs('insurance.*') ? 'active' : '' }}">
                            <i class="bi bi-receipt side-menu__icon"></i>
                            <span class="side-menu__label">المالية</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            @if ($canManageInvoices)
                                <li class="slide"><a href="{{ route('invoices.index') }}" class="side-menu__item {{ request()->routeIs('invoices.index') ? 'active' : '' }}">قائمة الفواتير</a></li>
                                <li class="slide"><a href="{{ route('invoices.create') }}" class="side-menu__item {{ request()->routeIs('invoices.create') ? 'active' : '' }}">فاتورة جديدة</a></li>
                            @endif
                            @if ($canManagePayrolls)
                                <li class="slide"><a href="{{ route('payrolls.index') }}" class="side-menu__item {{ request()->routeIs('payrolls.*') ? 'active' : '' }}">رواتب الموظفين</a></li>
                            @endif
                            @if ($canManageInsurance)
                                <li class="slide"><a href="{{ route('insurance.index') }}" class="side-menu__item {{ request()->routeIs('insurance.*') ? 'active' : '' }}">التأمين الطبي</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if ($canViewReports)
                    <li class="slide">
                        <a href="{{ route('reports.index') }}" class="side-menu__item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart side-menu__icon"></i>
                            <span class="side-menu__label">التقارير</span>
                        </a>
                    </li>
                @endif

                @if ($canViewAuditLogs)
                    <li class="slide">
                        <a href="{{ route('audit-logs.index') }}" class="side-menu__item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history side-menu__icon"></i>
                            <span class="side-menu__label">سجل العمليات</span>
                        </a>
                    </li>
                @endif

                @if ($canManageUsers || $canManageRoles)
                    <li class="slide has-sub {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'active' : '' }}">
                            <i class="bi bi-people side-menu__icon"></i>
                            <span class="side-menu__label">المستخدمين</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            @if ($canManageUsers)
                                <li class="slide"><a href="{{ route('users.index') }}" class="side-menu__item {{ request()->routeIs('users.index') ? 'active' : '' }}">الرئيسية</a></li>
                                <li class="slide"><a href="{{ route('users.create') }}" class="side-menu__item {{ request()->routeIs('users.create') ? 'active' : '' }}">إضافة مستخدم</a></li>
                            @endif
                            @if ($canManageRoles)
                                <li class="slide"><a href="{{ route('roles.index') }}" class="side-menu__item {{ request()->routeIs('roles.*') ? 'active' : '' }}">الأدوار والصلاحيات</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if ($canManageSettings)
                    <li class="slide has-sub {{ request()->routeIs('branches.*') || request()->routeIs('sections.*') ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="side-menu__item {{ request()->routeIs('branches.*') || request()->routeIs('sections.*') ? 'active' : '' }}">
                            <i class="bi bi-gear side-menu__icon"></i>
                            <span class="side-menu__label">الإعدادات</span>
                            <i class="fe fe-chevron-right side-menu__angle"></i>
                        </a>
                        <ul class="slide-menu child1">
                            <li class="slide"><a href="{{ route('branches.index') }}" class="side-menu__item {{ request()->routeIs('branches.*') ? 'active' : '' }}">الفروع</a></li>
                            <li class="slide"><a href="{{ route('sections.index') }}" class="side-menu__item {{ request()->routeIs('sections.*') ? 'active' : '' }}">الأقسام</a></li>
                        </ul>
                    </li>
                @endif
            </ul>

            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
    </div>
</aside>
