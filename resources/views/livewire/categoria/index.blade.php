<div>

<x-page-header title="Categoria de Produtos">
    <x-button icon="plus" cyan  label="Adicionar" wire:click="$set('createModal', true)" />
</x-page-header>

<div>
    <x-page-table :registros="$registros" search="true" buttons="true">
        <x-slot:header>
            <th scope="col" class="px-4 py-3">Categoria</th>
            <th scope="col" class="px-4 py-3">Cor</th>
        </x-slot:header>

        @foreach($registros as $key => $registro)
        <x-slot :name="'b'.$key">
            <td class="px-4 py-3">{{$registro->nome}}</td>
            <td class="px-4 py-3"><div style="background-color: {{$registro->cor}}" class="inline-block w-4 h-4 mr-2 rounded-full"></div></td>
        </x-slot>
        @endforeach

    </x-page-table>

    @if($createModal)
        @livewire('categoria.create',['categoria_id' => $categoria_id])
    @endif

</div>
</div>
