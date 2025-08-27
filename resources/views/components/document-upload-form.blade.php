<x-action-section>
    <x-slot name="title">
        {{ __('Document Upload') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Upload necessary documents for your account or business.') }}
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl text-sm text-gray-600">
            {{ __('Please upload any required documents here. Make sure the documents are clear and in an accepted format (e.g., PDF, JPG, PNG).') }}
        </div>

        <form id="documentUploadForm" method="POST" action="{{ route('documents.upload') }}" class="mt-5" enctype="multipart/form-data">
            @csrf

            <!-- Document Type -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="document_type" value="{{ __('Document Type') }}" />
                <select id="document_type" name="document_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">
                    <option value="">{{ __('Select a document type') }}</option>
                    <option value="identity_card">{{ __('Identity Card') }}</option>
                    <option value="business_license">{{ __('Business License') }}</option>
                    <option value="proof_of_address">{{ __('Proof of Address') }}</option>
                    <option value="other">{{ __('Other') }}</option>
                </select>
                <x-input-error for="document_type" class="mt-2" />
            </div>

            <!-- Document File -->
            <div class="col-span-6 sm:col-span-4 mt-4">
                <x-label for="document_file" value="{{ __('Document File') }}" />
                <input type="file" id="document_file" name="document_file" class="mt-1 block w-full" />
                <x-input-error for="document_file" class="mt-2" />
            </div>

            <x-button class="mt-4">
                {{ __('Upload Document') }}

            </x-button>
        </form>
    </x-slot>
</x-action-section>
