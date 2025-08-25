<x-layout>
    <div class="space-y-10">
        <section class="text-center pt-5">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            <x-forms.form method="GET" action="/search" class="mt-6">
                <x-forms.input :label="false" name="q" placeholder="Search for jobs..." />
            </x-forms.form>
        </section>
        <section class="pt-5">
            <x-section-heading>Featured Jobs</x-section-heading>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                @foreach ($featuredJobs->take(5) as $job)
                    <x-job-card :$job></x-job-card>
                @endforeach
                
                @if($featuredJobs->count() > 5)
                    <x-panel class="flex flex-col justify-center text-center">
                        <a href="{{ route('featured-jobs') }}" class="group transition-colors duration-300">
                            <h3 class="font-bold text-xl text-gray-600 mb-2 group-hover:text-blue-800 transition-colors duration-300">View All Featured Jobs</h3>
                            <p class="text-sm text-gray-600 group-hover:text-blue-800 transition-colors duration-300">See {{ $featuredJobs->count() - 5 }} more featured opportunities</p>
                            <p class="text-4xl text-gray-600 group-hover:text-blue-800 transition-colors duration-300">. . .</p>
                        </a>
                    </x-panel>
                @endif
            </div>
        </section>
        <section>
            <x-section-heading>Tags</x-section-heading>

            <div class="mt-6 space-x-2">
                @foreach ($tags as $tag)
                    <x-tag :$tag ></x-tag>
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading>Recent Jobs</x-section-heading>
                <div class="mt-6 space-y-6">
                    @foreach ($jobs as $job)
                        <x-extended-job-card :$job></x-extended-job-card>
                    @endforeach
                </div>
        </section>
    </div>
</x-layout>