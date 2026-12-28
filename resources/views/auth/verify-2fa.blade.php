
<x-app-layout>
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 p-8 bg-white dark:bg-gray-800 rounded-none shadow-md">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                    Verify your identity
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                    Please enter the 6-digit code sent to your email.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 font-medium text-sm text-red-600">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-8 space-y-6" method="POST" action="{{ route('2fa.verify.post') }}">
                @csrf
                <div class="rounded-md shadow-sm">
                    <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Verification Code
                    </label>
                    <input id="code" name="code" type="text" required autofocus
                        class="appearance-none rounded-none relative block w-full px-10 py-2 border border-gray-300 placeholder-gray-400 text-gray-900 dark:text-white dark:bg-gray-900 dark:border-gray-700 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-2 sm:text-sm"
                        placeholder="000000">
                </div>

                <div class="text-center">
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-none text-white bg-gray-900 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        Verify Code
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <form method="POST" action="{{ route('2fa.resend') }}">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-500">
                        Resend code
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

