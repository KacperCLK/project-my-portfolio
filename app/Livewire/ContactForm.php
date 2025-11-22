<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class ContactForm extends Component
{
    public $name;
    public $email;
    public $message;

    // Zasady walidacji
    protected $rules = [
        'name' => 'required|string|min:3',
        'email' => 'required|email',
        'message' => 'required|string|min:10',
    ];

    // Zdarzenie przesłania formularza
    public function submit()
    {
        // Walidacja danych
        $validatedData = $this->validate();

        // Przykład: wysłanie wiadomości email
        // Mail::raw($this->message, function ($mail) {
        //     $mail->to('contact@example.com')
        //         ->from($this->email, $this->name)
        //         ->subject('New Contact Form Submission');
        // });

        // Resetuj formularz po wysłaniu
        $this->reset(['name', 'email', 'message']);

        // Przekaż sukces do sesji
        session()->flash('success', 'Your message has been sent successfully!');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
