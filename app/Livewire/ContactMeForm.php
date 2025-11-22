<?php

namespace App\Livewire;

use Livewire\Component;
use Mail;

class ContactMeForm extends Component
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

        Mail::send('emails.contact', [
            'name' => $this->name,
            'email' => $this->email,
            'messageContent' => $this->message, 
        ], function ($mail) {
            $mail->to('kacper.celak@gmail.com')
                 ->subject('New Contact Form EstimB');
        });

        // Resetuj formularz po wysłaniu
        $this->reset(['name', 'email', 'message']);

        // Przekaż sukces do sesji
        session()->flash('success', 'Your message has been sent successfully!');
    }

    public function render()
    {
        return view('livewire.contact-me-form');
    }
}
