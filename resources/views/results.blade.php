<x-layout>
    <x-page-heading>Results</x-page-heading>

    <div class="space-y-6">
        @foreach ($jobs as $job)
            <x-extended-job-card :$job></x-extended-job-card>
        @endforeach
    </div>
</x-layout>