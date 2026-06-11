<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    //
    public function index()
    {
        $leaves =LeaveRequest::where('user_id', Auth::id())
        ->latest()
        ->get();
        return view('leaves.index', compact('leaves'));
    }
    public function create()
    {
        return view('leaves.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
        ]);
        LeaveRequest::create([
            'user_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
        ]);
        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully.');
    }

    public function allRequests()
    {
        $leaves = LeaveRequest::with('user')->get();
        return view('leaves.manage', compact('leaves'));
    }

    public function approve(LeaveRequest $leave)
    {
        $leave->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Leave request approved.');
    }

    public function reject(LeaveRequest $leave)
    {
        $leave->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Leave request rejected.');
    }
}

