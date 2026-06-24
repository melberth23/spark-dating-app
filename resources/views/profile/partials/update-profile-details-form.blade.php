{{--
    Dating-profile form: age, gender, location and bio.

    These public-facing fields are stored on the related `profiles` table and
    saved via ProfileController@updateDetails, separately from the account
    credentials handled by the other partials on this page.

    Expects: $profile (an App\Models\Profile, possibly unsaved/blank).
--}}
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Dating profile') }}</h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('This is what other members see when they browse and view your profile.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.details.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="age" :value="__('Age')" />
            <x-text-input id="age" name="age" type="number" min="18" max="120" required
                          class="mt-1 block w-full"
                          :value="old('age', $profile->age)" />
            <x-input-error class="mt-2" :messages="$errors->get('age')" />
        </div>

        <div>
            <x-input-label for="gender" :value="__('Gender')" />
            <select id="gender" name="gender"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">{{ __('Prefer not to say') }}</option>
                @foreach (\App\Models\Profile::GENDERS as $gender)
                    <option value="{{ $gender }}" @selected(old('gender', $profile->gender) === $gender)>{{ $gender }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('gender')" />
        </div>

        <div>
            <x-input-label for="location" :value="__('Location')" />
            <x-text-input id="location" name="location" type="text" maxlength="100"
                          class="mt-1 block w-full"
                          :value="old('location', $profile->location)"
                          placeholder="{{ __('e.g. Brooklyn, NY') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('location')" />
        </div>

        <div>
            <x-input-label for="bio" :value="__('Bio')" />
            <textarea id="bio" name="bio" rows="4" maxlength="1000"
                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                      placeholder="{{ __('Tell others a little about yourself…') }}">{{ old('bio', $profile->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save profile') }}</x-primary-button>

            @if (session('status') === 'profile-details-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
