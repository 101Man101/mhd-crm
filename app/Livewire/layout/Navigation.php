<?php

namespace App\Livewire\Layout;

use App\Livewire\Actions\Logout;
use Livewire\Component;

class Navigation extends Component
{
    /**
     * Mengeksekusi proses logout menggunakan class action bawaan Breeze
     */
    public function logout(Logout $logout)
    {
        $logout();

        return $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('layouts.navigation');
    }
}