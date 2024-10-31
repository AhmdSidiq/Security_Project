<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Simulation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('feedback'))
                        <div class="mb-4 p-4 bg-blue-100 text-blue-800 rounded">
                            {{ session('feedback') }}
                        </div>
                    @endif

                    <form action="{{ route('simulation.submit') }}" method="POST">
                        @csrf

                        <div>
                            <label for="email_phishing" class="block text-sm font-medium text-gray-700">
                                Which of the following is a phishing email?
                            </label>
                            <div class="mt-1">
                                <input type="radio" id="email1" name="phishing_email" value="email1" class="mr-2">
                                <label for="email1">"Congratulations! You have won a cash prize. Click here to claim."</label>
                            </div>
                            <div class="mt-1">
                                <input type="radio" id="email2" name="phishing_email" value="email2" class="mr-2">
                                <label for="email2">"Account Update: Please verify your information."</label>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">
                                Submit
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
