@extends('layouts.app')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Marketplace Management</h1>
        <p style="color: var(--text-secondary);">Manage crops, prices, and stock levels for the community store</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('addCropModal').style.display = 'block'">+ Add New Crop</button>
</div>

<div class="glass-card">
    <table class="table">
        <thead>
            <tr>
                <th>Crop Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Quality</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($crops as $crop)
            <tr>
                <td style="color: white; font-weight: 600;">{{ $crop->name }}</td>
                <td>
                    <span class="badge {{ $crop->quantity > 10 ? 'badge-success' : 'badge-warning' }}">
                        {{ $crop->quantity }} units
                    </span>
                </td>
                <td style="color: var(--accent-emerald); font-weight: 700;">${{ number_format($crop->price, 2) }}</td>
                <td><span class="badge badge-info">{{ $crop->quality }}</span></td>
                <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text-secondary);">
                    {{ $crop->description }}
                </td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-secondary btn-sm" onclick="editCrop({{ $crop }})">Edit</button>
                        <form id="delete-form-{{ $crop->id }}" action="{{ route('manager.marketplace.destroy', $crop->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $crop->id }}, '{{ $crop->name }}')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Crop Modal -->
<div id="addCropModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
    <h3 style="margin-bottom: 1.5rem; color: #60a5fa;">Add New Crop to Store</h3>
    <form action="{{ route('manager.marketplace.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Crop Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Tomato" required>
            </div>
            <div class="form-group">
                <label class="form-label">Quality</label>
                <select name="quality" class="form-control" required>
                    <option value="Excellent">Excellent</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Price per Unit ($)</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group" style="margin-top: 1rem;">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the harvest..."></textarea>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('addCropModal').style.display = 'none'">Cancel</button>
            <button type="submit" class="btn btn-primary">Add Product</button>
        </div>
    </form>
</div>

<!-- Edit Crop Modal (Simplified for demo, usually use JS to populate) -->
<div id="editCropModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 500px;">
    <h3 style="margin-bottom: 1.5rem; color: #fbbf24;">Edit Crop</h3>
    <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Crop Name</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Quality</label>
                <select name="quality" id="edit_quality" class="form-control" required>
                    <option value="Excellent">Excellent</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" id="edit_quantity" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" id="edit_price" class="form-control" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group" style="margin-top: 1rem;">
            <label class="form-label">Description</label>
            <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('editCropModal').style.display = 'none'">Cancel</button>
            <button type="submit" class="btn btn-warning" style="color: black;">Update Crop</button>
        </div>
    </form>
</div>

<script>
function editCrop(crop) {
    document.getElementById('editForm').action = `/manager/inventory/marketplace-manager/${crop.id}`;
    document.getElementById('edit_name').value = crop.name;
    document.getElementById('edit_quality').value = crop.quality;
    document.getElementById('edit_quantity').value = crop.quantity;
    document.getElementById('edit_price').value = crop.price;
    document.getElementById('edit_description').value = crop.description || '';
    document.getElementById('editCropModal').style.display = 'block';
}

function confirmDelete(id, name) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to remove "${name}" from the marketplace permanently!`,
        icon: 'warning',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    });
}
</script>
@endsection
