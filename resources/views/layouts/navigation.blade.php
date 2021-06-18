<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>
                    </a>
                </div>
                <!-- Navigation Links -->
                <!-- Nav Header -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="center" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <div>
                                    <svg fill="grey" id="Capa_1" enable-background="new 0 0 512.003 512.003" height="48" viewBox="0 0 512.003 512.003" width="48" xmlns="http://www.w3.org/2000/svg"><g><g><path d="m511.045 374.814c-6.926-12.371-20.036-20.056-34.214-20.056h-4.09v-244.237c0-21.631-17.599-39.23-39.23-39.23h-355.019c-21.632 0-39.23 17.599-39.23 39.23v244.237h-4.09c-14.178 0-27.288 7.685-34.214 20.056-2.024 3.614-.734 8.185 2.88 10.208 2.43 1.572 7.701 1.195 10.208-2.88 4.277-7.639 12.372-12.384 21.126-12.384h71.54l-30.904 30.904c-4.438 4.438-6.883 10.34-6.883 16.617s2.445 12.179 6.883 16.617c.03.03.061.06.091.09 4.872 4.708 10.675 6.726 16.302 6.726 6.342 0 12.46-2.566 16.759-6.735.027-.027.055-.054.082-.081l53.584-53.584v9.521c0 12.958 10.542 23.5 23.5 23.5s23.5-10.542 23.5-23.5v-66.185c.087-5.219-1.612-10.207-4.821-14.312h105.071c4.142 0 7.5-3.358 7.5-7.5v-33.079c0-4.142-3.358-7.5-7.5-7.5h-107.748c-4.142 0-7.5 3.358-7.5 7.5v32.965c-2.715-1.078-5.599-1.653-8.503-1.644h-66.254c-12.958 0-23.5 10.542-23.5 23.5s10.542 23.5 23.5 23.5h9.521l-7.68 7.68h-34.72v-167.003h275.8c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5h-275.8v-21.35c0-1.5 1.22-2.72 2.72-2.72h333.11c1.5 0 2.72 1.22 2.72 2.72v21.35h-26.708c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h26.708v167.003h-187.46c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h238.749c8.754 0 16.849 4.745 21.126 12.384 2.141 2.767 5.247 5.201 10.208 2.88 3.615-2.023 4.904-6.594 2.88-10.208zm-301.417-98.557h92.746v18.079h-92.746zm-89.757 55.821c-4.687 0-8.5-3.813-8.5-8.5s3.813-8.5 8.5-8.5h66.283.025c2.131 0 4.488 1.052 6.158 2.75 1.074 1.091 2.342 2.949 2.289 5.598-.001.051-.001.102-.001.152v66.254c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5v-27.627c0-3.034-1.827-5.768-4.63-6.929-2.355-.975-5.003-.663-7.065.731-.02.014-.042.025-.062.039-.137.094-.269.195-.4.299-.194.151-.381.312-.559.481-.028.027-.061.048-.088.076l-.047.047c-.004.004-.009.009-.013.013l-66.279 66.278c-2.459 2.352-7.967 3.958-12.113.004-1.577-1.6-2.445-3.716-2.445-5.965 0-2.271.884-4.405 2.49-6.01l43.672-43.672c.025-.025.05-.049.074-.074l22.641-22.641c2.145-2.145 2.787-5.371 1.626-8.173-1.161-2.803-3.896-4.63-6.929-4.63h-27.627zm320.67-151.823v-28.85-.003c0-9.771-7.949-17.72-17.72-17.72h-333.11c-9.771 0-17.72 7.949-17.72 17.72v.003 28.85 174.503h-17.73v-244.237c0-13.36 10.87-24.23 24.23-24.23h355.02c13.361 0 24.23 10.87 24.23 24.23v244.237h-17.2z"/><path d="m404.14 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.303-7.379-7.379-7.379z"/><path d="m429.203 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.304-7.379-7.379-7.379z"/><path d="m140.583 105.385h-59.794c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h59.794c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/><path d="m348.303 210.289c0-4.142-3.358-7.5-7.5-7.5h-169.603c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h169.604c4.141 0 7.499-3.358 7.499-7.5z"/><path d="m208.271 230.552c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h95.46c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/></g></g></svg>
                                    {{  __('Header')  }}
                                </div>

                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill="grey"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                                <x-dropdown-link :href="route('header-manage')">
                                    {{ __('Manage tabs') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('add-tab')">
                                    {{ __('Add tab') }}
                                </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Nav ... -->
{{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
{{--                    <x-dropdown align="center" width="48">--}}
{{--                        <x-slot name="trigger">--}}
{{--                            <button--}}
{{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
{{--                                <div>--}}
{{--                                    <svg fill="grey" id="Capa_1" enable-background="new 0 0 512.003 512.003" height="48" viewBox="0 0 512.003 512.003" width="48" xmlns="http://www.w3.org/2000/svg"><g><g><path d="m511.045 374.814c-6.926-12.371-20.036-20.056-34.214-20.056h-4.09v-244.237c0-21.631-17.599-39.23-39.23-39.23h-355.019c-21.632 0-39.23 17.599-39.23 39.23v244.237h-4.09c-14.178 0-27.288 7.685-34.214 20.056-2.024 3.614-.734 8.185 2.88 10.208 2.43 1.572 7.701 1.195 10.208-2.88 4.277-7.639 12.372-12.384 21.126-12.384h71.54l-30.904 30.904c-4.438 4.438-6.883 10.34-6.883 16.617s2.445 12.179 6.883 16.617c.03.03.061.06.091.09 4.872 4.708 10.675 6.726 16.302 6.726 6.342 0 12.46-2.566 16.759-6.735.027-.027.055-.054.082-.081l53.584-53.584v9.521c0 12.958 10.542 23.5 23.5 23.5s23.5-10.542 23.5-23.5v-66.185c.087-5.219-1.612-10.207-4.821-14.312h105.071c4.142 0 7.5-3.358 7.5-7.5v-33.079c0-4.142-3.358-7.5-7.5-7.5h-107.748c-4.142 0-7.5 3.358-7.5 7.5v32.965c-2.715-1.078-5.599-1.653-8.503-1.644h-66.254c-12.958 0-23.5 10.542-23.5 23.5s10.542 23.5 23.5 23.5h9.521l-7.68 7.68h-34.72v-167.003h275.8c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5h-275.8v-21.35c0-1.5 1.22-2.72 2.72-2.72h333.11c1.5 0 2.72 1.22 2.72 2.72v21.35h-26.708c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h26.708v167.003h-187.46c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h238.749c8.754 0 16.849 4.745 21.126 12.384 2.141 2.767 5.247 5.201 10.208 2.88 3.615-2.023 4.904-6.594 2.88-10.208zm-301.417-98.557h92.746v18.079h-92.746zm-89.757 55.821c-4.687 0-8.5-3.813-8.5-8.5s3.813-8.5 8.5-8.5h66.283.025c2.131 0 4.488 1.052 6.158 2.75 1.074 1.091 2.342 2.949 2.289 5.598-.001.051-.001.102-.001.152v66.254c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5v-27.627c0-3.034-1.827-5.768-4.63-6.929-2.355-.975-5.003-.663-7.065.731-.02.014-.042.025-.062.039-.137.094-.269.195-.4.299-.194.151-.381.312-.559.481-.028.027-.061.048-.088.076l-.047.047c-.004.004-.009.009-.013.013l-66.279 66.278c-2.459 2.352-7.967 3.958-12.113.004-1.577-1.6-2.445-3.716-2.445-5.965 0-2.271.884-4.405 2.49-6.01l43.672-43.672c.025-.025.05-.049.074-.074l22.641-22.641c2.145-2.145 2.787-5.371 1.626-8.173-1.161-2.803-3.896-4.63-6.929-4.63h-27.627zm320.67-151.823v-28.85-.003c0-9.771-7.949-17.72-17.72-17.72h-333.11c-9.771 0-17.72 7.949-17.72 17.72v.003 28.85 174.503h-17.73v-244.237c0-13.36 10.87-24.23 24.23-24.23h355.02c13.361 0 24.23 10.87 24.23 24.23v244.237h-17.2z"/><path d="m404.14 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.303-7.379-7.379-7.379z"/><path d="m429.203 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.304-7.379-7.379-7.379z"/><path d="m140.583 105.385h-59.794c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h59.794c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/><path d="m348.303 210.289c0-4.142-3.358-7.5-7.5-7.5h-169.603c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h169.604c4.141 0 7.499-3.358 7.499-7.5z"/><path d="m208.271 230.552c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h95.46c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/></g></g></svg>--}}
{{--                                    {{  __('Header')  }}--}}
{{--                                </div>--}}

{{--                                <div class="ml-1">--}}
{{--                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         viewBox="0 0 20 20">--}}
{{--                                        <path fill="grey"--}}
{{--                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"--}}
{{--                                        />--}}
{{--                                    </svg>--}}
{{--                                </div>--}}
{{--                            </button>--}}
{{--                        </x-slot>--}}

{{--                        <x-slot name="content">--}}
{{--                            <x-dropdown-link :href="route('header-manage')">--}}
{{--                                {{ __('Manage') }}--}}
{{--                            </x-dropdown-link>--}}
{{--                            <x-dropdown-link :href="route('add-tab')">--}}
{{--                                {{ __('Add') }}--}}
{{--                            </x-dropdown-link>--}}
{{--                        </x-slot>--}}
{{--                    </x-dropdown>--}}
{{--                </div>--}}

            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf

                            <x-dropdown-link :href="route('changePassword')">
                                {{ __('Reset Password') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                                           onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('changePassword')">
                        {{ __('Reset Password') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
