@extends('visiteur.base')

@section('content')
<!-- #header -->
			  
			<!-- start banner Area -->
			<section class="about-banner relative">
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Details du site 				
							</h1>	
							<p class="text-white link-nav"><a href="{{route('visiteur.dashboard')}}">Accueil</a>  <span class="lnr lnr-arrow-right"></span>  <a href="#">Detail</a></p>
						</div>	
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<!-- Start insurence-one Area -->
			<section class="insurence-one-area section-gap">
				<div class="container mt-5">
                    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="row align-items-center">
        <!-- Image du site -->
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $site->image) }}" alt="{{ $site->name }}" class="img-fluid rounded shadow" style="width: 100%; height: 400px; object-fit: cover;">
        </div>

        <!-- Infos et formulaire à droite -->
        <div class="col-md-6">
            <h2 class="mb-3">{{ $site->name }}</h2>
            <p><strong>Lieu :</strong> {{ $site->localisation }}</p>

            <!-- Formulaire de réservation -->
            <h5 class="mt-4">Réserver ce site</h5>
            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                <input type="hidden" name="site_id" value="{{ $site->id }}">
                
                <div class="form-group mb-2">
                    <label for="date_reservation">Date</label>
                    <input type="date" name="date_reservation" id="date_reservation" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                <label for="nombre_personnes">Nombre de personnes</label>
                <input type="number" name="nombre_personnes" id="nombre_personnes" class="form-control" required min="1">
            </div>               

                <button type="submit" class="btn btn-primary mt-2">Réserver</button>
            </form>
        </div>
    </div>
</div>	
			</section>
			
			<!-- start footer Area -->

@endsection