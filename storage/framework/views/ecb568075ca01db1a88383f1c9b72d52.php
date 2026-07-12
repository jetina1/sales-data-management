<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - <?php echo e(config('app.name')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary: #1e3a5f; --accent: #2563eb; }
        body { background: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar {
            width: var(--sidebar-width); min-height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, #0f2744 100%);
            position: fixed; left: 0; top: 0; z-index: 1000;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75); padding: .65rem 1.25rem;
            border-radius: .375rem; margin: .15rem .75rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active,
        .sidebar .nav-link.router-link-active {
            color: #fff; background: rgba(255,255,255,.12);
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 1rem 1.5rem; }
        .stat-card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat-card .icon { width: 48px; height: 48px; border-radius: .5rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php if(auth()->guard()->check()): ?>
    <?php $user = auth()->user(); ?>
    <nav class="sidebar" id="sidebar">
        <div class="p-3 border-bottom border-secondary border-opacity-25">
            <h5 class="text-white mb-0"><i class="bi bi-geo-alt-fill me-2"></i>Arcane</h5>
            <small class="text-white-50">Merchant Registration</small>
        </div>
        <ul class="nav flex-column py-3">
            <?php if($user->isFieldCollector()): ?>
            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.register') ? 'active' : ''); ?>" href="<?php echo e(route('sales.register')); ?>">
                    <i class="bi bi-person-plus me-2"></i> Register Agent / Merchant
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.registrations.*') ? 'active' : ''); ?>" href="<?php echo e(route('sales.registrations.index')); ?>">
                    <i class="bi bi-journal-check me-2"></i> My Registrations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('entry-queue.index') ? 'active' : ''); ?>" href="<?php echo e(route('entry-queue.index')); ?>">
                    <i class="bi bi-inbox me-2"></i> Data Entry Status
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.registrations.drafts') ? 'active' : ''); ?>" href="<?php echo e(route('sales.registrations.drafts')); ?>">
                    <i class="bi bi-file-earmark-text me-2"></i> My Drafts
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('merchants.index', 'merchants.show') ? 'active' : ''); ?>" href="<?php echo e(route('merchants.index')); ?>">
                    <i class="bi bi-building me-2"></i> My Merchants
                </a>
            </li>
            <?php elseif($user->isAreaScopedManager()): ?>
            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\User::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('employees.sales.*') ? 'active' : ''); ?>" href="<?php echo e(route('employees.sales.create')); ?>">
                    <i class="bi bi-person-plus me-2"></i> Register Staff
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\User::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('employees.index', 'employees.show', 'employees.edit') ? 'active' : ''); ?>" href="<?php echo e(route('employees.index')); ?>">
                    <i class="bi bi-people me-2"></i> Sales Team
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\SalesRegistration::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.registrations.*') ? 'active' : ''); ?>" href="<?php echo e(route('sales.registrations.index')); ?>">
                    <i class="bi bi-journal-check me-2"></i> Registered Agent
                </a>
            </li>
            <?php endif; ?>
            <?php elseif($user->isDataEntryOfficer()): ?>
            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('entry-queue.*') && !request()->routeIs('operators.*') ? 'active' : ''); ?>" href="<?php echo e(route('entry-queue.index')); ?>">
                    <i class="bi bi-keyboard me-2"></i> Data Entry Queue
                </a>
            </li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\SalesRegistration::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.register', 'sales.registrations.drafts') ? 'active' : ''); ?>" href="<?php echo e(route('sales.register')); ?>">
                    <i class="bi bi-person-plus me-2"></i> Register Agent / Merchant
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manageOperators', App\Models\SalesRegistration::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('operators.*') ? 'active' : ''); ?>" href="<?php echo e(route('operators.index')); ?>">
                    <i class="bi bi-person-badge me-2"></i> Operator Setup
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export-reports')): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <?php endif; ?>
            <?php else: ?>
            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('entry-queue.index', 'entry-queue.tracking') ? 'active' : ''); ?>" href="<?php echo e(route('entry-queue.index')); ?>">
                    <i class="bi bi-diagram-3 me-2"></i> Workflow Overview
                </a>
            </li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('distribute', App\Models\DataEntryQueueItem::class)): ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center justify-content-between gap-2 <?php echo e(request()->routeIs('entry-queue.distribute') ? 'active' : ''); ?>" href="<?php echo e(route('entry-queue.distribute')); ?>">
                    <span><i class="bi bi-shuffle me-2"></i> Distribute Queue</span>
                    <?php if(($unassignedQueueCount ?? 0) > 0): ?>
                    <span class="badge rounded-pill bg-warning text-dark"><?php echo e($unassignedQueueCount); ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('entry-queue.invalid') ? 'active' : ''); ?>" href="<?php echo e(route('entry-queue.invalid')); ?>">
                    <i class="bi bi-exclamation-octagon me-2"></i> Invalid Registrations
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manageOperators', App\Models\SalesRegistration::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('operators.*') ? 'active' : ''); ?>" href="<?php echo e(route('operators.index')); ?>">
                    <i class="bi bi-person-badge me-2"></i> Operator Setup
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\User::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('employees.sales.*') ? 'active' : ''); ?>" href="<?php echo e(route('employees.sales.create')); ?>">
                    <i class="bi bi-person-plus me-2"></i> Register Staff
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\User::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('employees.index', 'employees.show', 'employees.edit') ? 'active' : ''); ?>" href="<?php echo e(route('employees.index')); ?>">
                    <i class="bi bi-people me-2"></i> Employees
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\SalesRegistration::class)): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('sales.registrations.*') ? 'active' : ''); ?>" href="<?php echo e(route('sales.registrations.index')); ?>">
                    <i class="bi bi-journal-check me-2"></i> Registered Agent
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('merchants.index', 'merchants.show', 'merchants.create', 'merchants.edit') ? 'active' : ''); ?>" href="<?php echo e(route('merchants.index')); ?>">
                    <i class="bi bi-building me-2"></i> Merchants
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('merchants.review') ? 'active' : ''); ?>" href="<?php echo e(route('merchants.review')); ?>">
                    <i class="bi bi-check2-circle me-2"></i> Merchant Review
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('records.*') ? 'active' : ''); ?>" href="<?php echo e(route('records.index')); ?>">
                    <i class="bi bi-clipboard-data me-2"></i> Field Records
                </a>
            </li>
            <?php if($user->isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('records.verification') ? 'active' : ''); ?>" href="<?php echo e(route('records.verification')); ?>">
                    <i class="bi bi-check2-square me-2"></i> Verification
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('tasks.*') ? 'active' : ''); ?>" href="<?php echo e(route('tasks.index')); ?>">
                    <i class="bi bi-list-task me-2"></i> Tasks
                </a>
            </li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bulk-import')): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('imports.*') ? 'active' : ''); ?>" href="<?php echo e(route('imports.index')); ?>">
                    <i class="bi bi-upload me-2"></i> Bulk Import
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export-reports')): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view-audit-logs')): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('audit-logs.*') ? 'active' : ''); ?>" href="<?php echo e(route('audit-logs.index')); ?>">
                    <i class="bi bi-journal-text me-2"></i> Audit Logs
                </a>
            </li>
            <?php endif; ?>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <?php if (! ($user->isFieldCollector() || $user->isDataEntryOfficer() || $user->isAreaScopedManager())): ?>
                <form action="<?php echo e(route('search')); ?>" class="d-none d-md-flex">
                    <div class="input-group input-group-sm" style="width:280px">
                        <input type="text" name="q" class="form-control" placeholder="Global search..." value="<?php echo e(request('q')); ?>">
                        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo e(route('notifications.index')); ?>" class="text-secondary position-relative">
                    <i class="bi bi-bell fs-5"></i>
                    <?php if(auth()->user()->unreadNotifications->count()): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">
                        <?php echo e(auth()->user()->unreadNotifications->count()); ?>

                    </span>
                    <?php endif; ?>
                </a>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <?php echo e(auth()->user()->name); ?>

                        <span class="badge bg-secondary ms-1"><?php echo e(auth()->user()->role->label()); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.show')); ?>">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="p-4">
            <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if(session('warning')): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('warning')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            <?php if($shortCodeQuotaWarning ?? null): ?>
            <div class="alert alert-warning alert-dismissible fade show py-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e($shortCodeQuotaWarning); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
    <?php else: ?>
        <?php echo $__env->yieldContent('content'); ?>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/geography.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/layouts/app.blade.php ENDPATH**/ ?>