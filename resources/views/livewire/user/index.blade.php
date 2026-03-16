<div>

    <x-page-header title="Usuários">
        <x-button icon="plus" cyan  label="Adicionar" wire:click="$set('createModal', true)" />
    </x-page-header>

    <div>
        <x-page-table :registros="$registros" search="true" buttons="true">
            <x-slot:header>
                <th scope="col" class="px-4 py-3">Nome</th>
                <th scope="col" class="px-4 py-3">Email</th>
                <th scope="col" class="px-4 py-3">Pefil</th>
            </x-slot:header>

            @foreach($registros as $key => $registro)
            <x-slot :name="'b'.$key">
                <td class="px-4 py-3">{{$registro->name}}</td>
                <td class="px-4 py-3">{{$registro->email}}</td>
                <td class="px-4 py-3">{{$registro->role}}</td>
            </x-slot>
            @endforeach

        </x-page-table>

        @if($createModal)
            @livewire('user.create',['user_id' => $user_id])
        @endif

    </div>
    </div>

