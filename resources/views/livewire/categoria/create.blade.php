<div>
    <x-page-form title="Nova Categoria">

        <x-input wire:model.defer="categoria.nome" label="Name" placeholder="Nome"  />

        <x-color-picker wire:model.defer="categoria.cor" label="Selecione uma cor" placeholder="Selecione uma cor" />

    </x-page-form>
</div>

