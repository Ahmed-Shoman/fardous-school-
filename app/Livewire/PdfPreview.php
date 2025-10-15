<?php

namespace App\Livewire;

use Livewire\Component;

class PdfPreview extends Component
{
    public $userId;

    public function render()
    {
        return view('livewire.pdf-preview');
    }
}
