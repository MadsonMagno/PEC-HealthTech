<x-app-layout>

    <x-page-header title="Encaminhamento de Pacientes">
        {{-- <x-button icon="plus" cyan  label="Salvar" wire:click="$set('createModal', true)" /> --}}
    </x-page-header>

    <div class="py-4 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 dark:bg-gray-800">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg dark:bg-gray-800">
                @livewire('encaminhamento.create')
            </div>
        </div>
    </div>
</x-app-layout>
