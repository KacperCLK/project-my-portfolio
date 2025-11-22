<form wire:submit.prevent="submit" class="form">
    <h2>Contact me!</h2>

    <div class="form__inputBx">
        <label for="name">Name:</label>
        <input 
            id="name" 
            class="
                input input--form
                @error('name') form__input--error @enderror 
                @if (session()->has('success')) form__input--success @endif
            "
            type="text" 
            wire:model.defer="name" 
        >
        <span class="form__error @error('name') form__error--active @enderror">@error('name') {{ $message }} @enderror</span>
    </div>

    <div class="form__inputBx">
        <label for="email">Email:</label>
        <input 
            id="email" 
            class="
                input input--form
                @error('email') form__input--error @enderror 
                @if (session()->has('success')) form__input--success @endif
            "
            type="text" 
            wire:model.defer="email" 
        >
        <span class="form__error @error('email') form__error--active @enderror">@error('email') {{ $message }} @enderror</span>

    </div>

    <div class="form__textareaBx">
        <label for="message">Your message:</label>
        <textarea 
            id="message" 
            class="
                textarea textarea--form
                @error('message') form__textarea--error @enderror 
                @if (session()->has('success')) form__textarea--success @endif
            " 
            rows="4" 
            wire:model.defer="message" 
        ></textarea>
        <span class="form__error @error('message') form__error--active @enderror">@error('message') {{ $message }} @enderror</span>

    </div>

    <button class="form__button button button--main" type="submit">Submit</button>

    
    <div class="form__success-message @if (session()->has('success')) form__success-message--active @endif">
        {{ session('success') }}
    </div>
</form>