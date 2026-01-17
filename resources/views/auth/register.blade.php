<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-display font-bold text-[#6B5437]">Create Account</h2>
        <p class="text-[#A0826D] mt-2">Join our coffee community today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-[#6B5437] font-medium" />
            <x-text-input id="name"
                class="block mt-2 w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-[#6B5437] font-medium" />
            <x-text-input id="email"
                class="block mt-2 w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="email" name="email" :value="old('email')" required autocomplete="username"
                placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-[#6B5437] font-medium" />
            <x-text-input id="password"
                class="block mt-2 w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="password" name="password" required autocomplete="new-password"
                placeholder="Cannot be less than 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-[#6B5437] font-medium" />
            <x-text-input id="password_confirmation"
                class="block mt-2 w-full px-4 py-3 border-[#E8DCC8] rounded-xl focus:border-[#8B6F47] focus:ring-[#8B6F47] placeholder-[#D4C3B3]"
                type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
        </div>

        <button type="submit"
            class="w-full px-6 py-3.5 bg-[#8B6F47] text-white rounded-xl hover:bg-[#6B5437] transition duration-300 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            {{ __('Create Account') }}
        </button>

        <div class="text-center mt-6">
            <p class="text-sm text-[#A0826D]">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-[#8B6F47] hover:text-[#6B5437] transition">
                    Sign in here
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
