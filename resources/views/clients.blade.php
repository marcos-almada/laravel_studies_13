<x-layouts.main-layout>


    <div class="display-6 text-center">
        CLIENTES
    </div>

    <hr>

    <p>Lista de clientes</p>

    @foreach ($clientes as $cliente)
        @livewire('cliente-component', ['cliente' => $cliente] , key($cliente['id']))

        {{-- //outra forma --}}
        {{-- <livewire:cliente-component :cliente="$cliente" :key="$cliente['id']"/> --}}

    @endforeach

</x-layouts.main-layout>
