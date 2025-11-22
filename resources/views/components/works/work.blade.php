<div class="work-card">
    <div class="work-card__img-container">
        <img class="photo" src="{{ asset($work->photo_path) }}" alt="work X image">
    </div>
    <h4 class="work-card__title">{{$work->title}}</h4>
    <p class="work-card__description">{{$work->long_description}}</p>

    <div class="work-card__link-container">
        @if ($work->video_path)
            <button class="button button--main show-video-btn">Video</button>
        @elseif ($work->link)
            <a href="{{$work->link}}" class="link link--button">Show</a>
        @endif
    </div>
    
    @if ($work->video_path)
        <div class="video-overlay">
            <div class="video-overlay__container">
                <button class="video-overlay__close-video-btn"><i class="fa-solid fa-xmark"></i></button>
                <video class="video-overlay__video-player" controls>
                    <source src="" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    @endif
</div>
