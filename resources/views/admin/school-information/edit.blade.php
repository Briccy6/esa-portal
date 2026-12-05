@extends('admin.layout')

@section('title', 'School Information')

@section('styles')
<style>
    .admin-school-settings {
        max-width: 1240px;
        margin: 0 auto;
    }

    .school-settings-card {
        overflow: hidden;
    }

    .school-settings-card .school-settings-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.4rem;
        background: var(--esa-card);
    }

    .school-settings-card-header h2 {
        margin: 0;
        color: var(--esa-ink);
    }

    .school-settings-card-header p {
        margin: .25rem 0 0;
        color: var(--esa-muted);
        font-size: .88rem;
    }

    .school-required-note {
        flex: 0 0 auto;
        padding: .4rem .7rem;
        border-radius: 999px;
        background: rgba(229, 185, 104, .16);
        color: var(--esa-primary-dark);
        font-size: .78rem;
        font-weight: 700;
    }

    .school-settings-form .school-settings-section + .school-settings-section {
        margin-top: 1.65rem;
        padding-top: 1.45rem;
        border-top: 1px solid var(--esa-line);
    }

    .school-settings-form .row {
        --bs-gutter-x: 1.25rem;
        --bs-gutter-y: .35rem;
    }

    .school-asset-preview {
        display: inline-flex;
        align-items: center;
        gap: .7rem;
        margin-top: .75rem;
        padding: .45rem .65rem;
        border: 1px solid var(--esa-line);
        border-radius: 11px;
        background: var(--esa-paper);
        color: var(--esa-muted);
        font-size: .8rem;
    }

    .school-asset-preview img {
        display: block;
        max-width: 110px;
        max-height: 48px;
        object-fit: contain;
    }

    .school-settings-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--esa-line);
    }

    @media (max-width: 575.98px) {
        .school-settings-card .school-settings-card-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 1rem;
        }

        .school-required-note {
            white-space: normal;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid admin-school-settings">
    <header class="admin-page-hero">
        <div>
            <span class="admin-page-kicker">Settings / Institution</span>
            <h1>School information</h1>
            <p>Manage the details, identity, and leadership information shown across school documents and report cards.</p>
        </div>
        <div class="admin-page-hero-icon" aria-hidden="true">
            <i class="fas fa-school"></i>
        </div>
    </header>

    <section class="card school-settings-card">
        <div class="card-header school-settings-card-header">
            <div>
                <h2 class="h5">Institution profile</h2>
                <p>Keep your school contact details and official assets up to date.</p>
            </div>
            <span class="school-required-note"><span class="text-danger">*</span> Required fields</span>
        </div>

        <div class="card-body">
            <form class="school-settings-form" method="POST" action="{{ route('admin.school-information.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="school-settings-section">
                    <div class="admin-section-heading">
                        <h3>School identity &amp; contact</h3>
                        <p>Basic details used for communication and official records.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="school_name">School name <span class="text-danger">*</span></label>
                                <input type="text" name="school_name" id="school_name"
                                       class="form-control @error('school_name') is-invalid @enderror"
                                       value="{{ old('school_name', $schoolInfo->school_name) }}" required>
                                @error('school_name')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone number</label>
                                <input type="text" name="phone" id="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $schoolInfo->phone) }}" autocomplete="tel">
                                @error('phone')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="address">Address <span class="text-danger">*</span></label>
                                <textarea name="address" id="address" rows="3"
                                          class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $schoolInfo->address) }}</textarea>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email address</label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $schoolInfo->email) }}" autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="website">Website</label>
                                <input type="url" name="website" id="website"
                                       class="form-control @error('website') is-invalid @enderror"
                                       value="{{ old('website', $schoolInfo->website) }}"
                                       placeholder="https://www.example.com" autocomplete="url">
                                @error('website')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label for="motto">School motto</label>
                                <input type="text" name="motto" id="motto"
                                       class="form-control @error('motto') is-invalid @enderror"
                                       value="{{ old('motto', $schoolInfo->motto) }}"
                                       placeholder="e.g., Excellence in Education">
                                @error('motto')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                <section class="school-settings-section">
                    <div class="admin-section-heading">
                        <h3>Purpose &amp; values</h3>
                        <p>Share the vision and mission that guide your school community.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="vision">Vision statement</label>
                                <textarea name="vision" id="vision" rows="4"
                                          class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $schoolInfo->vision) }}</textarea>
                                @error('vision')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="mission">Mission statement</label>
                                <textarea name="mission" id="mission" rows="4"
                                          class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $schoolInfo->mission) }}</textarea>
                                @error('mission')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                <section class="school-settings-section">
                    <div class="admin-section-heading">
                        <h3>Leadership &amp; official assets</h3>
                        <p>Names and images used on report cards and other school documents.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="principal_name">Principal name</label>
                                <input type="text" name="principal_name" id="principal_name"
                                       class="form-control @error('principal_name') is-invalid @enderror"
                                       value="{{ old('principal_name', $schoolInfo->principal_name) }}">
                                @error('principal_name')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="logo">School logo</label>
                                <input type="file" name="logo" id="logo"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       accept="image/*">
                                @error('logo')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                                @if($schoolInfo->logo_url)
                                    <div class="school-asset-preview">
                                        <img src="{{ $schoolInfo->logo_url }}" alt="Current school logo">
                                        <span>Current logo</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="principal_signature">Principal signature</label>
                                <input type="file" name="principal_signature" id="principal_signature"
                                       class="form-control @error('principal_signature') is-invalid @enderror"
                                       accept="image/*">
                                @error('principal_signature')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                                @if($schoolInfo->principal_signature_url)
                                    <div class="school-asset-preview">
                                        <img src="{{ $schoolInfo->principal_signature_url }}" alt="Current principal signature">
                                        <span>Current signature</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="stamp_signature">School stamp</label>
                                <input type="file" name="stamp_signature" id="stamp_signature"
                                       class="form-control @error('stamp_signature') is-invalid @enderror"
                                       accept="image/*">
                                @error('stamp_signature')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                                @if($schoolInfo->stamp_signature_url)
                                    <div class="school-asset-preview">
                                        <img src="{{ $schoolInfo->stamp_signature_url }}" alt="Current school stamp">
                                        <span>Current stamp</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                <div class="school-settings-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2" aria-hidden="true"></i>Save school information
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
