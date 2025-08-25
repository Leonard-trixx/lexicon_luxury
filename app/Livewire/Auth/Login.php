<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email, $password;

    public function login()
    {
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            return redirect('/');
        }

        session()->flash('error', 'Invalid credentials');
    }

    public function render() { return view('livewire.auth.login'); }
}

