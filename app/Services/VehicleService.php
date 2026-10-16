<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\VehicleOwnerHistory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VehicleService
{
    /**
     * Danh sách xe có phân trang + tìm kiếm + lọc theo tab đang dùng / đã xóa
     */
    public function getList(int $perPage = 15, ?string $search = null, string $tab = 'active'): LengthAwarePaginator
    {
        $query = $tab === 'trashed' ? Vehicle::onlyTrashed() : Vehicle::query();

        return $query->with('customer')
            ->when($search, function ($q) use ($search) {
                $normalized = Vehicle::normalizePlate($search);
                $q->where(function ($sub) use ($search, $normalized) {
                    if ($normalized !== '') {
                        $sub->where('license_plate', 'like', "%{$normalized}%");
                    }
                    $sub->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('vin', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Đếm số lượng xe theo từng tab
     */
    public function getCounts(?string $search = null): array
    {
        $filter = function ($query) use ($search) {
            $query->when($search, function ($q) use ($search) {
                $normalized = Vehicle::normalizePlate($search);
                $q->where(function ($sub) use ($search, $normalized) {
                    if ($normalized !== '') {
                        $sub->where('license_plate', 'like', "%{$normalized}%");
                    }
                    $sub->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('vin', 'like', "%{$search}%");
                });
            });
        };

        $activeQuery = Vehicle::query();
        $filter($activeQuery);

        $trashedQuery = Vehicle::onlyTrashed();
        $filter($trashedQuery);

        return [
            'active'  => $activeQuery->count(),
            'trashed' => $trashedQuery->count(),
        ];
    }

    /**
     * Danh sách xe chưa bị ẩn (cho staff)
     */
    public function getActiveList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Vehicle::with('customer')
            ->when($search, function ($q) use ($search) {
                $normalized = Vehicle::normalizePlate($search);
                $q->where(function ($sub) use ($search, $normalized) {
                    if ($normalized !== '') {
                        $sub->where('license_plate', 'like', "%{$normalized}%");
                    }
                    $sub->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('vin', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Tìm xe theo biển số (chuẩn hóa cả input lẫn DB)
     */
    public function findByPlate(string $plate): ?Vehicle
    {
        return Vehicle::findByPlate($plate);
    }

    /**
     * Tạo xe mới
     */
    public function create(array $data): Vehicle
    {
        // Biển số tạm nếu không có biển
        if (empty($data['license_plate'])) {
            $data['license_plate'] = $this->generateTempPlate();
        }

        return Vehicle::create($data);
    }

    /**
     * Cập nhật thông tin xe
     */
    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $vehicle->update($data);
        return $vehicle;
    }

    /**
     * Ẩn xe (soft delete) có kiểm tra phiếu sửa chữa chưa giao
     */
    public function hide(Vehicle $vehicle): void
    {
        if (Schema::hasTable('repair_orders') && $vehicle->repairOrders()->where('status', '!=', 'delivered')->exists()) {
            throw new \DomainException('Xe còn phiếu sửa chữa chưa hoàn tất.');
        }

        $vehicle->delete();
    }

    /**
     * Khôi phục xe đã ẩn có kiểm tra trùng biển số
     */
    public function restore(Vehicle $vehicle): void
    {
        $conflict = Vehicle::where('id', '!=', $vehicle->id)
            ->where('license_plate', $vehicle->license_plate)
            ->exists();

        if ($conflict) {
            throw new \DomainException("Biển số {$vehicle->license_plate} đã được sử dụng bởi xe khác. Vui lòng đổi biển số trước khi khôi phục.");
        }

        $vehicle->restore();
    }

    /**
     * Đổi chủ xe: cập nhật customer_id + ghi lịch sử trong DB transaction
     */
    public function transferOwner(Vehicle $vehicle, Customer $newCustomer, int $changedBy): Vehicle
    {
        return DB::transaction(function () use ($vehicle, $newCustomer, $changedBy) {
            $oldCustomerId = $vehicle->customer_id;

            $vehicle->update(['customer_id' => $newCustomer->id]);

            VehicleOwnerHistory::create([
                'vehicle_id'      => $vehicle->id,
                'old_customer_id' => $oldCustomerId,
                'new_customer_id' => $newCustomer->id,
                'changed_by'      => $changedBy,
                'created_at'      => now(),
            ]);

            return $vehicle->fresh();
        });
    }

    /**
     * Kiểm tra xe có phiếu sửa chữa không (để chặn sửa biển nếu đã có phiếu)
     */
    public function hasRepairOrders(Vehicle $vehicle): bool
    {
        if (!Schema::hasTable('repair_orders')) {
            return false;
        }

        return $vehicle->repairOrders()->exists();
    }

    /**
     * Sinh biển số tạm: CHUABIEN-001, CHUABIEN-002, ...
     */
    private function generateTempPlate(): string
    {
        $last = Vehicle::withTrashed()
            ->where('license_plate', 'like', 'CHUABIEN%')
            ->orderByDesc('id')
            ->value('license_plate');

        $nextNum = 1;
        if ($last && preg_match('/^CHUABIEN-?(\d+)$/', $last, $m)) {
            $nextNum = (int) $m[1] + 1;
        }

        return sprintf('CHUABIEN-%03d', $nextNum);
    }
}
