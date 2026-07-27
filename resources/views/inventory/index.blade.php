@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Inventory Stock</h1>
</div>

<div class="glass-card">
    <div class="flex justify-between items-center mb-6">
        <h3 style="margin: 0; color: var(--accent-emerald);">Tools</h3>
        <button class="btn btn-primary btn-sm" onclick="openAddToolModal()">+ Add New Tool</button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Item ID</th>
                    <th>Name</th>
                    <th>Price/Hour</th>
                    <th>Status</th>
                    <th>Quantity</th>
                    <th>Restock Report</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tools as $tool)
                <tr>
                    <td>#{{ $tool->item_id }}</td>
                    <td>{{ $tool->inventoryItem->name ?? 'Unknown Tool' }}</td>
                    <td>${{ number_format($tool->pricePerHour, 2) }}</td>
                    <td>
                        <span class="badge {{ ($tool->inventoryItem->status ?? '') === 'available' ? 'badge-success' : 'badge-warning' }}">
                            {{ ucfirst($tool->inventoryItem->status ?? 'Unknown') }}
                        </span>
                    </td>
                    <td>
                        <span style="{{ ($tool->inventoryItem->quantity ?? 0) < 10 ? 'color: var(--danger); font-weight: bold;' : '' }}">
                            {{ $tool->inventoryItem->quantity ?? 0 }}
                        </span>
                    </td>
                    <td>
                        @if(($tool->inventoryItem->quantity ?? 0) < 10)
                        <form action="{{ route('manager.inventory.report-low-stock', $tool->item_id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm" style="background-color: #fbbf24; color: black; font-weight: 600;">Report Low Stock</button>
                        </form>
                        @else
                        <span style="color: var(--text-secondary); font-size: 0.8rem;">Stock OK</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary);">No tools in inventory.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="glass-card">
    <div class="flex justify-between items-center mb-6">
        <h3 style="margin: 0; color: var(--accent-emerald);">Seeds</h3>
        <button class="btn btn-primary btn-sm" onclick="openAddSeedModal()">+ Add New Seeds</button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Item ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock Quantity</th>
                    <th>Restock Report</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seeds as $seed)
                <tr>
                    <td>#{{ $seed->item_id }}</td>
                    <td style="color: white; font-weight: 600;">{{ $seed->inventoryItem->name ?? 'Unknown Seed' }}</td>
                    <td style="color: var(--accent-emerald); font-weight: 700;">${{ number_format($seed->price, 2) }}</td>
                    <td>
                        <span style="{{ ($seed->inventoryItem->quantity ?? 0) < 10 ? 'color: var(--danger); font-weight: bold;' : '' }}">
                            {{ $seed->inventoryItem->quantity ?? 0 }}
                        </span>
                    </td>
                    <td>
                        @if(($seed->inventoryItem->quantity ?? 0) < 10)
                        <form action="{{ route('manager.inventory.report-low-stock', $seed->item_id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm" style="background-color: #fbbf24; color: black; font-weight: 600;">Report Low Stock</button>
                        </form>
                        @else
                        <span style="color: var(--text-secondary); font-size: 0.8rem;">Stock OK</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button class="btn btn-sm btn-secondary" onclick="openEditSeedModal({{ $seed->item_id }}, {{ $seed->inventoryItem->quantity }}, {{ $seed->price }})">Edit</button>
                            <form action="{{ route('manager.seeds.destroy', $seed->item_id) }}" method="POST" onsubmit="return confirm('Remove these seeds from inventory?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary);">No seeds in inventory.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Tool Modal -->
<div id="addToolModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
    <h3 style="margin-bottom: 1.5rem; color: #60a5fa;">Add New Tool</h3>
    <form action="{{ route('manager.tools.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Tool Name (e.g. Shovel)</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Initial Quantity</label>
            <input type="number" name="quantity" class="form-control" min="0" required>
        </div>
        <div class="form-group">
            <label class="form-label">Rental Price Per Hour ($)</label>
            <input type="number" name="pricePerHour" class="form-control" step="0.01" min="0" required>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="closeAddToolModal()">Cancel</button>
            <button type="submit" class="btn btn-primary">Add to Inventory</button>
        </div>
    </form>
</div>

<!-- Add Seeds -->
<div id="addSeedModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
    <h3 style="margin-bottom: 1.5rem; color: #60a5fa;">Add New Seeds</h3>
    <form action="{{ route('manager.seeds.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Seed Name (e.g. Tomato)</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Initial Quantity</label>
            <input type="number" name="quantity" class="form-control" min="0" required>
        </div>
        <div class="form-group">
            <label class="form-label">Selling Price ($)</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="closeAddSeedModal()">Cancel</button>
            <button type="submit" class="btn btn-primary">Add to Inventory</button>
        </div>
    </form>
</div>

<!-- Edit Seed Modal -->
<div id="editSeedModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 400px;">
    <h3 style="margin-bottom: 1.5rem; color: #fbbf24;">Update Seed Stock</h3>
    <form id="editSeedForm" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" id="editSeedQty" class="form-control" min="0" required>
        </div>
        <div class="form-group">
            <label class="form-label">Price ($)</label>
            <input type="number" name="price" id="editSeedPrice" class="form-control" step="0.01" min="0" required>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="closeEditSeedModal()">Cancel</button>
            <button type="submit" class="btn btn-warning" style="color: black;">Update</button>
        </div>
    </form>
</div>

<script>
    function openAddToolModal() {
        document.getElementById('addToolModal').style.display = 'block';
    }

    function closeAddToolModal() {
        document.getElementById('addToolModal').style.display = 'none';
    }

    function openAddSeedModal() {
        document.getElementById('addSeedModal').style.display = 'block';
    }

    function closeAddSeedModal() {
        document.getElementById('addSeedModal').style.display = 'none';
    }

    function openEditSeedModal(id, qty, price) {
        document.getElementById('editSeedForm').action = `/manager/inventory/seeds/${id}`;
        document.getElementById('editSeedQty').value = qty;
        document.getElementById('editSeedPrice').value = price;
        document.getElementById('editSeedModal').style.display = 'block';
    }

    function closeEditSeedModal() {
        document.getElementById('editSeedModal').style.display = 'none';
    }
</script>
@endsection
