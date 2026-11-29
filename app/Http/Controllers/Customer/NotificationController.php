<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\NotificationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(): View
    {
        $user = auth()->user();

        $notifications = Notification::where('user_id', $user->id)
            ->latest('created_at')
            ->paginate(15);

        $unreadCount = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return view('customer.notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(Notification $notification): RedirectResponse
    {
        Gate::authorize('update', $notification);

        try {
            $this->notificationService->markAsRead($notification, auth()->user());

            return back()->with('success', 'Đã đánh dấu thông báo là đã đọc.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function markAllAsRead(): RedirectResponse
    {
        $count = $this->notificationService->markAllAsRead(auth()->user());

        return back()->with('success', $count > 0
            ? "Đã đánh dấu {$count} thông báo là đã đọc."
            : 'Tất cả thông báo đều đã được đọc.');
    }
}
