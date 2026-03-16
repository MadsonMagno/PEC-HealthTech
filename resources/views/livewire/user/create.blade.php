<div>
    <x-page-form title="Novo Usuário">

        <x-input wire:model.defer="user.name" label="Nome"  />
        <x-input wire:model.defer="user.email" label="Email" />
        <x-native-select
            label="Pefil"
            placeholder="Selecione um perfil"
            :options="['Colaborador', 'Externo']"
            wire:model.defer="user.role"
        />

    </x-page-form>
</div>
