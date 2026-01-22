<x-layouts.main-layout>
    <div class="display-6 text-center">
        Livewire
    </div>

    <hr>
    {{-- <hr>

    @livewire('counter')

    <hr>

    @php
        $php_value = "Valor em PHP"
    @endphp

    @livewire('inline-component', ['value' => 'Valor passado via parâmetro', 'php_value' => $php_value])

    <br><br><hr>

    @livewire('teste-livewire') --}}

            {{-- @livewire('properties-component', ['value3' => 'Propriedade com valor definido via parâmetro no mount', 'value4' => $value4]) --}}
    @livewire('form-component')

</x-layouts.main-layout>
