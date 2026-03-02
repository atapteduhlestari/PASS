<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Customer Type Detail') }}
            </h2>
            @include('layouts.partials.user-dropdown')
        </div>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <div class="mb-4">
                <strong>Category:</strong>
                <p>{{ $customerType->category }}</p>
            </div>

            <div class="mb-4">
                <strong>Name:</strong>
                <p>{{ $customerType->name }}</p>
            </div>

            <div class="mb-4">
                <strong>Description:</strong>
                <p>{{ $customerType->description ?? '-' }}</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.customer-types.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
                    Back
                </a>
                <a href="{{ route('admin.customer-types.edit', $customerType->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Edit
                </a>

                <form action="{{ route('admin.customer-types.destroy', $customerType->id) }}" method="POST"
                      onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
