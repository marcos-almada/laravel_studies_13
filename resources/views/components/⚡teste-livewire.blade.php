<?php

use Livewire\Component;

new class extends Component
{
    //
    public $value = 1;

    public function map($value)
    {
        $this->value = $value;
    }

    public function increment()
    {
        $this->value++;
    }

    public function decrement()
    {
        $this->value--;
    }

};
?>

<div>
    {{-- Smile, breathe, and go slowly. - Thich Nhat Hanh --}}


    <h1>Teste Manual - Livewire</h1>

    <hr>

    <div class="bg-secondary d-flex gap-5 justify-content-center">

        <button wire:onclick='decrement' class="btn btn-danger m-2">-</button>
        <h2 class="text-center">{{$value}}</h2>
        <button wire:='increment' class="btn btn-primary m-2">+</button>



    </div>



</div>
