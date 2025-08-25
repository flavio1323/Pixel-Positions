<x-layout>
    <x-page-heading>Register</x-page-heading>

    <x-forms.form method="POST" action="/register" enctype="multipart/form-data">
        @csrf
        <x-forms.input name="name" label="Your Name" required />
        <x-forms.input name="email" type="email" label="Email" required />
        <x-forms.input name="password" type="password" label="Password" required />
        <x-forms.input name="password_confirmation" type="password" label="Confirm Password" required />

        <div class="flex justify-between items-center">
            <x-forms.checkbox 
                name="is_employer" 
                label="I'm registering as a company"
                value="1"
                checked="{{ old('is_employer') }}"
                id="is_employer"
                onchange="document.getElementById('company-fields').classList.toggle('hidden')"
            />
            <x-forms.button>Register</x-forms.button>
        </div> 

        <div id="company-fields" class="mt-4 hidden">
            <x-forms.input name="employer" label="Company Name" />
            <x-forms.input name="logo" type="file" label="Company Logo" />
        </div>

    </x-forms.form>
</x-layout>