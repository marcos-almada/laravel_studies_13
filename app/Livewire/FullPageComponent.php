<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class FullPageComponent extends Component
{

    public $number1;
    public $number2;
    public $sum;

    public function mount($number1 , $number2)
    {
        $this->number1 = $number1;
        $this->number2 = $number2;
        $this->sum = $this->number1 + $this->number2;

    }

    // #[Layout('layouts.new-layout')]
    #[Title('Full Page Component')]

    public function render()
    {
        return view('livewire.full-page-component')->layout('layouts.new-layout');
    }
}
