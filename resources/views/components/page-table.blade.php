<div>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 min-h-screen">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                @if($search)
                <div
                    class="flex flex-col md:flex-row justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">

                    <div class="flex flex-col md:flex-row justify-between">


                    {{$filters ?? ''}}



                    @if( url()->full() != route('usuario.index'))

                    <div class="ml-4 pt-2">
                    <x-toggle label="Exibir Arquivados?" wire:model="arquivados" />
                    </div>

                    @endif

                    </div>

                    {{-- <x-datetime-picker
                        placeholder="{{date('d/m/Y')}}"
                        without-time="true"
                        wire:model="data"
                    /> --}}
                    <x-input icon="search" wire:model="search"  placeholder="Pesquisar" />


                </div>




                @endif
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                @if($select)
                                <th scope="col" class="p-4">
                                    <div class="flex items-center">
                                        <input id="checkbox-all" type="checkbox" class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-cyan-600 focus:ring-cyan-500 dark:focus:ring-cyan-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <label for="checkbox-all" class="sr-only">checkbox</label>
                                    </div>
                                </th>
                                @endif

                                {{$header}}

                                @if($actions)
                                <th scope="col" class="px-4 py-3 sr-only">
                                    <span>Opções</span>
                                </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($registros as $key => $registro)

                            @php
                                $nameSlot = 'b'.$key;
                            @endphp

                                <tr class="{{$registro->deleted_at == '' ? '' : 'bg-red-100' }} border-b dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700">

                                    @if($select)
                                    <td class="w-4 px-4 py-3">
                                        <div class="flex items-center">
                                            <input id="checkbox-table-search-1" type="checkbox" onclick="event.stopPropagation()" class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-cyan-600 focus:ring-cyan-500 dark:focus:ring-cyan-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="checkbox-table-search-1" class="sr-only">checkbox</label>
                                        </div>
                                    </td>
                                    @endif

                                    {{ $$nameSlot }}



                                    <td class="px-4 py-3 flex items-center justify-end">

                                        {{-- <x-dropdown.item icon="pencil" label="Editar"  wire:click="editar({{$registro->id}})" /> --}}

                                            @if($actions and Auth::user()->role != 'Externo' and $registro->deleted_at == null)

                                        <x-button outline negative xs  icon="clipboard-check" label="Arquivar" x-on:confirm="{
                                            title: 'Tem certeza que deseja arquivar este registro?',
                                            icon: 'error',
                                            accept: {
                                                label  : 'Sim, Arquivar',
                                                method : 'delete',
                                                params : {{$registro->id}},
                                            },
                                            reject: {
                                                label  : 'Não, Cancelar',
                                            },
                                        }" />
                                        @endif


                                    </td>


                                </tr>

                            @endforeach

                            @if(!count($registros))
                            <tr >

                                <td colspan="7" style="padding: 80px">

                                    <div class="text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">Sem Registros</h3>
                                        <p class="mt-1 text-sm text-gray-500">Não foi localizado registros para exibição</p>
                                        <div class="mt-6">

                                        </div>
                                    </div>

                                </td>

                            </tr>
                            @endif


                        </tbody>
                    </table>
                </div>
                <div class="p-6">
                    {{$registros->links()}}
                </div>


            </div>
        </div>
    </section>
</div>
