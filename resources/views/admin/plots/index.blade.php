@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manage Plots</h1>
    <!-- Fake modal trigger for Add Plot -->
    <button class="btn btn-primary" onclick="document.getElementById('addPlotForm').style.display = 'block'">+ Add Plot</button>
</div>

<!-- Add Plot Form (Mock Modal) -->
<div id="addPlotForm" class="glass-card" style="display: none;">
    <h3 style="margin-bottom: 1rem;">Add New Plot</h3>
    <form action="{{ route('admin.plots.store') }}" method="POST">
        @csrf
        <div class="flex gap-4">
            <div class="form-group w-full">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" required placeholder="e.g. Sector A, Plot 1">
            </div>
            <div class="form-group w-full">
                <label class="form-label">Size (sqm)</label>
                <input type="number" step="0.1" name="size" class="form-control" required placeholder="10.5">
            </div>
        </div>
        <div class="flex gap-4">
            <div class="form-group w-full">
                <label class="form-label">Type</label>
                <input type="text" name="type" class="form-control" required placeholder="Vegetable">
            </div>
            <div class="form-group w-full">
                <label class="form-label">Soil Health</label>
                <input type="text" name="soilHealth" class="form-control" required placeholder="Good">
            </div>
            <div class="form-group w-full">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="occupied">Occupied</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('addPlotForm').style.display = 'none'">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Plot</button>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Location</th>
                    <th>Size (sqm)</th>
                    <th>Type</th>
                    <th>Soil Health</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plots as $plot)
                <tr>
                    <td>#{{ $plot->id }}</td>
                    <td>{{ $plot->location }}</td>
                    <td>{{ $plot->size }}</td>
                    <td>{{ $plot->type }}</td>
                    <td>{{ $plot->soilHealth }}</td>
                    <td>
                        @php
                            $badgeClass = match($plot->status) {
                                'available' => 'badge-success',
                                'occupied' => 'badge-info',
                                'maintenance' => 'badge-warning',
                                default => 'badge-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($plot->status) }}</span>
                    </td>
                    <td>
                        <form action="{{ route('admin.plots.destroy', $plot) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-secondary">Edit</button>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this plot?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-secondary);">No plots found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
