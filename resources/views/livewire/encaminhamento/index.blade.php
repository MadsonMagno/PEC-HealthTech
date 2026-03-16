<div>

    <x-page-header title="Encaminhamentos">
        <x-datetime-picker
                        placeholder="{{date('d/m/Y')}}"
                        without-time="true"
                        wire:model="data"
                    />
    </x-page-header>



    <div>



<div class="border-b border-gray-200 dark:border-gray-700" style="padding-left: 80px">
    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">



        <li class="mr-2">
            @if($tipo == 'Consulta')
                <a href="#" wire:click.prevent="setTipo('Consulta')" class="inline-flex p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 group">
                    <svg aria-hidden="true" class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path></svg>Consultas
                </a>
            @else
                <a href="#" wire:click.prevent="setTipo('Consulta')" class="inline-flex p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 group">
                    <svg aria-hidden="true" class="w-5 h-5 mr-2 text-gray-400 group-hover:text-gray-500 dark:text-gray-500 dark:group-hover:text-gray-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path></svg>Consultas
                </a>
            @endif
        </li>



        <li class="mr-2">

                @if($tipo == 'Exame')
                    <a href="#" wire:click.prevent="setTipo('Exame')" class="inline-flex p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 group" aria-current="page">
                    <svg aria-hidden="true" class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>Exames
                    </a>
                @else
                    <a href="#" wire:click.prevent="setTipo('Exame')" class="inline-flex p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 group" aria-current="page">
                    <svg aria-hidden="true" class="w-5 h-5 mr-2 text-gray-400 group-hover:text-gray-500 dark:text-gray-500 dark:group-hover:text-gray-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>Exames
                    </a>
                @endif

        </li>



    </ul>
</div>




        <x-page-table :registros="$registros" :tipo="$tipo" search="true" buttons="true">

            <x-slot:filters>

                @if($tipo == 'Consulta')

                    <x-native-select
                        :options="['Todos','Alergologia','Anestesilogia','Angiologia','Cardiologia','Cirurgia Cardiovascular','Cirurgia Geral','Cirurgia Vascular','Clinica Médica','Dermatologia','Ginecologia','Infectologia','Neurocirurgia','Neurologia','Nutrição','Oftalmologia','Ortopedia','Otorrinolaringologia','Pediatria','Pneumologia','Psiquiatria','Reumatologia','Urologia','Oncologia','Hematologia','Cirurgia Oncologica','Cirurgia Cabeça e Pescoço','Cirurgia Torácica','Mastologia']"
                        wire:model="consulta"
                    />


                @else

                <x-native-select

                    :options="['Todos','Laboratorio', 'Radiografia','Ultrasonografia','Ressonancia Magnetica','Mamografia','Hemodinamica','Cardiologia','Radioscopia','Endoscopia Digestiva E Peroral','Laboratorio Patologia Clinica','Densitometria Ossea','Neurologia','Tomografia Computadorizada']"
                    wire:model="exame"
                    />

                @endif

            </x-slot:filters>


            <x-slot:header>
                @if(Auth::user()->role == 'Colaborador' or Auth::user()->is_admin())
                    <th scope="col" class="px-4 py-3">Clinica</th>
                @endif
                <th scope="col" class="px-4 py-3">Paciente</th>
                <th scope="col" class="px-4 py-3">Telefone</th>
                <th scope="col" class="px-4 py-3">Convênio</th>
                <th scope="col" class="px-4 py-3">Tipo</th>
                <th scope="col" class="px-4 py-3">Especialidade/Exame</th>
            </x-slot:header>

            @foreach($registros as $key => $registro)
            <x-slot :name="'b'.$key">
                @if(Auth::user()->role == 'Colaborador' or Auth::user()->is_admin())
                    <td class="px-4 py-3">{{$registro->user->name}}</td>
                @endif
                <td class="px-4 py-3">{{$registro->nome}}</td>
                <td class="px-4 py-3">{{$registro->telefone}}</td>
                <td class="px-4 py-3">{{$registro->convenio}}</td>
                <td class="px-4 py-3">{{$registro->tipo}}</td>
                <td class="px-4 py-3">{{$registro->tipo == 'Exame' ? $registro->exame : $registro->especialidade}}</td>
            </x-slot>
            @endforeach

        </x-page-table>

    </div>
    </div>
