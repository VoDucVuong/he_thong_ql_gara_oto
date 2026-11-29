<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSymptomKnowledgeRequest;
use App\Http\Requests\Admin\UpdateSymptomKnowledgeRequest;
use App\Models\Service;
use App\Models\SymptomKnowledgeBase;
use App\Services\SymptomKnowledgeBaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SymptomKnowledgeController extends Controller
{
    public function __construct(
        protected SymptomKnowledgeBaseService $knowledgeService
    ) {}

    public function index(Request $request): View
    {
        $query = SymptomKnowledgeBase::with('services')->latest('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('symptom', 'LIKE', "%{$search}%")
                    ->orWhere('keywords', 'LIKE', "%{$search}%")
                    ->orWhere('possible_cause', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->paginate(15)->withQueryString();
        $categories = SymptomKnowledgeBaseService::CATEGORIES;
        $severities = SymptomKnowledgeBaseService::SEVERITIES;

        return view('admin.ai_knowledge.index', compact('items', 'categories', 'severities'));
    }

    public function create(): View
    {
        $categories = SymptomKnowledgeBaseService::CATEGORIES;
        $severities = SymptomKnowledgeBaseService::SEVERITIES;
        $services = Service::active()->orderBy('name')->get();

        return view('admin.ai_knowledge.create', compact('categories', 'severities', 'services'));
    }

    public function store(StoreSymptomKnowledgeRequest $request): RedirectResponse
    {
        $this->knowledgeService->create($request->validated());

        return redirect()->route('admin.ai-knowledge.index')
            ->with('success', 'Đã thêm bản ghi tri thức AI thành công.');
    }

    public function edit(SymptomKnowledgeBase $aiKnowledge): View
    {
        $aiKnowledge->load('services');
        $categories = SymptomKnowledgeBaseService::CATEGORIES;
        $severities = SymptomKnowledgeBaseService::SEVERITIES;
        $services = Service::active()->orderBy('name')->get();
        $selectedServiceIds = $aiKnowledge->services->pluck('id')->all();

        return view('admin.ai_knowledge.edit', compact(
            'aiKnowledge',
            'categories',
            'severities',
            'services',
            'selectedServiceIds'
        ));
    }

    public function update(UpdateSymptomKnowledgeRequest $request, SymptomKnowledgeBase $aiKnowledge): RedirectResponse
    {
        $this->knowledgeService->update($aiKnowledge, $request->validated());

        return redirect()->route('admin.ai-knowledge.index')
            ->with('success', 'Đã cập nhật bản ghi tri thức AI thành công.');
    }

    public function destroy(SymptomKnowledgeBase $aiKnowledge): RedirectResponse
    {
        $this->knowledgeService->delete($aiKnowledge);

        return redirect()->route('admin.ai-knowledge.index')
            ->with('success', 'Đã xóa bản ghi tri thức AI.');
    }
}
