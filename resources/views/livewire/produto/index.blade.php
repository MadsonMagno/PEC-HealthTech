<div>

    <x-page-header title="Produtos">
        <x-button icon="plus" cyan  label="Adicionar" wire:click="$set('createModal', true)" />
    </x-page-header>

    <div>
        <x-page-table :registros="$registros" search="true" buttons="true">
            <x-slot:header>
                <th scope="col" class="px-4 py-3">Produto</th>
                <th scope="col" class="px-4 py-3">Codigo</th>
                <th scope="col" class="px-4 py-3">Unidade</th>
                <th scope="col" class="px-4 py-3">Preço</th>
            </x-slot:header>

            @foreach($registros as $key => $registro)
            <x-slot :name="'b'.$key">
                <td class="px-4 py-3">{{$registro->nome}}</td>
                <td class="px-4 py-3">{{$registro->codigo_sku}}</td>
                <td class="px-4 py-3">{{$registro->unidade}}</td>
                <td class="px-4 py-3">{{$registro->preco_venda}}</td>
            </x-slot>
            @endforeach

        </x-page-table>

        @if($createModal)
            @livewire('produto.create',['produto_id' => $produto_id])
        @endif

    </div>
    </div>
