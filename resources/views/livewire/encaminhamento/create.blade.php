<div>

    <section class="bg-white dark:bg-gray-900">
        <div class="max-w-2xl px-2 py-8 mx-auto lg:py-16">
            {{-- <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Novo Encaminhamento</h2> --}}
            <form  wire:submit.prevent="save">



                <div class="grid gap-3 mb-5 sm:grid-cols-2 sm:gap-6 sm:mb-5">

                    <x-native-select
                    label="Tipo de Encaminhamento"
                    :options="['Consulta','Exame']"
                    wire:model.defer="encaminhamento.tipo"
                    wire:change="setTipo"
                    />

                @if($tipo == 'Consulta')

                    <x-native-select
                        label="Especialidade"
                        :options="['Selecione','Alergologia','Anestesilogia','Angiologia','Cardiologia','Cirurgia Cardiovascular','Cirurgia Geral','Cirurgia Vascular','Clinica Médica','Dermatologia','Ginecologia','Infectologia','Neurocirurgia','Neurologia','Nutrição','Oftalmologia','Ortopedia','Otorrinolaringologia','Pediatria','Pneumologia','Psiquiatria','Reumatologia','Urologia','Oncologia','Hematologia','Cirurgia Oncologica','Cirurgia Cabeça e Pescoço','Cirurgia Torácica','Mastologia']"
                        wire:model.defer="encaminhamento.especialidade"
                        />

                    @else

                    <x-native-select
                    label="Tipo de Exame"
                    :options="['Selecione','Laboratorio', 'Radiografia','Ultrasonografia','Ressonancia Magnetica','Mamografia','Hemodinamica','Cardiologia','Radioscopia','Endoscopia Digestiva E Peroral','Laboratorio Patologia Clinica','Densitometria Ossea','Neurologia','Tomografia Computadorizada']"
                    wire:model.defer="encaminhamento.exame"
                    />



                    @endif

                </div>

                <hr>

                <div class="grid gap-3 mt-3 mb-3 sm:grid-cols-2 sm:gap-6 sm:mb-5">
                    <x-inputs.maskable mask="###.###.###-##" wire:model.defer="encaminhamento.cpf" label="CPF" wire:blur="getPaciente" />
                    <x-input wire:model.defer="encaminhamento.nome" label="Nome"  />
                    <x-inputs.phone mask="['(##) #####-####']" wire:model.defer="encaminhamento.telefone" label="Telefone" />
                    <x-input type="email" wire:model.defer="encaminhamento.email" label="Email" />
                    <x-input wire:model.defer="encaminhamento.convenio" label="Convenio" />




                    {{-- <x-input wire:model.defer="encaminhamento.especialidade" label="Especialidade" /> --}}
                </div>

                <div class="sm:col-span-2">
                    <x-textarea wire:model.defer="encaminhamento.observacoes" label="Observações"  />
                </div>

                <div class="sm:col-span-2 pt-5">
                    <button type="submit" class="text-white w-full justify-center bg-cyan-700 hover:bg-cyan-800 focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-cyan-600 dark:hover:bg-cyan-700 dark:focus:ring-cyan-800">
                        Salvar
                    </button>
                </div>

            </form>
        </div>
      </section>



</div>
