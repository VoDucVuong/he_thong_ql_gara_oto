<?php

namespace App\Providers;

use App\AI\AIProviderInterface;
use App\AI\GeminiProvider;
use App\AI\OpenAIProvider;
use App\Models\Notification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AIProviderInterface::class, function () {
            $provider = strtolower((string) config('services.ai.provider', 'gemini'));
            $timeout = (int) config('services.ai.timeout', 10);

            if ($provider === 'openai') {
                return new OpenAIProvider(
                    apiKey: (string) config('services.openai.key', ''),
                    model: (string) config('services.openai.model', 'gpt-4o-mini'),
                    timeout: $timeout,
                );
            }

            return new GeminiProvider(
                apiKey: (string) config('services.gemini.key', ''),
                model: (string) config('services.gemini.model', 'gemini-4-hydrogen'),
                timeout: $timeout,
                fallbackModel: config('services.gemini.fallback_model', 'gemini-3-flash-preview'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.customer', function ($view) {
            $user = auth()->user();
            if ($user && $user->isCustomer()) {
                $unreadCount = Notification::where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->count();
                $recentNotifications = Notification::where('user_id', $user->id)
                    ->latest('created_at')
                    ->take(5)
                    ->get();

                $view->with([
                    'customerUnreadCount' => $unreadCount,
                    'customerRecentNotifications' => $recentNotifications,
                ]);
            }
        });
    }
}
