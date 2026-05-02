@extends('layouts.admin')

@section('title', 'Manage Services')
@section('page-title', 'Manage')
@section('page-title-gold', 'Services')

@section('content')
<div class="row g-4">
    <!-- Add / Edit Form -->
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <h5 class="brand-name mb-4">
                @if($editSvc)
                    <span class="gold-text">Edit</span> Service
                @else
                    <span class="gold-text">Add New</span> Service
                @endif
            </h5>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.services.store') }}">
                @csrf
                @if($editSvc)
                    <input type="hidden" name="service_id" value="{{ $editSvc->id }}">
                @endif

                <div class="mb-3">
                    <label class="form-label text-muted small">Service Name *</label>
                    <input type="text" name="name" class="form-control shadow-none @error('name') is-invalid @enderror" required
                           value="{{ old('name', $editSvc->name ?? '') }}"
                           placeholder="e.g. Corporate Law">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small">Description</label>
                    <textarea name="description" class="form-control shadow-none @error('description') is-invalid @enderror" rows="3" placeholder="Brief description...">{{ old('description', $editSvc->description ?? '') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small">FontAwesome Icon Class</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0" style="border-top-right-radius: 0; border-bottom-right-radius: 0; padding: 0.7rem; border-color: rgba(255,255,255,0.1);">
                            <i class="fas {{ old('icon', $editSvc->icon ?? 'fa-balance-scale') }} gold-text"></i>
                        </span>
                        <input type="text" name="icon" class="form-control shadow-none @error('icon') is-invalid @enderror" style="border-top-left-radius: 0; border-bottom-left-radius: 0;"
                               value="{{ old('icon', $editSvc->icon ?? 'fa-balance-scale') }}"
                               placeholder="fa-gavel">
                    </div>
                    <p class="text-muted mt-2" style="font-size:0.75rem">
                        Prefix with 'fa-'. Use <a href="https://fontawesome.com/icons" target="_blank" class="gold-text">FontAwesome</a> classes.
                    </p>
                </div>

                <button type="submit" class="btn-gold btn w-100 py-2">
                    <i class="fas {{ $editSvc ? 'fa-save' : 'fa-plus' }} me-2"></i>
                    {{ $editSvc ? 'Update Service' : 'Create Service' }}
                </button>

                @if($editSvc)
                <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-gold w-100 mt-2 border-0">Cancel Edit</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Services List -->
    <div class="col-lg-8">
        <div class="glass-card p-0">
            <div class="table-responsive">
                <table class="table dash-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Icon</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $i => $svc)
                        <tr>
                            <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div style="width:40px;height:40px;background:rgba(201,168,76,0.1);border:1px solid var(--dark-border);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--gold)">
                                    <i class="fas {{ $svc->icon }}"></i>
                                </div>
                            </td>
                            <td><div class="fw-600">{{ $svc->name }}</div></td>
                            <td>
                                <div class="text-muted small" style="max-width:220px; word-break:break-word">
                                    {{ Str::limit($svc->description, 70) }}
                                </div>
                            </td>
                            <td>
                                @if($svc->is_active)
                                    <span class="badge-green px-2">Active</span>
                                @else
                                    <span class="badge-muted px-2">Inactive</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.services.index', ['edit' => $svc->id]) }}" class="btn btn-sm badge-gold border-0 px-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.services.toggle', $svc->id) }}">
                                        @csrf
                                        <button class="btn btn-sm {{ $svc->is_active ? 'badge-muted' : 'badge-gold' }} border-0 px-2" title="Toggle Visibility">
                                            <i class="fas {{ $svc->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.services.delete', $svc->id) }}" onsubmit="return confirm('Delete this service permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm badge-red border-0 px-2" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-layer-group fa-2x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No services found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
