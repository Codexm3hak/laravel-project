@extends('client.layout')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Success/Error Messages -->
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-triangle me-2"></i> Please fix the errors below.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Registration Form -->
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary rounded h-100 p-4 border border-dark">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">New Case Registration Portal</h5>
                    <i class="fa fa-folder-plus text-primary fa-2x"></i>
                </div>
                
                <form action="{{ route('register-case') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Section 1: Personal Information -->
                    <div class="mb-4">
                        <h6 class="text-primary border-bottom border-dark pb-2 mb-3 text-uppercase small font-weight-bold">1. Personal Information</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label">Full Legal Name</label>
                                <input type="text" class="form-control bg-dark border-0 text-white @error('full_name') is-invalid @enderror" 
                                    id="full_name" name="full_name" value="{{ old('full_name', Auth::user()->name) }}" required>
                                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Contact Number</label>
                                <input type="text" class="form-control bg-dark border-0 text-white @error('phone') is-invalid @enderror" 
                                    id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Case Details -->
                    <div class="mb-4">
                        <h6 class="text-primary border-bottom border-dark pb-2 mb-3 text-uppercase small font-weight-bold">2. Case Specifications</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="case_type" class="form-label">Matter Category</label>
                                <select class="form-select bg-dark border-0 text-white @error('case_type') is-invalid @enderror" 
                                    id="case_type" name="case_type" required>
                                    <option value="" disabled selected>Select practice area...</option>
                                    <option value="Estate Planning" {{ old('case_type') == 'Estate Planning' ? 'selected' : '' }}>Estate Planning & Trusts</option>
                                    <option value="Corporate Law" {{ old('case_type') == 'Corporate Law' ? 'selected' : '' }}>Corporate & Civil Litigation</option>
                                    <option value="Family Law" {{ old('case_type') == 'Family Law' ? 'selected' : '' }}>Family & Divorce Law</option>
                                    <option value="Intellectual Property" {{ old('case_type') == 'Intellectual Property' ? 'selected' : '' }}>Intellectual Property</option>
                                    <option value="Criminal Defense" {{ old('case_type') == 'Criminal Defense' ? 'selected' : '' }}>Criminal Defense</option>
                                </select>
                                @error('case_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lawyer_id" class="form-label">Requested Lead Counsel</label>
                                <select class="form-select bg-dark border-0 text-white @error('lawyer_id') is-invalid @enderror" 
                                    id="lawyer_id" name="lawyer_id" required>
                                    <option value="" disabled selected>Assign a Lawyer...</option>
                                    @foreach($lawyers as $lawyer)
                                        <option value="{{ $lawyer->id }}" {{ old('lawyer_id') == $lawyer->id ? 'selected' : '' }}>
                                            {{ $lawyer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lawyer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="case_details" class="form-label">Brief Matter Summary</label>
                                <textarea class="form-control bg-dark border-0 text-white @error('case_details') is-invalid @enderror" 
                                    id="case_details" name="case_details" rows="4" 
                                    placeholder="Provide a concise overview of the legal matter..." required>{{ old('case_details') }}</textarea>
                                @error('case_details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="reset" class="btn btn-outline-light rounded-pill px-4">Clear Form</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                            <i class="fa fa-shield-alt me-2"></i> Register Securely
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Info Sections -->
        <div class="col-sm-12 col-xl-4">
            <div class="row g-4">
                <!-- Legal Notice -->
                <div class="col-12">
                    <div class="bg-secondary rounded p-4 border border-dark">
                        <h6 class="text-white mb-3"><i class="fa fa-info-circle text-primary me-2"></i>Legal Confidentiality</h6>
                        <p class="small text-muted mb-0">
                            By submitting this form, you acknowledge that an initial consultation does not constitute an attorney-client relationship. All information provided is encrypted and protected under our strict privacy guidelines.
                        </p>
                    </div>
                </div>

                <!-- Registration Help -->
                <div class="col-12">
                    <div class="bg-secondary rounded p-4 border border-dark">
                        <h6 class="text-white mb-3 font-weight-bold">Registration Checklist</h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2 text-muted"><i class="fa fa-check text-success me-2"></i> Government Issued ID</li>
                            <li class="mb-2 text-muted"><i class="fa fa-check text-success me-2"></i> Relevant Case Documents (PDF)</li>
                            <li class="mb-2 text-muted"><i class="fa fa-check text-success me-2"></i> Witness Contact Details</li>
                            <li class="text-muted"><i class="fa fa-check text-success me-2"></i> Previous Legal Correspondence</li>
                        </ul>
                    </div>
                </div>

                <!-- Secure Vault Banner -->
                <div class="col-12">
                    <div class="bg-primary rounded p-4 text-dark text-center shadow-lg">
                        <i class="fa fa-lock-open fa-3x mb-3"></i>
                        <h6 class="fw-bold mb-2">256-bit AES Encryption</h6>
                        <p class="small mb-0 opacity-75">Your data and documents are stored in our secure, audited legal vault following SOC2 compliance standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection