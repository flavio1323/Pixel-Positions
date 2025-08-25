<x-layout>
    <div class="space-y-8">
        <section class="text-center pt-5">
            <h1 class="font-bold text-4xl">Featured Jobs</h1>
            <p class="text-gray-600 mt-6 text-xl">Discover our handpicked premium job opportunities</p>
        </section>

        <section>
            <div class="mt-6 space-y-6">
                @foreach ($featuredJobs as $job)
                    <x-extended-job-card :$job></x-extended-job-card>
                @endforeach
                <div>
                    {{ $featuredJobs->links() }}
                </div>
            </div>
        </section>
    </div>
</x-layout>