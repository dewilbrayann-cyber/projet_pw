<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Informations sur votre profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Modifier les informations de votre compte.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nom')" />
            <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="old('nom', $user->nom)" required autofocus autocomplete="nom" />
            <x-input-error class="mt-2" :messages="$errors->get('nom')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Prénom')" />
            <x-text-input id="prenom" name="prenom" type="text" class="mt-1 block w-full" :value="old('prenom', $user->prenom)"  autofocus autocomplete="prenom" />
            <x-input-error class="mt-2" :messages="$errors->get('prenom')" />
        </div>

        <div>
           <x-input-label for="niveau" :value="__('Niveau')" />
            <select name="niveau" id="niveau" class="block mt-1 w-full border-gray-300 rounded-md">
                <option value="">--Sélectionnez votre niveau--</option>
                <option value="licence1" {{$user->niveau == 'licence1' ? 'selected' : ''}}>Licence 1</option> 
                <option value="licence2" {{$user->niveau == 'licence2' ? 'selected' : ''}}>Licence 2</option>
                <option value="licence3" {{$user->niveau == 'licence3' ? 'selected' : ''}}>Licence 3</option>
                <option value="master1" {{$user->niveau == 'master1' ? 'selected' : ''}}>Master 1</option>
                <option value="master2" {{$user->niveau == 'master2' ? 'selected' : ''}}>Master 2</option>
            </select>
            <x-input-error :messages="$errors->get('niveau')" class="mt-2" />  
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Votre emeil n\'est pas vérifiée.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Cliquez ici pour renvoyer l\'email de vérification.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Un nouveu lien de verification à été envoyé à votre adresse email.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Sauvegarder') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('SAUVEGARDER.') }}</p>
            @endif
        </div>
    </form>
</section>
