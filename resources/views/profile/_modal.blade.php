@php
    $user = Auth::user();
    $reopenProfile = $errors->updatePassword->isNotEmpty()
        || $errors->userDeletion->isNotEmpty()
        || ($errors->any() && old('_modal') === 'modal-profil');
@endphp

<div x-data
     x-init="
        @if ($reopenProfile)
            $nextTick(() => $dispatch('open-modal', 'modal-profil'));
        @endif
     ">
    <x-form-modal name="modal-profil" title="Pengaturan Profil &amp; Keamanan" maxWidth="2xl">
        <div class="space-y-6 max-h-[75vh] overflow-y-auto pr-1">
            <div>
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-5">
                @include('profile.partials.update-password-form')
            </div>

            <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-5 flex items-center justify-between gap-3">
                <span class="text-xs text-[#4B4B45] dark:text-[#A3A8B8]">Ingin menghapus akun permanen?</span>
                <a href="{{ route('profile.edit') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                    Kelola Hapus Akun
                </a>
            </div>
        </div>
    </x-form-modal>
</div>
