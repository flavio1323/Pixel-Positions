<x-layout>
    <x-page-heading>New Job</x-page-heading >

    <x-forms.form method="POST" action="/jobs" >
        <x-forms.input label="Title" name="title" placeholder="CEO" />
        <x-forms.input label="Salary" name="salary" placeholder="$90,000 USD" />
        <x-forms.input label="Location" name="location" placeholder="Florida" />

        <x-forms.select label="Schedule" name="schedule">
            <option value="Part Time">Part Time</option>
            <option value="Full Time">Full Time</option>
        </x-forms.select>

        <x-forms.input label="URL" name="url" placeholder="https://acme.com/jobs/ceo-wanted" />
            
        <x-forms.input label="Tags (comma seperated)" name="tags" placeholder="laracast, video, education" />
        <div class="flex justify-between items-center">
            <x-forms.checkbox label="Feature (Costs Extra)" name="featured" />
            <x-forms.button>Publish</x-forms.button>
        </div>
    </x-forms.form >
</x-layout>
