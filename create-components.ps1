# Créer le répertoire components
New-Item -ItemType Directory -Path "resources\views\components" -Force

# button.blade.php
@"
<button {{ `$attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ `$slot }}
</button>
"@ | Out-File -FilePath "resources\views\components\button.blade.php" -Encoding UTF8

# primary-button.blade.php
@"
<button {{ `$attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ `$slot }}
</button>
"@ | Out-File -FilePath "resources\views\components\primary-button.blade.php" -Encoding UTF8

# secondary-button.blade.php
@"
<button {{ `$attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ `$slot }}
</button>
"@ | Out-File -FilePath "resources\views\components\secondary-button.blade.php" -Encoding UTF8

# danger-button.blade.php
@"
<button {{ `$attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ `$slot }}
</button>
"@ | Out-File -FilePath "resources\views\components\danger-button.blade.php" -Encoding UTF8

# input-label.blade.php
@"
@props(['value'])

<label {{ `$attributes->merge(['class' => 'block font-medium text-sm text-gray-700']) }}>
    {{ `$value ?? `$slot }}
</label>
"@ | Out-File -FilePath "resources\views\components\input-label.blade.php" -Encoding UTF8

# text-input.blade.php
@"
@props(['disabled' => false])

<input {{ `$disabled ? 'disabled' : '' }} {!! `$attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) !!}>
"@ | Out-File -FilePath "resources\views\components\text-input.blade.php" -Encoding UTF8

# input-error.blade.php
@"
@props(['messages'])

@if (`$messages)
    <ul {{ `$attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ((array) `$messages as `$message)
            <li>{{ `$message }}</li>
        @endforeach
    </ul>
@endif
"@ | Out-File -FilePath "resources\views\components\input-error.blade.php" -Encoding UTF8

# action-section.blade.php
@"
<div {{ `$attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }}>
    <div class="md:col-span-1 flex justify-between">
        <div class="px-4 sm:px-0">
            <h3 class="text-lg font-medium text-gray-900">
                {{ `$title }}
            </h3>
            <p class="mt-1 text-sm text-gray-600">
                {{ `$description }}
            </p>
        </div>
        <div class="px-4 sm:px-0">
            {{ `$aside ?? '' }}
        </div>
    </div>
    <div class="mt-5 md:mt-0 md:col-span-2">
        <div class="px-4 py-5 bg-white sm:p-6 shadow sm:rounded-tl-md sm:rounded-tr-md">
            {{ `$content }}
        </div>
        @if (isset(`$actions))
            <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6 shadow sm:rounded-bl-md sm:rounded-br-md">
                {{ `$actions }}
            </div>
        @endif
    </div>
</div>
"@ | Out-File -FilePath "resources\views\components\action-section.blade.php" -Encoding UTF8

# section-title.blade.php
@"
<div {{ `$attributes }}>
    <h3 class="text-lg font-medium text-gray-900">
        {{ `$title }}
    </h3>
    <p class="mt-1 text-sm text-gray-600">
        {{ `$description }}
    </p>
</div>
"@ | Out-File -FilePath "resources\views\components\section-title.blade.php" -Encoding UTF8

# form-section.blade.php
@"
<div {{ `$attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }}>
    <div class="md:col-span-1">
        <div class="px-4 sm:px-0">
            <h3 class="text-lg font-medium text-gray-900">{{ `$title }}</h3>
            <p class="mt-1 text-sm text-gray-600">{{ `$description }}</p>
        </div>
    </div>
    <div class="mt-5 md:mt-0 md:col-span-2">
        <form {{ `$attributes->whereStartsWith('wire:') }}>
            <div class="px-4 py-5 bg-white sm:p-6 shadow {{ isset(`$actions) ? 'sm:rounded-tl-md sm:rounded-tr-md' : 'sm:rounded-md' }}">
                <div class="grid grid-cols-6 gap-6">
                    {{ `$form }}
                </div>
            </div>
            @if (isset(`$actions))
                <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6 shadow sm:rounded-bl-md sm:rounded-br-md">
                    {{ `$actions }}
                </div>
            @endif
        </form>
    </div>
</div>
"@ | Out-File -FilePath "resources\views\components\form-section.blade.php" -Encoding UTF8

Write-Host "Tous les composants ont été créés avec succès !" -ForegroundColor Green