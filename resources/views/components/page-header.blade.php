<div>
    <header class="bg-white shadow dark:bg-gray-800 dark:text-white">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
                    {{ $title }}
                </h2>
                <div
                    class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                    {{ $slot}}
                </div>

            </div>

        </div>
    </header>
</div>
