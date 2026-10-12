<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\VehicleOwnerHistory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class VehicleService
{
    /**
     * Danh sách xe có phân trang + tìm kiếm
     */
    public function getList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Vehicle::withTrashed()
            ->with('customer')
            ->when($search, fn($q) => $q->where('license_plate', 'like', '%' . Vehicle::normalizePlate($search) . '%')
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('model', 'like', "%{$search}%")
                ->orWhere('vin', 'like', "%{$search}%"))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Danh sách xe chưa bị ẩn (cho staff)
     */
    public function getActiveList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Vehicle::with('customer')
            ->when($search, fn($q) => $q->where('license_plate', 'like', '%' . Vehicle::normalizePlate($search) . '%')
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('model', 'like', "%{$search}%")
                ->orWhere('vin', 'like', "%{$search}%"))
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
     * Ẩn xe (soft delete)
     */
    public function hide(Vehicle $vehicle): void
    {
        $vehicle->delete();
    }

    /**
     * Khôi phục xe đã ẩn
     */
    public function restore(Vehicle $vehicle): void
    {
        $vehicle->restore();
    }

    /**
     * Đổi chủ xe: cập nhật customer_id + ghi lịch sử
     */
    public function transferOwner(Vehicle $vehicle, Customer $newCustomer, int $changedBy): Vehicle
    {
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
    }

    /**
     * Kiểm tra xe có phiếu sửa chữa không (để chặn xóa/sửa biển)
     */
    public function hasRepairOrders(Vehicle $vehicle): bool
    {
        return $vehicle->repairOrders()->exists();
    }

    /**
     * Sinh biển số tạm: CHUABIEN-001, CHUABIEN-002, ...
     */
    private function generateTempPlate(): string
    {
        $last = Vehicle::withTrashed()
            ->where('license_plate', 'like', 'CHUABIEN-%')
            ->orderByDesc('id')
            ->value('license_plate');

        $nextNum = 1;
        if ($last && preg_match('/^CHUABIEN-(\d+)$/', $last, $m)) {
            $nextNum = (int) $m[1] + 1;
        }

        return sprintf('CHUABIEN-%03d', $nextNum);
    }
}
