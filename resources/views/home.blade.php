<x-layout>
    <x-slot:title>Welcome</x-slot:title>

    <div class="max-w-2xl mx-auto my-8 px-4 flex flex-col gap-3">
        @foreach ($texts as $text)
            <div class="bg-white border border-gray-200 p-4 rounded-lg shadow-sm mt-4">
                <div class="font-semibold text-gray-900 mb-1">{{ $text['author'] }}</div>
                <div class="text-gray-700 text-base mb-2">{{ $text['message'] }}</div>
                <div class="text-sm text-gray-500">{{ $text['time'] }}</div>
            </div>
        @endforeach
    </div>
</x-layout>
