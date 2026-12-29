<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Member::STATUSES)],
        ]);

        $search = trim($filters['search'] ?? '');
        $query = Member::query()->withCount('attendances')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    foreach (preg_split('/\s+/', $search) as $word) {
                        $query->where(function ($query) use ($word) {
                            $query->where('student_id', 'like', "%{$word}%")
                                ->orWhere('first_name', 'like', "%{$word}%")
                                ->orWhere('last_name', 'like', "%{$word}%")
                                ->orWhere('email', 'like', "%{$word}%");
                        });
                    }
                });
            });

        $members = $query->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => Member::count(),
            'active' => Member::where('status', 'Active')->count(),
            'inactive' => Member::where('status', 'Inactive')->count(),
        ];

        return view('modules.members.index', compact('members', 'summary'));
    }

    public function create(): View
    {
        abort_unless(request()->user()->isOfficer(), 403);

        return view('modules.members.create', ['member' => new Member(['status' => 'Active'])]);
    }

    public function store(MemberRequest $request): RedirectResponse
    {
        $member = Member::create($request->validated());

        return redirect()->route('members.show', $member)->with('success', 'Member added successfully.');
    }

    public function show(Member $member): View
    {
        $member->loadCount('attendances')
            ->load(['attendances' => fn ($query) => $query->with('event')->orderByDesc('attendance_date')->orderByDesc('id')->limit(5)]);

        return view('modules.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        abort_unless(request()->user()->isOfficer(), 403);

        return view('modules.members.edit', compact('member'));
    }

    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->validated());

        return redirect()->route('members.show', $member)->with('success', 'Member details updated successfully.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        Gate::authorize('delete-records');

        if ($member->attendances()->exists()) {
            return back()->with('error', 'This member has attendance records and cannot be deleted. Mark the member inactive instead.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}
