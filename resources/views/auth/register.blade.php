<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name">{{__(key: 'Name')}}<span class="text-red-600">*</span></x-input-label>
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email">{{__('Email')}}<span class="text-red-600">*</span></x-input-label>
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password">{{__('Password')}}<span class="text-red-600">*</span></x-input-label>
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation">{{__('Confirm Password')}}<span class="text-red-600">*</span></x-input-label>
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Professional URL (opcional) -->
        <div class="mt-4">
            <x-input-label for="professional_url" :value="'Contacto Profesional'" />
            <x-text-input id="professional_url" class="block mt-1 w-full" type="url"
                name="professional_url" :value="old('professional_url')" placeholder="https://…" />
            <x-input-error :messages="$errors->get('professional_url')" class="mt-2" />
        </div>

        <!-- Phone (opcional) -->
        <div class="mt-4">
            <x-input-label for="phone" :value="'Teléfono'" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text"
                name="phone" :value="old('phone')" placeholder="+54 370…" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Profile Photo (obligatoria) -->
        <div class="mt-4">
            <x-input-label for="photo">Foto de Perfil<span class="text-red-600">*</span></x-input-label>
            <input id="photo" name="photo" type="file" accept="image/*"
                class="block mt-1 w-full text-sm file:mr-4 file:py-2 file:px-4
                       file:rounded-md file:border-0 file:bg-indigo-600 file:text-white
                       hover:file:bg-indigo-700"
                required>
            <p class="text-xs text-gray-500 mt-1">JPG/PNG/WebP, máx. 2MB.</p>
            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>