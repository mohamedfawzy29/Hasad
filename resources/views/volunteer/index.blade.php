@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Volunteer Portal</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="glass-card" style="text-align: center; padding: 2rem;">
        <h3 style="color: var(--accent-emerald); font-size: 1.2rem;">Total Hours Worked</h3>
        <div style="font-size: 3.5rem; font-weight: 800; margin: 1rem 0; color: white;">{{ $volunteer->hoursWorked }}</div>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Garden Contribution</p>
    </div>
    <div class="glass-card" style="text-align: center; padding: 2rem; border-left: 4px solid #3b82f6;">
        <h3 style="color: #60a5fa; font-size: 1.2rem;">Wallet Balance</h3>
        <div style="font-size: 3.5rem; font-weight: 800; margin: 1rem 0; color: white;">${{ number_format($volunteer->member->cash_balance, 2) }}</div>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Available Funds</p>
    </div>
</div>

<div class="glass-card" style="margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1.5rem; color: #fbbf24; display: flex; align-items: center; gap: 0.5rem;">
        <span>🕒</span> Pending Assignments
    </h3>
    <div class="table-responsive">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th style="padding: 1rem;">Date & Time</th>
                    <th style="padding: 1rem;">Assigned Tasks</th>
                    <th style="padding: 1rem;">Hours</th>
                    <th style="padding: 1rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $shift)
                <tr>
                    <td style="padding: 1.5rem 1rem;">
                        <div style="font-weight: 700; font-size: 1.1rem; color: white;">{{ \Carbon\Carbon::parse($shift->date)->format('M d, Y') }}</div>
                        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.25rem;">{{ $shift->startTime }} - {{ $shift->endTime }}</div>
                    </td>
                    <td style="padding: 1.5rem 1rem;">
                        @if($shift->tasks)
                            <div class="flex flex-wrap gap-2">
                                @foreach($shift->tasks as $t)
                                    <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; font-size: 0.8rem; padding: 0.35rem 0.7rem; border: 1px solid rgba(59, 130, 246, 0.2);">{{ $t }}</span>
                                @endforeach
                            </div>
                        @else
                            <span style="color: var(--text-secondary); font-style: italic;">General Assistance</span>
                        @endif
                    </td>
                    <td style="padding: 1.5rem 1rem;">
                        <span class="badge badge-info" style="font-size: 0.95rem; padding: 0.5rem 1rem; font-weight: 700;">{{ $shift->hours }}h</span>
                    </td>
                    <td style="padding: 1.5rem 1rem;">
                        <button onclick="openReportModal({{ $shift->id }}, '{{ addslashes($shift->date) }}', '{{ $shift->hours }}')" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.9rem; font-weight: 700; border-radius: 8px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                            Finish & Report
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 3rem;">All clear! No pending shifts at the moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Completed Shifts History --}}
<div class="glass-card" style="opacity: 0.85;">
    <h3 style="margin-bottom: 1.5rem; color: var(--accent-emerald); display: flex; align-items: center; gap: 0.5rem;">
        <span>✅</span> Achievement History
    </h3>
    <div class="table-responsive">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th style="padding: 1rem;">Date</th>
                    <th style="padding: 1rem;">Duration</th>
                    <th style="padding: 1rem;">Tasks Completed</th>
                    <th style="padding: 1rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($completedShifts as $shift)
                <tr>
                    <td style="padding: 1rem; color: white; font-weight: 600;">{{ \Carbon\Carbon::parse($shift->date)->format('M d, Y') }}</td>
                    <td style="padding: 1rem; color: var(--text-secondary);">{{ $shift->hours }} hours logged</td>
                    <td style="padding: 1rem;">
                        <span style="font-size: 0.85rem; color: var(--text-secondary);">
                            {{ $shift->tasks ? count($shift->tasks) . ' tasks finished' : 'Assistance provided' }}
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <span class="badge badge-success" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.2);">✅ Completed</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 2rem;">Your history is empty. Complete your first shift to see it here!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Shift Report Modal -->
<div id="reportModal" style="display: none; position: fixed; inset: 0; z-index: 1000; background: rgba(0,0,0,0.7); display: none; align-items: center; justify-content: center;">
    <div class="glass-card" style="min-width: 520px; max-width: 600px; padding: 2rem; border-top: 4px solid var(--accent-emerald); box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
        <h3 style="color: var(--accent-emerald); margin-bottom: 0.5rem;">📋 Submit Shift Report</h3>
        <p id="reportModalSubtitle" style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem;"></p>

        <form id="reportForm" action="{{ route('volunteer.complete_shift', 0) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Report Summary <span style="color: #ef4444;">*</span></label>
                <textarea name="report_description" class="form-control" rows="5"
                    placeholder="Describe what you did during this shift, any issues encountered, and overall status..."
                    required style="resize: vertical;"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Overall Shift Status</label>
                <select name="report_status" class="form-control">
                    <option value="All tasks completed">✅ All tasks completed</option>
                    <option value="Partially completed">⚠️ Partially completed</option>
                    <option value="Issues encountered">🔴 Issues encountered</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button type="button" class="btn btn-secondary" onclick="closeReportModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Report & Finish Shift</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReportModal(shiftId, date, hours) {
    document.getElementById('reportModalSubtitle').innerText =
        `Shift on ${date} — ${hours} hours. Please write a report before finishing.`;
    document.getElementById('reportForm').action = `/volunteer/shifts/${shiftId}/complete`;
    document.getElementById('reportForm').querySelector('textarea').value = '';
    document.getElementById('reportModal').style.display = 'flex';
}

function closeReportModal() {
    document.getElementById('reportModal').style.display = 'none';
}
</script>
@endsection
