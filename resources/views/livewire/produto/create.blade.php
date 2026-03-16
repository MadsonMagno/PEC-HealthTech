<div>
    <x-page-form title="Novo Produto">



        <x-input wire:model.defer="produto.nome" label="Nome"  />
        <x-input wire:model.defer="produto.codigo_sku" label="Codigo sku" />
        <x-input wire:model.defer="produto.unidade" label="Unidade" />
        <x-native-select
            label="Formato"
            placeholder="Selecione um Formato"
            :options="['Simples', 'Composto']"
            wire:model.defer="produto.formato"
        />
        <x-native-select
            label="Formato"
            placeholder="Selecione um Tipo"
            :options="['Produto', 'Serviço']"
            wire:model.defer="produto.tipo"
        />

        <x-toggle wire:model.defer="produto.status" label="Ativo?" />

        <x-inputs.currency label="Preço Venda" placeholder="Preço Venda" wire:model.defer="produto.preco_venda" />

    </x-page-form>
</div>
