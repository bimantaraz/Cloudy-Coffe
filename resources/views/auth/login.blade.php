<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-display font-bold text-[#6B5437]">Welcome Back</h2>
        <p class="text-[#A0826D] mt-2">Please sign in to your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-[#6B5437] font-medium" />
            <x-text-input id="email"
                class="block mt-2 w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <x-input-label for="password" :value="__('Password')" class="text-[#6B5437] font-medium" />
                @if (Route::has('password.request'))
                    <a class="text-sm text-[#8B6F47] hover:text-[#6B5437] transition font-medium"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-text-input id="password"
                class="block w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded border-[#E8DCC8] text-[#8B6F47] shadow-sm focus:ring-[#8B6F47] cursor-pointer"
                    name="remember">
                <span
                    class="ms-2 text-sm text-[#A0826D] group-hover:text-[#8B6F47] transition">{{ __('Remember me on this device') }}</span>
            </label>
        </div>

        <button type="submit"
            class="w-full px-6 py-3.5 bg-[#8B6F47] text-white rounded-xl hover:bg-[#6B5437] transition duration-300 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            {{ __('Sign In') }}
        </button>

        <div class="text-center mt-6">
            <p class="text-sm text-[#A0826D]">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-[#8B6F47] hover:text-[#6B5437] transition">
                    Create an account
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
