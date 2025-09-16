@extends('layouts.app')

@section('title', 'Paramètres Généraux')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-cog me-2"></i>Paramètres Généraux</h1>
            <p class="text-muted mb-0">Gérez les configurations de base de votre application.</p>
        </div>
    </div>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="store-settings-tab" data-bs-toggle="tab" data-bs-target="#store-settings" type="button" role="tab" aria-controls="store-settings" aria-selected="true">
                <i class="fas fa-store me-2"></i>Magasin
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="email-settings-tab" data-bs-toggle="tab" data-bs-target="#email-settings" type="button" role="tab" aria-controls="email-settings" aria-selected="false">
                <i class="fas fa-envelope me-2"></i>Email
            </button>
        </li>
    </ul>

    <!-- Tab panes -->
    <div class="tab-content">
        <div class="tab-pane fade show active" id="store-settings" role="tabpanel" aria-labelledby="store-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-body">
                    <h5 class="card-title mb-4">Configuration du Magasin</h5>
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="setting_group" value="store">

                        <!-- Store Name -->
                        <div class="mb-3">
                            <label for="store_name" class="form-label">Nom du magasin</label>
                            <input type="text" class="form-control @error('store_name') is-invalid @enderror" id="store_name" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? '') }}">
                            @error('store_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Store Logo -->
                        <div class="mb-3">
                            <label for="store_logo" class="form-label">Logo du magasin</label>
                            <input class="form-control @error('store_logo') is-invalid @enderror" type="file" id="store_logo" name="store_logo">
                            <small class="text-muted">Laissez vide pour conserver le logo actuel. Taille max: 2MB.</small>
                            @error('store_logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save me-2"></i>Enregistrer les modifications</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="email-settings" role="tabpanel" aria-labelledby="email-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-body">
                    <h5 class="card-title mb-4">Paramètres d'Email</h5>
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="setting_group" value="email">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mail_mailer" class="form-label">Mailer</label>
                                <input type="text" class="form-control" id="mail_mailer" name="mail_mailer" value="{{ old('mail_mailer', $settings['mail_mailer'] ?? 'smtp') }}">
                                <small class="text-muted">Ex: smtp, log, ses</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mail_host" class="form-label">Hôte SMTP</label>
                                <input type="text" class="form-control" id="mail_host" name="mail_host" value="{{ old('mail_host', $settings['mail_host'] ?? '') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="mail_port" class="form-label">Port SMTP</label>
                                <input type="text" class="form-control" id="mail_port" name="mail_port" value="{{ old('mail_port', $settings['mail_port'] ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_username" class="form-label">Nom d'utilisateur</label>
                                <input type="text" class="form-control" id="mail_username" name="mail_username" value="{{ old('mail_username', $settings['mail_username'] ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="mail_password" name="mail_password" value="{{ old('mail_password', $settings['mail_password'] ?? '') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="mail_encryption" class="form-label">Chiffrement</label>
                                <input type="text" class="form-control" id="mail_encryption" name="mail_encryption" value="{{ old('mail_encryption', $settings['mail_encryption'] ?? 'tls') }}">
                                <small class="text-muted">Ex: tls, ssl, null</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_from_address" class="form-label">Adresse d'expédition</label>
                                <input type="email" class="form-control" id="mail_from_address" name="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_from_name" class="form-label">Nom de l'expéditeur</label>
                                <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save me-2"></i>Enregistrer les paramètres d'email</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('styles')
<style>
    .card-tab {
        border-top-left-radius: 0;
    }
</style>
@endpush
@endsection
                    </div>
                </div>

                <div class="row">
                    <!-- Store Logo -->
                    <div class="col-md-6 mb-3">
                        <label for="store_logo" class="form-label">Logo du magasin</label>
                        <input class="form-control @error('store_logo') is-invalid @enderror" type="file" id="store_logo" name="store_logo">
                        <small class="text-muted">Laissez vide pour conserver le logo actuel. Taille max: 2MB.</small>
                        @error('store_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save me-2"></i>Enregistrer les modifications</button>
            </form>
        </div>
    </div>
</div>
@endsection