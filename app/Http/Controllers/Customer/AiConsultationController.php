<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ConsultAiRequest;
use App\Http\Requests\Customer\FeedbackAiConsultationRequest;
use App\Models\AiConsultation;
use App\Services\AiConsultationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AiConsultationController extends Controller
{
    public function __construct(
        protected AiConsultationService $aiService
    ) {}

    public function index(): View
    {
        $user = auth()->user();
        $customer = $user->customer;

        $vehicles = $customer
            ? $customer->vehicles()->orderBy('brand')->get()
            : collect();

        $consultations = $customer
            ? AiConsultation::with('vehicle')
                ->where('customer_id', $customer->id)
                ->latest('created_at')
                ->paginate(12)
                ->withQueryString()
            : collect();

        $isNewChat = request()->boolean('new');
        $activeConsultation = null;

        if (! $isNewChat && $customer) {
            if (request()->filled('consultation_id')) {
                $activeConsultation = AiConsultation::with('vehicle')
                    ->where('customer_id', $customer->id)
                    ->find((int) request('consultation_id'));
            } elseif ($consultations instanceof AbstractPaginator && $consultations->isNotEmpty()) {
                $activeConsultation = $consultations->first();
            }
        }

        return view('customer.ai.index', compact(
            'vehicles',
            'consultations',
            'activeConsultation',
            'isNewChat'
        ));
    }

    public function consult(ConsultAiRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (! $customer) {
            return back()->with('error', 'Không tìm thấy hồ sơ khách hàng.');
        }

        try {
            $consultation = $this->aiService->consult(
                $customer,
                $user,
                $request->validated('question'),
                $request->validated('vehicle_id') ? (int) $request->validated('vehicle_id') : null
            );

            return redirect()->route('customer.ai.index', ['consultation_id' => $consultation->id])
                ->with('success', ($consultation->ai_response['is_fallback'] ?? false)
                    ? 'Trợ lý AI tạm thời không khả dụng. Hệ thống đã hiển thị gợi ý từ cơ sở tri thức kỹ thuật.'
                    : 'Trợ lý AI đã phản hồi tư vấn cho bạn.');
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(AiConsultation $consultation): View
    {
        Gate::authorize('view', $consultation);
        $consultation->load('vehicle');

        return view('customer.ai.show', compact('consultation'));
    }

    public function feedback(FeedbackAiConsultationRequest $request, AiConsultation $consultation): RedirectResponse
    {
        Gate::authorize('feedback', $consultation);

        $customer = auth()->user()->customer;
        if (! $customer) {
            return back()->with('error', 'Không tìm thấy hồ sơ khách hàng.');
        }

        try {
            $this->aiService->submitFeedback(
                $consultation,
                $customer,
                $request->validated('feedback'),
                $request->validated('comment')
            );

            return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá cho lượt tư vấn AI.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
