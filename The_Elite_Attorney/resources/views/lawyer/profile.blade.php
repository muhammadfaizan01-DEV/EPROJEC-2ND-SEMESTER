@extends('layouts.lawyer')

@section('title', 'Edit Profile')

@section('content')
<h4 style="font-family:'Playfair Display',serif; margin-bottom:1.5rem">
    Edit <span class="gold-text">Profile</span>
</h4>

<div class="glass-card p-4">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('lawyer.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Phone Number *</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $lawyer->phone) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">City *</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $lawyer->city) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Specialization *</label>
                <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $lawyer->specialization) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Experience (years) *</label>
                <input type="number" name="experience" class="form-control" min="0" value="{{ old('experience', $lawyer->experience) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Consultation Fee (Rs.) *</label>
                <input type="number" name="fee" class="form-control" min="0" value="{{ old('fee', $lawyer->fee) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Bar Registration Number</label>
                <input type="text" name="bar_number" class="form-control" value="{{ old('bar_number', $lawyer->bar_number) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Update Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small class="text-muted">Leave blank to keep current photo.</small>
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="4">{{ old('bio', $lawyer->bio) }}</textarea>
            </div>

            <!-- Services -->
            <div class="col-12">
                <label class="form-label">Practice Areas *</label>
                <div class="d-flex flex-wrap gap-2 p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05)">
                    @foreach ($services as $svc)
                    <div class="form-check custom-checkbox me-3">
                        <input class="form-check-input" type="checkbox" name="services[]"
                               value="{{ $svc->id }}" id="esvc{{ $svc->id }}"
                               {{ in_array($svc->id, old('services', $myServices)) ? 'checked' : '' }}>
                        <label class="form-check-label text-muted small" for="esvc{{ $svc->id }}">
                            {{ $svc->name }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Password Change -->
            <div class="col-12 mt-4 pt-4 border-top border-secondary-subtle">
                <h6 class="gold-text mb-3">Change Password (optional)</h6>
            </div>
            <div class="col-md-6">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current">
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" class="form-control" placeholder="Re-enter new password">
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn-gold btn px-5 py-3 fw-700">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
