<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-primary-50 dark:bg-primary-900/20 p-4 rounded-lg border border-primary-200 dark:border-primary-800">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <x-heroicon-o-information-circle class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                </div>
                <div class="text-sm text-primary-900 dark:text-primary-100">
                    <p class="font-semibold mb-1">Gestion des 3 points d'excellence</p>
                    <p class="text-primary-700 dark:text-primary-300">
                        Vous pouvez modifier le <strong>titre</strong> et la <strong>description</strong> de chaque point d'excellence.
                        Les logos sont fixes et ne peuvent pas être modifiés.
                    </p>
                </div>
            </div>
        </div>

        <form wire:submit="save">
            {{ $this->form }}
            
            <div class="flex justify-end mt-6">
                <x-filament::button type="submit" size="lg">
                    <x-heroicon-o-check-circle class="w-5 h-5 mr-2" />
                    Enregistrer les modifications
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>

