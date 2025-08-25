@props(['employer'])

<x-panel class="flex gap-x-6">
    <div>
        <x-employer-logo :employer="$employer" />
    </div>

    <div class="flex-1 flex flex-col">
        <a href="#" class="self-start font-bold text-xl mt-3 group-hover:text-blue-800">{{ $employer->name }}</a>

        <h3 class="text-sm text-gray-400 transition-colors duration-300">Hiring Worldwide</h3>
    </div>
</x-panel>