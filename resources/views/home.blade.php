<x-layout :title="$title">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Hero Section with Animation -->
    <div class="relative overflow-hidden bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white dark:bg-gray-900 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 x-data="{ shown: false }" 
                            x-init="setTimeout(() => shown = true, 500)" 
                            x-show="shown"
                            x-transition:enter="transition ease-out duration-700"
                            x-transition:enter-start="opacity-0 translate-y-12"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Welcome to</span>
                            <span class="block text-indigo-600 dark:text-indigo-400 xl:inline">Our Blog</span>
                        </h1>
                        
                        <p x-data="{ shown: false }" 
                           x-init="setTimeout(() => shown = true, 1000)"
                           x-show="shown"
                           x-transition:enter="transition ease-out duration-700 delay-300"
                           x-transition:enter-start="opacity-0 translate-y-12"
                           x-transition:enter-end="opacity-100 translate-y-0"
                           class="mt-3 text-base text-gray-500 dark:text-gray-400 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Discover amazing stories, insights, and knowledge shared by our community of writers.
                        </p>
                        
                        <div x-data="{ shown: false }"
                             x-init="setTimeout(() => shown = true, 1500)"
                             x-show="shown"
                             x-transition:enter="transition ease-out duration-700 delay-600"
                             x-transition:enter-start="opacity-0 translate-y-12"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="/posts" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                    Start Reading
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10">
                                    Join Us
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        
        <!-- Decorative blob -->
        <div class="absolute inset-y-0 right-0 w-1/2 bg-gray-50 dark:bg-gray-800"
             x-data="{ shown: false }"
             x-init="setTimeout(() => shown = true, 200)"
             x-show="shown"
             x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 translate-x-12"
             x-transition:enter-end="opacity-100 translate-x-0">
            <svg class="absolute inset-0 h-full w-full text-gray-50 dark:text-gray-800" preserveAspectRatio="none" viewBox="0 0 100 100">
                <polygon points="50,0 100,0 50,100 0,100" class="text-white dark:text-gray-900 fill-current"></polygon>
            </svg>
        </div>
    </div>
</x-layout>


