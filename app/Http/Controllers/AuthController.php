<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Giao diện đăng nhập
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->authService->getRedirectRouteForUser(Auth::user()));
        }

        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $result = $this->authService->attemptLogin(
            $request->input('email'),
            $request->input('password'),
            $request->boolean('remember')
        );

        if (!$result['success']) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', $result['message']);
        }

        $user = $result['user'];
        $redirectRoute = $this->authService->getRedirectRouteForUser($user);

        return redirect()->intended(route($redirectRoute))
            ->with('success', 'Đăng nhập thành công! Chào mừng ' . $user->name . '.');
    }

    /**
     * Giao diện đăng ký khách hàng
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->authService->getRedirectRouteForUser(Auth::user()));
        }

        return view('auth.register');
    }

    /**
     * Xử lý đăng ký khách hàng
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->registerCustomer($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Đăng ký tài khoản thành công! Hồ sơ khách hàng đã được đồng bộ.');
    }

    /**
     * Giao diện đổi mật khẩu
     */
    public function showChangePasswordForm(): View
    {
        return view('auth.change-password');
    }

    /**
     * Xử lý đổi mật khẩu
     */
    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $this->authService->changePassword($request->user(), $request->input('password'));

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    /**
     * Xử lý đăng xuất
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất khỏi hệ thống.');
    }
}
