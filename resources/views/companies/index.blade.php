<x-layout>
    <div class="space-y-8">
        <section class="text-center pt-5">
            <h1 class="font-bold text-4xl">Companies</h1>
            <p class="text-gray-600 mt-6 text-xl">Discover many different companies</p>
        </section>
        <section>
            <div class="mt-6 space-y-6">
                @foreach ($employers as $employer)
                    <x-employer-card :$employer></x-employer-card>
                @endforeach
                <div>
                    {{ $employers->links() }}
                </div>
            </div>
        </section>
    </div>
</x-layout>