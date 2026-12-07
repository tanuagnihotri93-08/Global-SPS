<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(Enquiry::STATUSES)],
            'type' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:name,company,inquiry_type,status,created_at'],
            'direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $enquiries = Enquiry::query()
            ->search($filters['q'] ?? null)
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['type'] ?? null, fn ($query, string $type) => $query->where('inquiry_type', $type))
            ->orderBy($sort, $direction)
            ->paginate((int) ($filters['per_page'] ?? 10))
            ->withQueryString();
        $types = Enquiry::query()->select('inquiry_type')->distinct()->orderBy('inquiry_type')->pluck('inquiry_type');

        return view('admin.enquiries.index', compact('enquiries', 'filters', 'types'));
    }

    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', Rule::in(Enquiry::STATUSES)]]);
        $enquiry->update($validated);

        return back()->with('status', 'Inquiry status updated.');
    }
}
