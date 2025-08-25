<x-layout>
    <div class="space-y-8">
        <section class="text-center pt-5">
            <h1 class="font-bold text-4xl">Featured Jobs</h1>
            <p class="text-gray-600 mt-6 text-xl">Discover our handpicked premium job opportunities</p>
        </section>

        <section>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">All Featured Jobs</h2>
                <span class="text-gray-500">{{ $featuredJobs->count() }} {{ Str::plural('job', $featuredJobs->count()) }} found</span>
            </div>

            <div class="mt-6 space-y-6">
                @foreach ($featuredJobs as $job)
                    <x-extended-job-card :$job></x-extended-job-card>
                @endforeach
            </div>
        </section>
    </div>
</x-layout>