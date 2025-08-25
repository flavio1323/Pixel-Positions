<x-layout>
    <x-page-heading>New Companie</x-page-heading >

    <x-forms.form method="POST" action="/jobs" >
        <x-forms.input label="Name" name="name" placeholder="Feel Good Inc." />
        <x-forms.input name="logo" label="Companie Logo" type="file"/>

        <div class="flex justify-between items-center">
            <x-forms.button>Publish</x-forms.button>
        </div>
    </x-forms.form >
</x-layout>
