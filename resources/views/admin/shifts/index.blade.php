@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Shift & Task Management</h1>
    <div class="flex gap-2">
        <button onclick="document.getElementById('addTaskModal').style.display='flex'" class="btn btn-secondary">
            + Quick Task
        </button>
        <button onclick="document.getElementById('addShiftModal').style.display='flex'" class="btn btn-primary">
            Schedule New Shift
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Shifts List --}}
    <div class="lg:col-span-2">
        <div class="glass-card">
            <h3 style="color: var(--accent-emerald); margin-bottom: 1.5rem;">Scheduled Shifts</h3>
            <div class="table-responsive" style="overflow-x: auto;">
                <table style="table-layout: fixed; width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 130px; padding: 1rem;">Date</th>
                            <th style="width: 250px; padding: 1rem;">Time & Hours</th>
                            <th style="width: 180px; padding: 1rem;">Volunteers</th>
                            <th style="width: 180px; padding: 1rem;">Tasks</th>
                            <th style="padding: 1rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shifts as $shift)
                        <tr>
                            <td style="font-size: 1rem; font-weight: 600; padding: 1.25rem 1rem;">{{ \Carbon\Carbon::parse($shift->date)->format('M d, Y') }}</td>
                            <td style="padding: 1.25rem 1rem;">
                                <div class="flex items-center gap-2">
                                    <span class="badge badge-info" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">{{ $shift->hours }}h</span>
                                    <div style="font-size: 1rem; color: white; font-weight: 600; background: rgba(255,255,255,0.05); padding: 0.4rem 0.8rem; border-radius: 8px;">
                                        {{ $shift->startTime }} - {{ $shift->endTime }}
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 1.25rem 1rem;">
                                <div style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    @if($shift->volunteers)
                                        @foreach($shift->volunteers as $v)
                                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald); font-size: 0.8rem; padding: 0.3rem 0.6rem; margin-bottom: 0.2rem;">{{ $v }}</span>
                                        @endforeach
                                    @else
                                        <span style="color: var(--text-secondary);">—</span>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 1.25rem 1rem;">
                                <div style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    @if($shift->tasks)
                                        @foreach($shift->tasks as $t)
                                            <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; font-size: 0.8rem; padding: 0.3rem 0.6rem; margin-bottom: 0.2rem;">{{ $t }}</span>
                                        @endforeach
                                    @else
                                        <span style="color: var(--text-secondary);">—</span>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 1.25rem 1rem;">
                                <div class="flex gap-4">
                                    <button onclick="showShiftDetails({{ json_encode($shift) }})" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.9rem; font-weight: 600;">Details</button>
                                    <form action="{{ route('admin.shifts.destroy', $shift) }}" method="POST" onsubmit="return confirm('Delete this shift?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.6rem 1.2rem; font-size: 0.9rem; font-weight: 600;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 2rem;">No shifts found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tasks List --}}
    <div>
        <div class="glass-card">
            <h3 style="color: var(--accent-emerald); margin-bottom: 1.5rem;">Available Tasks</h3>
            <div style="max-height: 500px; overflow-y: auto;">
                @forelse($tasks as $task)
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 1rem; margin-bottom: 0.75rem;">
                    <div class="flex justify-between items-start mb-2">
                        <span class="badge {{ $task->difficulty === 'hard' ? 'badge-danger' : ($task->difficulty === 'medium' ? 'badge-warning' : 'badge-success') }}" style="font-size: 0.6rem;">
                            {{ strtoupper($task->difficulty) }}
                        </span>
                        <span style="font-size: 0.7rem; color: var(--text-secondary);">{{ \Carbon\Carbon::parse($task->date)->format('M d') }}</span>
                    </div>
                    <div style="color: white; font-size: 0.9rem; font-weight: 500;">{{ $task->description }}</div>
                </div>
                @empty
                <p style="text-align: center; color: var(--text-secondary);">No tasks created yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Add Task Modal --}}
<div id="addTaskModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
    <div class="glass-card" style="width: 100%; max-width: 450px; margin: 1rem; position: relative;">
        <button onclick="document.getElementById('addTaskModal').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem;">&times;</button>
        <h2 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Create New Task</h2>
        <form action="{{ route('admin.shifts.tasks.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Task Description</label>
                <input type="text" name="description" class="form-control" required placeholder="e.g. Harvest Tomatoes in Plot 5">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="form-label">Difficulty</label>
                    <select name="difficulty" class="form-control">
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="margin-top: 1rem;">Create Task</button>
        </form>
    </div>
</div>

{{-- Add Shift Modal --}}
<div id="addShiftModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px); padding: 2rem;">
    <div class="glass-card" style="width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; position: relative; border: 1px solid rgba(255,255,255,0.1); padding: 2rem;">
        <button onclick="document.getElementById('addShiftModal').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem; z-index: 10;">&times;</button>
        
        <h2 style="margin-bottom: 2rem; color: var(--accent-emerald);">Schedule New Shift</h2>
        
        <form action="{{ route('admin.shifts.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="form-label">Shift Date</label>
                    <input type="date" name="date" class="form-control" required min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="startTime" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">End Time</label>
                    <input type="time" name="endTime" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Assign Volunteers</label>
                <div style="max-height: 150px; overflow-y: auto; background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
                    @foreach($volunteers as $v)
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <input type="checkbox" name="volunteers[]" value="{{ $v->member->user->name }}" id="vol_{{ $v->member_id }}">
                        <label for="vol_{{ $v->member_id }}" style="cursor: pointer; font-size: 0.9rem;">{{ $v->member->user->name }}</label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group" style="background: rgba(16, 185, 129, 0.05); padding: 1.5rem; border-radius: 12px; border: 1px dashed rgba(16, 185, 129, 0.3); margin-top: 1.5rem;">
                <label class="form-label" style="color: var(--accent-emerald); font-weight: 700;">+ Create & Assign New Task</label>
                <input type="text" name="new_task" class="form-control mb-3" placeholder="Description for new task...">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label" style="font-size: 0.75rem;">Difficulty</label>
                        <select name="new_task_difficulty" class="form-control">
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div style="display: flex; align-items: flex-end; color: var(--text-secondary); font-size: 0.75rem; padding-bottom: 0.5rem;">
                        (Date will match shift)
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: 1.5rem;">
                <label class="form-label">Or Assign Existing Tasks</label>
                <div style="max-height: 120px; overflow-y: auto; background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
                    @foreach($tasks as $t)
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <input type="checkbox" name="tasks[]" value="{{ $t->description }}" id="task_{{ $t->id }}">
                        <label for="task_{{ $t->id }}" style="cursor: pointer; font-size: 0.9rem;">{{ $t->description }} ({{ $t->date }})</label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-4" style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary flex-1">Confirm Schedule</button>
                <button type="button" onclick="document.getElementById('addShiftModal').style.display='none'" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Shift Details Modal --}}
<div id="detailsModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px); padding: 2rem;">
    <div class="glass-card" style="width: 100%; max-width: 500px; position: relative;">
        <button onclick="document.getElementById('detailsModal').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem;">&times;</button>
        
        <h2 id="modalDate" style="margin-bottom: 1rem; color: var(--accent-emerald);">Shift Details</h2>
        <div id="modalTime" style="color: var(--text-secondary); margin-bottom: 2rem;"></div>

        <div style="margin-bottom: 1.5rem;">
            <h4 style="color: white; margin-bottom: 0.75rem;">Assigned Volunteers</h4>
            <div id="modalVolunteers" class="flex flex-wrap gap-2"></div>
        </div>

        <div>
            <h4 style="color: white; margin-bottom: 0.75rem;">Assigned Tasks</h4>
            <div id="modalTasks" class="flex flex-wrap gap-2"></div>
        </div>

        <button onclick="document.getElementById('detailsModal').style.display='none'" class="btn btn-secondary w-full" style="margin-top: 2rem;">Close</button>
    </div>
</div>

<script>
    function showShiftDetails(shift) {
        document.getElementById('modalDate').innerText = 'Shift: ' + shift.date;
        document.getElementById('modalTime').innerText = shift.startTime + ' - ' + shift.endTime + ' (' + (shift.hours || 'N/A') + ' hours)';
        
        const volContainer = document.getElementById('modalVolunteers');
        volContainer.innerHTML = '';
        if (shift.volunteers && shift.volunteers.length) {
            shift.volunteers.forEach(v => {
                volContainer.innerHTML += `<span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald); font-size: 0.8rem; padding: 0.4rem 0.8rem;">${v}</span>`;
            });
        } else {
            volContainer.innerHTML = '<span class="text-muted">No volunteers assigned</span>';
        }

        const taskContainer = document.getElementById('modalTasks');
        taskContainer.innerHTML = '';
        if (shift.tasks && shift.tasks.length) {
            shift.tasks.forEach(t => {
                taskContainer.innerHTML += `<span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; font-size: 0.8rem; padding: 0.4rem 0.8rem;">${t}</span>`;
            });
        } else {
            taskContainer.innerHTML = '<span class="text-muted">No tasks assigned</span>';
        }

        document.getElementById('detailsModal').style.display = 'flex';
    }
</script>
@endsection
