<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Danh sách menu phân quyền theo vai trò (Admin & Staff)
    |--------------------------------------------------------------------------
    | Mỗi mục gồm:
    | - name: Tên hiển thị
    | - icon: Biểu tượng Bootstrap Icons
    | - route: Tên route hoặc URL
    | - roles: Mảng vai trò được phép thấy (admin, staff)
    | - enabled: true nếu chức năng đã kích hoạt / false để tự ẩn
    */

    'items' => [
        // ================= ADMIN =================
        [
            'name' => 'Tổng quan',
            'icon' => 'bi-speedometer2',
            'route' => 'admin.dashboard',
            'roles' => ['admin'],
            'enabled' => true,
        ],
        [
            'name' => 'Khách hàng',
            'icon' => 'bi-people',
            'route' => 'admin.customers.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Xe',
            'icon' => 'bi-car-front',
            'route' => 'admin.vehicles.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Phiếu sửa chữa',
            'icon' => 'bi-clipboard2-pulse',
            'route' => 'admin.repair-orders.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Dịch vụ',
            'icon' => 'bi-wrench-adjustable',
            'route' => 'admin.services.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Phụ tùng',
            'icon' => 'bi-gear-wide-connected',
            'route' => 'admin.parts.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Kho',
            'icon' => 'bi-box-seam',
            'route' => 'admin.inventory.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Hóa đơn',
            'icon' => 'bi-receipt',
            'route' => 'admin.invoices.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Tri thức AI',
            'icon' => 'bi-robot',
            'route' => 'admin.ai-knowledge.index',
            'roles' => ['admin'],
            'enabled' => false,
        ],
        [
            'name' => 'Tài khoản nhân viên',
            'icon' => 'bi-person-badge',
            'route' => 'admin.staffs.index',
            'roles' => ['admin'],
            'enabled' => true,
        ],

        // ================= STAFF =================
        [
            'name' => 'Bàn làm việc',
            'icon' => 'bi-speedometer2',
            'route' => 'staff.dashboard',
            'roles' => ['staff'],
            'enabled' => true,
        ],
        [
            'name' => 'Hàng chờ tiếp nhận',
            'icon' => 'bi-hourglass-split',
            'route' => 'staff.queue.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Tiếp nhận xe',
            'icon' => 'bi-plus-circle',
            'route' => 'staff.intake.create',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Phiếu của tôi',
            'icon' => 'bi-clipboard-check',
            'route' => 'staff.my-orders.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Khách hàng',
            'icon' => 'bi-people',
            'route' => 'staff.customers.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Xe',
            'icon' => 'bi-car-front',
            'route' => 'staff.vehicles.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Dịch vụ và phụ tùng',
            'icon' => 'bi-tools',
            'route' => 'staff.services-parts.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
        [
            'name' => 'Hóa đơn và thanh toán',
            'icon' => 'bi-cash-coin',
            'route' => 'staff.invoices.index',
            'roles' => ['staff'],
            'enabled' => false,
        ],
    ],
];
