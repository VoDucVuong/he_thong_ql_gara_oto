<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    /**
     * Xử lý đăng nhập và kiểm tra tài khoản khóa
     */
    public function attemptLogin(string $email, string $password, bool $remember = false): array
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'message' => 'Email hoặc mật khẩu không chính xác.',
            ];
        }

        if ($user->status === 'locked') {
            return [
                'success' => false,
                'message' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.',
            ];
        }

        Auth::login($user, $remember);
        request()->session()->regenerate();

        return [
            'success' => true,
            'user' => $user,
        ];
    }

    /**
     * Lấy route trang chủ phù hợp với vai trò người dùng
     */
    public function getRedirectRouteForUser(User $user): string
    {
        return match ($user->role) {
            'admin' => 'admin.dashboard',
            'staff' => 'staff.dashboard',
            default => 'customer.dashboard',
        };
    }

    /**
     * Đăng ký tài khoản khách hàng mới và liên kết hồ sơ khách hàng cũ nếu trùng số điện thoại
     */
    public function registerCustomer(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. Tạo user với vai trò customer
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'customer',
                'status' => 'active',
            ]);

            // 2. Tìm khách hàng cũ chưa liên kết tài khoản theo số điện thoại
            $existingCustomer = Customer::where('phone', $data['phone'])
                ->whereNull('user_id')
                ->first();

            if ($existingCustomer) {
                // Nối hồ sơ cũ vào tài khoản mới
                $existingCustomer->update([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'address' => $data['address'] ?? $existingCustomer->address,
                ]);
            } else {
                // Tạo mới hồ sơ khách hàng với mã tự sinh
                $code = $this->codeGenerator->generateCustomerCode();

                Customer::create([
                    'code' => $code,
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'] ?? null,
                ]);
            }

            return $user;
        });
    }

    /**
     * Đổi mật khẩu người dùng
     */
    public function changePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }

    /**
     * Xử lý đăng xuất
     */
    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
