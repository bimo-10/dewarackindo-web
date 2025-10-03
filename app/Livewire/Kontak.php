<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class Kontak extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $company = '';
    public $subject = '';
    public $message = '';

    protected $rules = [
        'name' => 'required|min:2|max:100',
        'email' => 'required|email|max:100',
        'phone' => 'required|min:10|max:15',
        'subject' => 'required',
        'message' => 'required|min:10|max:1000',
    ];

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'name.min' => 'Nama minimal 2 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'phone.required' => 'Nomor telepon wajib diisi.',
        'phone.min' => 'Nomor telepon minimal 10 digit.',
        'subject.required' => 'Silakan pilih kebutuhan Anda.',
        'message.required' => 'Pesan wajib diisi.',
        'message.min' => 'Pesan minimal 10 karakter.',
    ];

    public function submitForm()
    {
        $this->validate();

        try {
            // Here you can send email or save to database
            // For now, we'll just show success message

            // Reset form
            $this->reset(['name', 'email', 'phone', 'company', 'subject', 'message']);

            session()->flash('message', 'Terima kasih! Pesan Anda telah dikirim. Tim kami akan menghubungi Anda dalam 24 jam.');

            // Track conversion for analytics
            $this->dispatch('trackConversion', 'contact_form_submit', 'lead', 'contact_page');
        } catch (\Exception $e) {
            session()->flash('error', 'Maaf, terjadi kesalahan. Silakan coba lagi atau hubungi kami langsung.');
        }
    }

    public function render()
    {
        return view('livewire.kontak');
    }
}
