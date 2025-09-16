<?php

namespace App\Livewire;

use Livewire\Component;

class Beranda extends Component
{
    protected $layout = 'layouts.app';

    public function render()
    {
        return view('livewire.beranda');
    }
}
