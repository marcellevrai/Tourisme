@extends('visiteur.base')

@section('content')

<!-- #header -->
	  
			<!-- start banner Area -->
			<section class="relative about-banner">	
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Contactez-nous			
							</h1>	
							<p class="text-white link-nav"><a href="{{route('visiteur.dashboard')}}">Acceuil</a>  <span class="lnr lnr-arrow-right"></span>  <a href="contact.html"> Contact</a></p>
						</div>	
					</div>
				</div>
			</section>
		
			<!-- Start contact-page Area -->
			<section class="contact-page-area section-gap">
				
					
						
                        
<div class="container ">

    <!-- Message de succès -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Erreurs de validation -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire -->
    <form action="{{ route('contact.submit') }}" method="POST" class="row g-3">
        @csrf

        <div class="col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" class="form-control" required>
        </div>

        <div class="col-12">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" required>
        </div>

        <div class="col-12">
            <label for="message" class="form-label">Votre message</label>
            <textarea name="message" id="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
        </div>

        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </div>
    </form>
</div>
					</section>
@endsection