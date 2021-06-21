<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="h1 align-center mt-3">
                {{ __('Backoffice Groupe MO') }}
            </h1>
        </div>
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>
                    </a>
                </div>

                <!-- Navigation Links -->
                <!-- Nav Agence -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="center" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <div>
                                    <svg fill="grey" height="48" viewBox="0 0 128 128" width="48"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g>
                                            <path
                                                d="m78.777 37.021a14.777 14.777 0 1 0 -14.777 14.779 14.795 14.795 0 0 0 14.777-14.779zm-26.054 0a11.277 11.277 0 1 1 11.277 11.279 11.29 11.29 0 0 1 -11.277-11.279z"/>
                                            <path
                                                d="m123.328 121.069-14.266-37.4a1.751 1.751 0 0 0 -1.635-1.126h-27c.165-.269.329-.53.494-.8 10.389-17.2 15.617-32.246 15.542-44.714a32.464 32.464 0 0 0 -64.928-.011c-.075 12.479 5.153 27.527 15.542 44.725.165.273.329.534.494.8h-27a1.751 1.751 0 0 0 -1.635 1.126l-14.264 37.4a1.748 1.748 0 0 0 1.635 2.374h115.386a1.748 1.748 0 0 0 1.635-2.374zm-88.292-84.048a28.964 28.964 0 1 1 57.928.01c.15 24.858-23.09 55.517-28.964 62.869-5.874-7.349-29.115-38-28.964-62.879zm27.631 66.779a1.75 1.75 0 0 0 2.666 0 185.716 185.716 0 0 0 12.9-17.759h27.987l2.24 5.875-54.691 19.451-19.494-25.329h15.49a185.716 185.716 0 0 0 12.902 17.762zm-8.959 11.3h.01l32.627-11.6 12.655 16.443h-58.9zm-31.93-29.062h8.08l20.442 26.562-20.643 7.342h-20.81zm81.643 33.905-13.609-17.682 19.9-7.077 9.443 24.759z"/>
                                        </g>
                                    </svg>
                                    {{  __('Agences')  }}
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
                            <x-dropdown-link :href="route('agence-manage')">
                                {{ __('Manage agences') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('add-agence')">
                                {{ __('Nouvelle agence') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Nav Activity -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="center" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <div>
                                    <svg fill="grey" xmlns="http://www.w3.org/2000/svg"
                                         version="1.1" width="48" height="48" x="0" y="0" viewBox="0 0 64 64" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
<g xmlns="http://www.w3.org/2000/svg" id="work_time" data-name="work time">
    <path d="M36.535,4H45V2H36a1,1,0,0,0-.832.445l-2,3,1.664,1.11Z" data-original="#000000" style="" class=""/>
    <path d="M27.465,60H19v2h9a1,1,0,0,0,.832-.445l2-3-1.664-1.11Z" data-original="#000000" style="" class=""/><path d="M43,24a18.779,18.779,0,0,0-9.857,2.78l-.519-.727a14.1,14.1,0,0,0,.581-1.407l3.96-.66A1,1,0,0,0,38,23V17a1,1,0,0,0-.835-.986l-3.96-.66a14.1,14.1,0,0,0-.581-1.407l2.332-3.265a1,1,0,0,0-.107-1.288L30.606,5.151a1,1,0,0,0-1.288-.107L26.053,7.376A14.1,14.1,0,0,0,24.646,6.8l-.66-3.96A1,1,0,0,0,23,2H17a1,1,0,0,0-.986.835l-.66,3.96a14.1,14.1,0,0,0-1.407.581L10.682,5.044a1,1,0,0,0-1.288.107L5.151,9.394a1,1,0,0,0-.107,1.288l2.343,3.28a13.254,13.254,0,0,0-.573,1.389l-3.979.663A1,1,0,0,0,2,17v6a1,1,0,0,0,.835.986l3.978.663a14.849,14.849,0,0,0,.563,1.4L5.044,29.318a1,1,0,0,0,.107,1.288l4.243,4.243a1,1,0,0,0,1.288.107l3.265-2.332a14.1,14.1,0,0,0,1.407.581l.66,3.96A1,1,0,0,0,17,38h6a1,1,0,0,0,.986-.835l.66-3.96a14.1,14.1,0,0,0,1.407-.581l.727.519A18.779,18.779,0,0,0,24,43,19,19,0,1,0,43,24ZM25.668,30.577a11.966,11.966,0,0,1-2.2.908,1,1,0,0,0-.7.793L22.153,36H17.847l-.62-3.722a1,1,0,0,0-.7-.793,11.966,11.966,0,0,1-2.2-.908,1,1,0,0,0-1.054.067l-3.07,2.192L7.164,29.792l2.192-3.07a1,1,0,0,0,.067-1.054A13.512,13.512,0,0,1,8.5,23.423a1,1,0,0,0-.777-.65L4,22.153V17.847l3.722-.62a1,1,0,0,0,.777-.65,16.4,16.4,0,0,1,.947-2.289,1,1,0,0,0-.09-1.01l-2.192-3.07,3.044-3.044,3.07,2.192a1,1,0,0,0,1.054.067,11.966,11.966,0,0,1,2.2-.908,1,1,0,0,0,.7-.793L17.847,4h4.306l.62,3.722a1,1,0,0,0,.7.793,11.966,11.966,0,0,1,2.2.908,1,1,0,0,0,1.054-.067l3.07-2.192,3.044,3.044-2.192,3.07a1,1,0,0,0-.067,1.054,11.966,11.966,0,0,1,.908,2.2,1,1,0,0,0,.793.7l3.722.62v4.306l-3.722.62a1,1,0,0,0-.793.7,11.966,11.966,0,0,1-.908,2.2,1,1,0,0,0,.067,1.054l2.192,3.07-3.044,3.044-3.07-2.192A1,1,0,0,0,25.668,30.577ZM44,59.949V57H42v2.949A16.994,16.994,0,0,1,26.051,44H29V42H26.037a16.748,16.748,0,0,1,2.372-7.693l.909.649a1,1,0,0,0,1.288-.107l4.243-4.243a1,1,0,0,0,.107-1.288l-.649-.909A16.748,16.748,0,0,1,42,26.037V29h2V26.051A16.994,16.994,0,0,1,59.949,42H57v2h2.949A16.994,16.994,0,0,1,44,59.949Z" data-original="#000000" style="" class=""/>
    <path d="M44,31H42V43a1,1,0,0,0,1,1h8V42H44Z" data-original="#000000" style="" class=""/>
    <path d="M25,17H21V11a1,1,0,0,0-1.91-.414l-5,11A1,1,0,0,0,15,23h4v6a1,1,0,0,0,.788.978A1.025,1.025,0,0,0,20,30a1,1,0,0,0,.91-.586l5-11A1,1,0,0,0,25,17Zm-4,7.383V22a1,1,0,0,0-1-1H16.553L19,15.617V18a1,1,0,0,0,1,1h3.447Z" data-original="#000000" style="" class=""/>
    <rect x="19" y="6" width="2" height="2" data-original="#000000" style="" class=""/>
    <rect x="9.808" y="9.808" width="2" height="2" transform="translate(-4.477 10.808) rotate(-45)" data-original="#000000" style="" class=""/>
    <rect x="6" y="19" width="2" height="2" data-original="#000000" style="" class=""/>
    <rect x="9.808" y="28.192" width="2" height="2" transform="translate(-17.477 16.192) rotate(-45)" data-original="#000000" style="" class=""/>
    <rect x="19" y="32" width="2" height="2" data-original="#000000" style="" class=""/>
    <rect x="28.192" y="28.192" width="2" height="2" transform="translate(-12.092 29.192) rotate(-45)" data-original="#000000" style="" class=""/>
    <rect x="32" y="19" width="2" height="2" data-original="#000000" style="" class=""/>
    <rect x="28.192" y="9.808" width="2" height="2" transform="translate(0.908 23.808) rotate(-45)" data-original="#000000" style="" class=""/>
    <path d="M53,7a4,4,0,1,0,4,4A4,4,0,0,0,53,7Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,53,13Z" data-original="#000000" style="" class=""/>
    <path d="M61.243,8.03l-.669-.167.355-.591a1,1,0,0,0-.151-1.222L57.95,3.222a1,1,0,0,0-1.222-.151l-.591.355-.167-.669A1,1,0,0,0,55,2H51a1,1,0,0,0-.97.757l-.167.669-.591-.355a1,1,0,0,0-1.222.151L45.222,6.05a1,1,0,0,0-.151,1.222l.355.591-.669.167A1,1,0,0,0,44,9v4a1,1,0,0,0,.757.97l.669.167-.355.591a1,1,0,0,0,.151,1.222l2.828,2.828a1,1,0,0,0,1.222.151l.591-.355.167.669A1,1,0,0,0,51,20h4a1,1,0,0,0,.97-.757l.167-.669.591.355a1,1,0,0,0,1.222-.151l2.828-2.828a1,1,0,0,0,.151-1.222l-.355-.591.669-.167A1,1,0,0,0,62,13V9A1,1,0,0,0,61.243,8.03ZM60,12.219l-1.221.3a1,1,0,0,0-.614,1.485l.647,1.079-1.724,1.724-1.079-.647a1,1,0,0,0-1.485.614L54.219,18H51.781l-.3-1.221a1,1,0,0,0-1.485-.614l-1.079.647-1.724-1.724.647-1.079a1,1,0,0,0-.614-1.485L46,12.219V9.781l1.221-.3a1,1,0,0,0,.614-1.485l-.647-1.079,1.724-1.724,1.079.647a1,1,0,0,0,1.485-.615l.3-1.22h2.438l.3,1.22a1,1,0,0,0,1.485.615l1.079-.647,1.724,1.724-.647,1.079a1,1,0,0,0,.614,1.485l1.221.3Z" data-original="#000000" style="" class=""/>
    <path d="M11,49a4,4,0,1,0,4,4A4,4,0,0,0,11,49Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,11,55Z" data-original="#000000" style="" class=""/>
    <path d="M18.929,56.728l-.355-.591.669-.167A1,1,0,0,0,20,55V51a1,1,0,0,0-.757-.97l-.669-.167.355-.591a1,1,0,0,0-.151-1.222L15.95,45.222a1,1,0,0,0-1.222-.151l-.591.355-.167-.669A1,1,0,0,0,13,44H9a1,1,0,0,0-.97.757l-.167.669-.591-.355a1,1,0,0,0-1.222.151L3.222,48.05a1,1,0,0,0-.151,1.222l.355.591-.669.167A1,1,0,0,0,2,51v4a1,1,0,0,0,.757.97l.669.167-.355.591a1,1,0,0,0,.151,1.222L6.05,60.778a1,1,0,0,0,1.222.151l.591-.355.167.669A1,1,0,0,0,9,62h4a1,1,0,0,0,.97-.757l.167-.669.591.355a1,1,0,0,0,1.222-.151l2.828-2.828A1,1,0,0,0,18.929,56.728ZM18,54.219l-1.221.3a1,1,0,0,0-.614,1.485l.647,1.079-1.724,1.724-1.079-.647a1,1,0,0,0-1.485.614L12.219,60H9.781l-.3-1.221a1,1,0,0,0-1.485-.614l-1.079.647L5.188,57.088l.647-1.079a1,1,0,0,0-.614-1.485L4,54.219V51.781l1.221-.3a1,1,0,0,0,.614-1.485l-.647-1.079,1.724-1.724,1.079.647a1,1,0,0,0,1.485-.615l.3-1.22h2.438l.3,1.22a1,1,0,0,0,1.485.615l1.079-.647,1.724,1.724-.647,1.079a1,1,0,0,0,.614,1.485l1.221.3Z" data-original="#000000" style="" class=""/>
</g></svg>                                    {{  __('Activités')  }}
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
                            <x-dropdown-link :href="route('activity-manage')">
                                {{ __('Manage activités') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('add-activity')">
                                {{ __('Nouvelle activité') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Nav Header -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="center" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <div>
                                    <svg fill="grey" id="Capa_1" enable-background="new 0 0 512.003 512.003" height="48"
                                         viewBox="0 0 512.003 512.003" width="48" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="m511.045 374.814c-6.926-12.371-20.036-20.056-34.214-20.056h-4.09v-244.237c0-21.631-17.599-39.23-39.23-39.23h-355.019c-21.632 0-39.23 17.599-39.23 39.23v244.237h-4.09c-14.178 0-27.288 7.685-34.214 20.056-2.024 3.614-.734 8.185 2.88 10.208 2.43 1.572 7.701 1.195 10.208-2.88 4.277-7.639 12.372-12.384 21.126-12.384h71.54l-30.904 30.904c-4.438 4.438-6.883 10.34-6.883 16.617s2.445 12.179 6.883 16.617c.03.03.061.06.091.09 4.872 4.708 10.675 6.726 16.302 6.726 6.342 0 12.46-2.566 16.759-6.735.027-.027.055-.054.082-.081l53.584-53.584v9.521c0 12.958 10.542 23.5 23.5 23.5s23.5-10.542 23.5-23.5v-66.185c.087-5.219-1.612-10.207-4.821-14.312h105.071c4.142 0 7.5-3.358 7.5-7.5v-33.079c0-4.142-3.358-7.5-7.5-7.5h-107.748c-4.142 0-7.5 3.358-7.5 7.5v32.965c-2.715-1.078-5.599-1.653-8.503-1.644h-66.254c-12.958 0-23.5 10.542-23.5 23.5s10.542 23.5 23.5 23.5h9.521l-7.68 7.68h-34.72v-167.003h275.8c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5h-275.8v-21.35c0-1.5 1.22-2.72 2.72-2.72h333.11c1.5 0 2.72 1.22 2.72 2.72v21.35h-26.708c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h26.708v167.003h-187.46c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h238.749c8.754 0 16.849 4.745 21.126 12.384 2.141 2.767 5.247 5.201 10.208 2.88 3.615-2.023 4.904-6.594 2.88-10.208zm-301.417-98.557h92.746v18.079h-92.746zm-89.757 55.821c-4.687 0-8.5-3.813-8.5-8.5s3.813-8.5 8.5-8.5h66.283.025c2.131 0 4.488 1.052 6.158 2.75 1.074 1.091 2.342 2.949 2.289 5.598-.001.051-.001.102-.001.152v66.254c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5v-27.627c0-3.034-1.827-5.768-4.63-6.929-2.355-.975-5.003-.663-7.065.731-.02.014-.042.025-.062.039-.137.094-.269.195-.4.299-.194.151-.381.312-.559.481-.028.027-.061.048-.088.076l-.047.047c-.004.004-.009.009-.013.013l-66.279 66.278c-2.459 2.352-7.967 3.958-12.113.004-1.577-1.6-2.445-3.716-2.445-5.965 0-2.271.884-4.405 2.49-6.01l43.672-43.672c.025-.025.05-.049.074-.074l22.641-22.641c2.145-2.145 2.787-5.371 1.626-8.173-1.161-2.803-3.896-4.63-6.929-4.63h-27.627zm320.67-151.823v-28.85-.003c0-9.771-7.949-17.72-17.72-17.72h-333.11c-9.771 0-17.72 7.949-17.72 17.72v.003 28.85 174.503h-17.73v-244.237c0-13.36 10.87-24.23 24.23-24.23h355.02c13.361 0 24.23 10.87 24.23 24.23v244.237h-17.2z"/>
                                        <path
                                            d="m404.14 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.303-7.379-7.379-7.379z"/>
                                        <path
                                            d="m429.203 105.507c-4.075 0-7.379 3.304-7.379 7.379s3.304 7.379 7.379 7.379 7.379-3.304 7.379-7.379c0-4.076-3.304-7.379-7.379-7.379z"/>
                                        <path
                                            d="m140.583 105.385h-59.794c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h59.794c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/>
                                        <path
                                            d="m348.303 210.289c0-4.142-3.358-7.5-7.5-7.5h-169.603c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h169.604c4.141 0 7.499-3.358 7.499-7.5z"/>
                                        <path
                                            d="m208.271 230.552c-4.142 0-7.5 3.358-7.5 7.5s3.358 7.5 7.5 7.5h95.46c4.142 0 7.5-3.358 7.5-7.5s-3.358-7.5-7.5-7.5z"/>
                                    </svg>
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
                                {{ __('Manage header') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('add-tab')">
                                {{ __('Nouvel onglet') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-right sm:ml-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex align-items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <div>
                                    <svg fill="grey" xmlns="http://www.w3.org/2000/svg" id="Icons" viewBox="0 0 74 74"
                                         width="45" height="45">
                                        <path
                                            d="M40.925,72h-7.85a2.006,2.006,0,0,1-1.982-1.735l-.812-6.083a27.771,27.771,0,0,1-7.748-3.213L17.655,64.7a2.005,2.005,0,0,1-2.629-.175L9.477,58.974A2.006,2.006,0,0,1,9.3,56.345l3.731-4.878a27.708,27.708,0,0,1-3.214-7.749l-6.082-.811A2.007,2.007,0,0,1,2,40.924V33.076a2.007,2.007,0,0,1,1.736-1.983l6.082-.811a27.708,27.708,0,0,1,3.214-7.749L9.3,17.655a2.005,2.005,0,0,1,.175-2.629l5.549-5.549A2.007,2.007,0,0,1,17.655,9.3l4.878,3.729a27.771,27.771,0,0,1,7.748-3.213l.812-6.083A2.006,2.006,0,0,1,33.075,2h7.85a2.006,2.006,0,0,1,1.982,1.735l.812,6.083a27.771,27.771,0,0,1,7.748,3.213L56.345,9.3a2,2,0,0,1,2.629.175l5.549,5.549a2.006,2.006,0,0,1,.176,2.629l-3.731,4.878a27.708,27.708,0,0,1,3.214,7.749l6.082.811A2.007,2.007,0,0,1,72,33.076v7.848a2.007,2.007,0,0,1-1.736,1.983l-6.082.811a27.708,27.708,0,0,1-3.214,7.749l3.73,4.878a2.005,2.005,0,0,1-.175,2.629l-5.549,5.549a2,2,0,0,1-2.629.175l-4.878-3.729a27.771,27.771,0,0,1-7.748,3.213l-.812,6.083A2.006,2.006,0,0,1,40.925,72ZM22.475,58.754a1.006,1.006,0,0,1,.539.158A25.775,25.775,0,0,0,31.4,62.388a1,1,0,0,1,.777.844l.9,6.768h7.85l.9-6.768a1,1,0,0,1,.777-.844,25.775,25.775,0,0,0,8.382-3.476,1,1,0,0,1,1.147.048l5.427,4.149,5.549-5.549L58.96,52.133a1,1,0,0,1-.049-1.146A25.782,25.782,0,0,0,62.388,42.6a1,1,0,0,1,.844-.777l6.768-.9V33.076l-6.768-.9a1,1,0,0,1-.844-.777,25.782,25.782,0,0,0-3.477-8.383,1,1,0,0,1,.049-1.146l4.15-5.427-5.55-5.549L52.133,15.04a1,1,0,0,1-1.147.048A25.775,25.775,0,0,0,42.6,11.612a1,1,0,0,1-.777-.844L40.925,4h-7.85l-.9,6.768a1,1,0,0,1-.777.844,25.775,25.775,0,0,0-8.382,3.476,1,1,0,0,1-1.147-.048L16.44,10.891,10.891,16.44l4.149,5.427a1,1,0,0,1,.049,1.146A25.782,25.782,0,0,0,11.612,31.4a1,1,0,0,1-.844.777L4,33.076v7.848l6.768.9a1,1,0,0,1,.844.777,25.782,25.782,0,0,0,3.477,8.383,1,1,0,0,1-.049,1.146L10.89,57.56l5.55,5.549,5.427-4.149A1,1,0,0,1,22.475,58.754Z"/>
                                        <path
                                            d="M37,58A21,21,0,1,1,58,37,21.024,21.024,0,0,1,37,58Zm0-40A19,19,0,1,0,56,37,19.021,19.021,0,0,0,37,18Z"/>
                                        <path
                                            d="M53.7,49a1,1,0,0,1-.837-.451,18.994,18.994,0,0,0-31.728,0,1,1,0,0,1-1.672-1.1,20.994,20.994,0,0,1,35.072,0A1,1,0,0,1,53.7,49Z"/>
                                        <path
                                            d="M37,40a7.5,7.5,0,1,1,7.5-7.5A7.508,7.508,0,0,1,37,40Zm0-13a5.5,5.5,0,1,0,5.5,5.5A5.506,5.506,0,0,0,37,27Z"/>
                                    </svg>
                                    {{ Auth::user()->name }}</div>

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
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf

                                <x-dropdown-link :href="route('changePassword')">
                                    {{ __('Modifier mot de passe') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-right sm:hidden">
                    <button @click="open = ! open"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                  stroke-linecap="round"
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
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('agence-manage')">
                        {{ __('Manage agence') }}
                    </x-responsive-nav-link>
                </div>
            </div>
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('header-manage')">
                        {{ __('Manage header') }}
                    </x-responsive-nav-link>
                </div>
            </div>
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
                            {{ __('Déconnexion') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('changePassword')">
                            {{ __('Modifier mot de passe') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
</nav>
