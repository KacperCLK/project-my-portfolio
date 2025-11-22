<section class="card offers">
    <div class="card__secondary">
        <h3 class="offers__secondary-title">Potrzebujesz kosztorysu budowlanego?</h3>
        <p class="offers__secondary-description">
            Profesjonalne kosztorysy budowlane to klucz do sukcesu każdego projektu. Zaufaj naszym ekspertom –
            dostarczamy precyzyjne i rzetelne wyceny, które pomogą Ci zapanować nad budżetem i uniknąć nieprzewidzianych
            kosztów.
        </p>
        <h4 class="offers__secondary-title">
            Skontaktuj się z nami i zoptymalizuj swoje inwestycje!
        </h4>
        <div class="offers__photo-container">
            <img class="photo" src="{{ asset('storage/images/estimB.png') }}" alt="Portfolio - photo of me">
            <h2>Estim B</h2>
        </div>
        <div class="offers__secondary-link">
            <a class="link link--button" href="https://estimb.pl/">See our page!</a>
        </div>
    </div>
    <div class="card__main">
        <div class="offers__offers-container">
            @foreach ($offers as $offer)
                @if ($offer->company === "estimB")
                    <div class="offers__offer">
                        <i class="{{ $offer->icon }}"></i>
                        <h5>{{ $offer->title }}</h5>
                    </div>                    
                @endif
            @endforeach
        </div>
    </div>
</section>