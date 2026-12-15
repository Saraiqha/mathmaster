@php
    $currentAvatar = $user->avatar ?? null;
    $presetOptions = [
        'preset:math_sum' => ['∑', 'Sum', 'Jumlah'],
        'preset:math_pi'  => ['π', 'Pi', 'Pai'],
        'preset:star'     => ['⭐', 'Star', 'Bintang'],
        'preset:rocket'   => ['🚀', 'Rocket', 'Roket'],
        'preset:sprout'   => ['🌱', 'Sprout', 'Tunas'],
        'preset:sparkles' => ['✨', 'Sparkle', 'Kilau'],
    ];
@endphp

<section>
    <header>
        <h2 class="text-base font-extrabold text-slate-800">
            <span class="lang-en">Profile Information</span>
            <span class="lang-bm hidden">Maklumat Profil</span>
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-slate-500">
            <span class="lang-en">Update your account's profile information, avatar, or email address.</span>
            <span class="lang-bm hidden">Kemas kini maklumat profil akaun, avatar, atau alamat e-mel anda.</span>
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Profile Picture (Preset Avatar or Upload Image) --}}
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wide text-slate-600 mb-2">
                <span class="lang-en">Profile Picture (Avatar or Upload)</span>
                <span class="lang-bm hidden">Gambar Profil (Pilih Avatar atau Muat Naik)</span>
            </label>

            <div class="flex items-center gap-4 mb-4 p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200/70">
                <div id="avatar-preview-wrapper">
                    <x-user-avatar :user="$user" sizeClass="w-14 h-14 text-xl" />
                </div>
                <div class="text-xs text-slate-600 space-y-0.5">
                    <p class="font-bold text-slate-800">
                        <span class="lang-en">Choose a preset avatar or upload your own photo</span>
                        <span class="lang-bm hidden">Pilih avatar sedia ada atau muat naik gambar sendiri</span>
                    </p>
                    <p class="text-[11px] text-slate-400">
                        <span class="lang-en">JPG, PNG, or WEBP · Max 2MB</span>
                        <span class="lang-bm hidden">JPG, PNG, atau WEBP · Maksimum 2MB</span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 mb-3.5">
                @foreach($presetOptions as $key => $meta)
                    @php $isPicked = ($currentAvatar === $key); @endphp
                    <label class="avatar-preset-option flex flex-col items-center justify-center p-2.5 rounded-2xl border cursor-pointer transition text-center
                        {{ $isPicked ? 'border-teal-400 bg-[#dcfce7]/65 shadow-2xs' : 'border-slate-200/80 bg-white hover:border-amber-200 hover:bg-amber-50/40' }}">
                        <input type="radio" name="avatar_preset" value="{{ $key }}"
                               @checked($isPicked)
                               onchange="handlePresetSelect(this)"
                               class="sr-only">
                        <span class="text-xl leading-none mb-1">{{ $meta[0] }}</span>
                        <span class="text-[11px] font-bold text-slate-700 lang-en">{{ $meta[1] }}</span>
                        <span class="text-[11px] font-bold text-slate-700 lang-bm hidden">{{ $meta[2] }}</span>
                    </label>
                @endforeach
            </div>

            <div>
                <label for="avatar_file" class="block text-xs font-semibold text-slate-600 mb-1.5">
                    <span class="lang-en">Or upload a custom image</span>
                    <span class="lang-bm hidden">Atau muat naik gambar sendiri</span>
                </label>
                <input id="avatar_file" name="avatar_file" type="file" accept="image/jpeg,image/png,image/webp"
                       onchange="handleAvatarFileChange(this)"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-slate-200 rounded-2xl p-1.5 bg-white cursor-pointer">
                <x-input-error class="mt-2" :messages="$errors->get('avatar_file')" />
            </div>
        </div>

        <div>
            <x-input-label for="name" class="text-xs font-bold text-slate-700">
                <span class="lang-en">Name</span>
                <span class="lang-bm hidden">Nama</span>
            </x-input-label>
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50/70 focus:bg-white focus:border-teal-400 focus:ring-teal-200" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" class="text-xs font-bold text-slate-700">
                <span class="lang-en">Email</span>
                <span class="lang-bm hidden">E-mel</span>
            </x-input-label>
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50/70 focus:bg-white focus:border-teal-400 focus:ring-teal-200" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-800">
                        <span class="lang-en">Your email address is unverified.</span>
                        <span class="lang-bm hidden">Alamat e-mel anda belum disahkan.</span>

                        <button form="send-verification" class="underline text-sm text-slate-600 hover:text-slate-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                            <span class="lang-en">Click here to re-send the verification email.</span>
                            <span class="lang-bm hidden">Klik di sini untuk menghantar semula e-mel pengesahan.</span>
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-emerald-600">
                            <span class="lang-en">A new verification link has been sent to your email address.</span>
                            <span class="lang-bm hidden">Pautan pengesahan baharu telah dihantar ke alamat e-mel anda.</span>
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-2xl bg-teal-500 hover:bg-teal-600 focus:bg-teal-600 active:bg-teal-700 px-5 py-2.5 text-xs font-extrabold tracking-wide shadow-sm">
                <span class="lang-en">Save</span>
                <span class="lang-bm hidden">Simpan</span>
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-bold text-teal-700"
                >
                    <span class="lang-en">Saved.</span>
                    <span class="lang-bm hidden">Disimpan.</span>
                </p>
            @endif
        </div>
    </form>

    <script>
        function handlePresetSelect() {
            const fileInput = document.getElementById('avatar_file');
            if (fileInput) fileInput.value = '';

            document.querySelectorAll('.avatar-preset-option').forEach((label) => {
                const input = label.querySelector('input[type="radio"]');
                if (input && input.checked) {
                    label.classList.remove('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/40');
                    label.classList.add('border-teal-400', 'bg-[#dcfce7]/65', 'shadow-2xs');
                } else {
                    label.classList.remove('border-teal-400', 'bg-[#dcfce7]/65', 'shadow-2xs');
                    label.classList.add('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/40');
                }
            });
        }

        function handleAvatarFileChange(input) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const wrapper = document.getElementById('avatar-preview-wrapper');
                if (wrapper) {
                    wrapper.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-14 h-14 rounded-full object-cover border border-white shadow-2xs">`;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
</section>
