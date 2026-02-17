@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex align-items-baseline justify-content-between">

        <!-- Title -->
        <h1 class="h2">
            S'abonner
        </h1>
    </div>

    <div class="row mb-6">
        @foreach ($abonnements as $abonnement)
        <div class="col-xl-4">

            <!-- Card -->
            <div class="card border-0 py-6 px-4 mb-6 mb-xl-3">
                <div class="card-body">
                    <h2 class="card-title h4 text-uppercase text-secondary text-center mb-3">
                        {{ $abonnement->type }}
                    </h2>
                    <h3 class="card-text display-3 text-center">
                        {{ $abonnement->price }} FCFA <span class="fs-3 fw-normal text-secondary">/mo</span>
                    </h3>

                    <!-- Divider -->
                    <hr>

                    <ul class="list-unstyled mb-7">
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            50 builds
                        </li>
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            1 build at a time
                        </li>
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            10 Projects
                        </li>
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            20 team members
                        </li>
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            100 GB storage
                        </li>
                        <li class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M23.37.29a1.49,1.49,0,0,0-2.09.34L7.25,20.2,2.56,15.51A1.5,1.5,0,0,0,.44,17.63l5.93,5.94a1.53,1.53,0,0,0,2.28-.19l15.07-21A1.49,1.49,0,0,0,23.37.29Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            Secure account
                        </li>
                        <li class="opacity-40">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="12"
                                width="12" class="me-2 text-primary">
                                <path
                                    d="M14.3,12.18a.24.24,0,0,1,0-.35l9.26-9.27a1.49,1.49,0,0,0,0-2.12,1.51,1.51,0,0,0-2.12,0L12.18,9.7a.25.25,0,0,1-.36,0L2.56.44A1.51,1.51,0,0,0,.44.44a1.49,1.49,0,0,0,0,2.12L9.7,11.83a.24.24,0,0,1,0,.35L.44,21.44a1.49,1.49,0,0,0,0,2.12,1.51,1.51,0,0,0,2.12,0l9.26-9.26a.25.25,0,0,1,.36,0l9.26,9.26a1.51,1.51,0,0,0,2.12,0,1.49,1.49,0,0,0,0-2.12Z"
                                    style="fill: currentColor"></path>
                            </svg>
                            Premium support
                        </li>
                    </ul>


                    <form action="{{ route('souscriptions.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="abonnement_id" value="{{ $abonnement->id }}">
                        @if (Auth::user()->role === 'admin')
                        <div class="mb-3">
                            <label for="boutique_id" class="form-label">boutique</label>
                            <select name="boutique_id" class="form-select" required>
                                @foreach ($boutiques as $boutique)
                                <option value="{{ $boutique->id }}">{{ $boutique->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <!-- Button -->
                        <button class="btn btn-lg btn-primary w-100" type="submit">Select this plan</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div> <!-- / .row -->

    <div class="text-center text-body-secondary">
        <h4 class="h3 mb-3">Need a custom plan?</h4>
        <p>We can help you decide what's the best for your company <br class="d-none d-lg-block">based on your needs. <a
                href="javascript: void(0);">Contact Us</a></p>
    </div>
</div>
<div class="container py-6">
    <h2 class="fw-bold mb-4">Ajouter une souscription</h2>
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('souscriptions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="abonnement_id" class="form-label">Abonnement</label>
                        <select name="abonnement_id" class="form-select" required>
                            @foreach ($abonnements as $abonnement)
                            <option value="{{ $abonnement->id }}">{{ $abonnement->type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="boutique_id" class="form-label">boutique</label>
                        <select name="boutique_id" class="form-select" required>
                            @foreach ($boutiques as $boutique)
                            <option value="{{ $boutique->id }}">{{ $boutique->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="start_at" class="form-label">Date de début</label>
                        <input type="date" name="start_at" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="end_at" class="form-label">Date de fin</label>
                        <input type="date" name="end_at" class="form-control" required>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <a href="{{ route('souscriptions.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
