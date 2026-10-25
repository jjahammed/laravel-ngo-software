<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Member;
use App\Models\Ngo\MemberDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends NgoBaseController
{
    public function index(Request $request)
    {
        $documents = MemberDocument::with(['member', 'branch'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->document_type, fn($q) => $q->where('document_type', $request->document_type))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('document_number', 'like', "%$s%")
                    ->orWhereHas('member', fn($q3) => $q3->where('name', 'like', "%$s%")
                        ->orWhere('account_number', 'like', "%$s%"))
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();

        return view('ngo.documents.index', compact('documents', 'branches'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->with('branch')->orderBy('name')->get();
        $branches = $this->branches();

        return view('ngo.documents.form', [
            'document' => new MemberDocument(),
            'members' => $members,
            'branches' => $branches,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->documentRules());

        $member = Member::findOrFail($validated['member_id']);
        $validated['document_number'] = MemberDocument::generateNumber();
        $validated['branch_id'] = $validated['branch_id'] ?? $member->branch_id;

        if ($request->hasFile('file_path')) {
            $validated['file_path'] = $request->file('file_path')->store('member_documents', 'public');
        }

        $document = MemberDocument::create($validated);
        $this->audit('create', 'Document', "Document {$document->document_number} for member {$member->account_number}");

        return $this->success('Document registered.', redirect()->route('ngo.documents.show', $document));
    }

    public function show(MemberDocument $document)
    {
        $document->load(['member', 'branch']);

        return view('ngo.documents.show', compact('document'));
    }

    public function updateStatus(Request $request, MemberDocument $document)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,verified,rejected,archived,returned,transferred',
            'verified_date' => 'nullable|date',
            'courier_ref' => 'nullable|string|max:100',
            'remarks' => 'nullable|string',
        ]);

        if ($validated['status'] === 'verified') {
            $validated['verified_by'] = auth('admin')->id();
            $validated['verified_date'] = $validated['verified_date'] ?? today()->toDateString();
        }

        $document->update($validated);
        $this->audit('status', 'Document', "Document {$document->document_number} → {$validated['status']}");

        return $this->success('Document status updated.');
    }

    private function documentRules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'branch_id' => 'nullable|exists:branches,id',
            'document_type' => 'required|string|max:100',
            'file_path' => 'nullable|file|max:10240',
            'status' => 'nullable|in:pending,verified,rejected,archived,returned,transferred',
            'courier_ref' => 'nullable|string|max:100',
            'remarks' => 'nullable|string',
        ];
    }
}
