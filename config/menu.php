<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Danh sách menu phân quyền theo vai trò (Admin & Staff)
    |--------------------------------------------------------------------------
    | Sắp xếp theo thứ tự quy trình thực tế:
    | 1. Tổng quan (Dashboard)
    | 2. Nghiệp vụ hằng ngày (tiếp nhận, phiếu sửa chữa, hóa đơn, khách hàng, xe)
    | 3. Quản lý danh mục & kho (dịch vụ, phụ tùng, tồn kho)
    | 4. Quản lý nhân sự & cấu hình hệ thống
    |
    | Mỗi mục gồm:
    | - name: Tên hiển thị
    | - icon: Biểu tượng Bootstrap Icons
    | - route: Tên route hoặc URL
    | - roles: Mảng vai trò được phép thấy (admin, staff)
    | - section: Tiêu đề nhóm hiển thị
    | - enabled: true nếu chức năng đã kích hoạt / false để tự ẩn
    */

    'items' => [
        // =====================================================================
        // VAI TRÒ ADMIN (QUẢN TRỊ VIÊN)
        // =====================================================================

        // 1. Nhóm Tổng quan
        [
            'name' => 'Tổng quan',
            'icon' => 'bi-speedometer2',
            'route' => 'admin.dashboard',
            'roles' => ['admin'],
            'section' => 'Tổng quan',
            'enabled' => true,
        ],
        [
            'name' => 'Báo cáo thống kê',
            'icon' => 'bi-bar-chart-line',
            'route' => 'admin.reports.index',
            'roles' => ['admin'],
            'section' => 'Tổng quan',
            'enabled' => true,
        ],

        // 2. Nhóm Nghiệp vụ hằng ngày
        [
            'name' => 'Phiếu sửa chữa',
            'icon' => 'bi-clipboard2-pulse',
            'route' => 'admin.repair-orders.index',
            'roles' => ['admin'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Hóa đơn',
            'icon' => 'bi-receipt',
            'route' => 'admin.invoices.index',
            'roles' => ['admin'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Khách hàng',
            'icon' => 'bi-people',
            'route' => 'admin.customers.index',
            'roles' => ['admin'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Xe',
            'icon' => 'bi-car-front',
            'route' => 'admin.vehicles.index',
            'roles' => ['admin'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],

        // 3. Nhóm Quản lý Dịch vụ & Kho
        [
            'name' => 'Dịch vụ',
            'icon' => 'bi-wrench-adjustable',
            'route' => 'admin.services.index',
            'roles' => ['admin'],
            'section' => 'Dịch vụ & Kho',
            'enabled' => true,
        ],
        [
            'name' => 'Phụ tùng',
            'icon' => 'bi-gear-wide-connected',
            'route' => 'admin.parts.index',
            'roles' => ['admin'],
            'section' => 'Dịch vụ & Kho',
            'enabled' => true,
        ],
        [
            'name' => 'Kho',
            'icon' => 'bi-box-seam',
            'route' => 'admin.inventory.index',
            'roles' => ['admin'],
            'section' => 'Dịch vụ & Kho',
            'enabled' => true,
        ],

        // 4. Nhóm Quản lý & Hệ thống
        [
            'name' => 'Tài khoản nhân viên',
            'icon' => 'bi-person-badge',
            'route' => 'admin.staffs.index',
            'roles' => ['admin'],
            'section' => 'Quản lý & Cài đặt',
            'enabled' => true,
        ],
        [
            'name' => 'Tri thức AI',
            'icon' => 'bi-robot',
            'route' => 'admin.ai-knowledge.index',
            'roles' => ['admin'],
            'section' => 'Quản lý & Cài đặt',
            'enabled' => true,
        ],

        // =====================================================================
        // VAI TRÒ STAFF (NHÂN VIÊN TIẾP NHẬN / KỸ THUẬT)
        // =====================================================================

        // 1. Nhóm Tổng quan
        [
            'name' => 'Bàn làm việc',
            'icon' => 'bi-speedometer2',
            'route' => 'staff.dashboard',
            'roles' => ['staff'],
            'section' => 'Tổng quan',
            'enabled' => true,
        ],

        // 2. Nhóm Nghiệp vụ hằng ngày
        [
            'name' => 'Hàng chờ tiếp nhận',
            'icon' => 'bi-hourglass-split',
            'route' => 'staff.queue.index',
            'roles' => ['staff'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Tiếp nhận xe',
            'icon' => 'bi-plus-circle',
            'route' => 'staff.intake.create',
            'roles' => ['staff'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Phiếu của tôi',
            'icon' => 'bi-clipboard-check',
            'route' => 'staff.my-orders.index',
            'roles' => ['staff'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],
        [
            'name' => 'Hóa đơn và thanh toán',
            'icon' => 'bi-cash-coin',
            'route' => 'staff.invoices.index',
            'roles' => ['staff'],
            'section' => 'Nghiệp vụ hằng ngày',
            'enabled' => true,
        ],

        // 3. Nhóm Khách hàng & Xe
        [
            'name' => 'Khách hàng',
            'icon' => 'bi-people',
            'route' => 'staff.customers.index',
            'roles' => ['staff'],
            'section' => 'Khách hàng & Phương tiện',
            'enabled' => true,
        ],
        [
            'name' => 'Xe',
            'icon' => 'bi-car-front',
            'route' => 'staff.vehicles.index',
            'roles' => ['staff'],
            'section' => 'Khách hàng & Phương tiện',
            'enabled' => true,
        ],

        // 4. Nhóm Tra cứu danh mục
        [
            'name' => 'Dịch vụ và phụ tùng',
            'icon' => 'bi-tools',
            'route' => 'staff.services-parts.index',
            'roles' => ['staff'],
            'section' => 'Tra cứu danh mục',
            'enabled' => true,
        ],
    ],
];
