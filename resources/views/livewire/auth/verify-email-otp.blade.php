<div>
    <form wire:submit.prevent="verify">
        <div>
            <x-label for="otp" value="{{ __('Kode OTP 6-Digit') }}" />
            <x-input id="otp" class="block mt-1 w-full text-center text-2xl tracking-widest" type="text" inputmode="numeric" maxlength="6" wire:model.defer="otp" required autofocus />
            <x-input-error for="otp" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-button class="ms-4">
                {{ __('Verifikasi Email') }}
            </x-button>
        </div>
    </form>

    <div class="mt-4 flex items-center justify-between">
        <button type="button" wire:click="resend" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            {{ __('Kirim Ulang Kode OTP') }}
        </button>

        @if ($message)
            <span class="text-sm text-green-600 font-medium">
                {{ $message }}
            </span>
        @endif
    </div>
</div>
