<x-filament-panels::page>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('doctor.profile.title') }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('doctor.profile.description') }}</p>
        </div>
    </div>

    <x-filament::form :form="$form" class="space-y-6">
        <x-slot name="actions">
            <x-filament::button type="submit" color="primary">
                {{ __('doctor.profile.save') }}
            </x-filament::button>
        </x-slot>
    </x-filament::form>
</div>

</x-filament-panels::page>