@php
    $userList = $users ?? collect();
    $toastType = session('success') ? 'success' : ($errors->any() ? 'error' : null);
    $toastMessage = session('success') ?? ($errors->any() ? $errors->first() : null);
@endphp

<style>
    .akai-dark-input {
        color-scheme: dark;
        background-color: #0c0b0a !important;
        color: #f2eae1 !important;
    }

    .akai-dark-input:-webkit-autofill,
    .akai-dark-input:-webkit-autofill:hover,
    .akai-dark-input:-webkit-autofill:focus,
    .akai-dark-input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #0c0b0a inset !important;
        -webkit-text-fill-color: #f2eae1 !important;
        caret-color: #f2eae1 !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    #userActionToast {
        transform: translate3d(-50%, -140%, 0) scale(0.95);
        opacity: 0;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
    }

    #userActionToast.is-visible {
        transform: translate3d(-50%, 0, 0) scale(1);
        opacity: 1;
    }
</style>

@if ($toastType && $toastMessage)
    <div
        id="userActionToast"
        role="status"
        aria-live="polite"
        class="fixed top-4 left-1/2 z-[160] w-[calc(100%-2rem)] max-w-md pointer-events-auto cursor-pointer"
    >
        <div class="rounded-[22px] border {{ $toastType === 'success' ? 'border-emerald-500/30' : 'border-[#c81d25]/45' }} bg-[#141110]/95 backdrop-blur-xl px-4 py-3.5 shadow-[0_20px_50px_rgba(0,0,0,0.65)] flex items-center gap-3.5">
            <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $toastType === 'success' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-[#c81d25]/15 text-[#ff6b6b] border border-[#c81d25]/40' }}">
                <i class="fa-solid {{ $toastType === 'success' ? 'fa-check' : 'fa-triangle-exclamation' }} text-xs"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-space text-[10px] font-semibold tracking-[0.18em] uppercase {{ $toastType === 'success' ? 'text-emerald-400' : 'text-[#ff6b6b]' }}">
                    {{ $toastType === 'success' ? 'Berhasil' : 'Gagal Memproses' }}
                </p>
                <p class="text-xs sm:text-sm text-[#f2eae1] leading-snug mt-0.5 break-words">
                    {{ $toastMessage }}
                </p>
            </div>
            <span class="font-jp text-xs text-stone-500 font-bold shrink-0">通知</span>
        </div>
    </div>
@endif

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-6 h-[1px] bg-[#c81d25]"></span>
                <span class="font-space text-[10px] font-semibold tracking-[0.25em] uppercase text-[#c81d25]">Manajemen Akun</span>
                <span class="font-jp text-xs text-stone-500 font-bold">利用者管理</span>
            </div>
            <h2 class="font-dela text-2xl sm:text-3xl uppercase tracking-tight text-[#f2eae1]">Data User.</h2>
            <p class="text-xs sm:text-sm text-stone-400 mt-1">Kelola akun pengelola dan data kontak pengguna sistem Akai Ramen.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
                href="{{ Route::has('admin.users.pdf') ? route('admin.users.pdf') : url('/admin/users/pdf') }}"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#f2eae1]/15 bg-[#141110] hover:border-[#c81d25]/60 px-5 py-3 font-space text-xs font-semibold tracking-[0.16em] uppercase text-[#f2eae1] transition-colors"
            >
                <i class="fa-regular fa-file-pdf text-xs text-[#c81d25]"></i>
                <span>Export PDF</span>
            </a>

            <button
                type="button"
                id="openCreateUserBtn"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-3 font-space text-xs font-bold tracking-[0.16em] uppercase text-white transition-colors cursor-pointer"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah User</span>
            </button>
        </div>
    </div>

    <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/90 overflow-hidden shadow-2xl">
        <div class="p-4 sm:p-5 border-b border-[#f2eae1]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-stone-500"></i>
                <input
                    type="text"
                    id="userSearchInput"
                    placeholder="Cari username, nama, email, atau no. telp..."
                    class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] pl-10 pr-4 py-2.5 text-xs sm:text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none focus:ring-1 focus:ring-[#c81d25] transition-colors"
                >
            </div>
            <div class="font-space text-[11px] tracking-[0.16em] uppercase text-stone-400 shrink-0">
                Menampilkan <span id="userVisibleCount" class="text-[#f2eae1] font-bold">{{ $userList->count() }}</span> dari {{ $userList->count() }} user
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-center border-collapse">
                <thead>
                    <tr class="border-b border-[#f2eae1]/10 bg-[#0c0b0a]/60 font-space text-[10px] font-semibold tracking-[0.2em] uppercase text-stone-400">
                        <th class="py-3.5 px-5 text-center">No</th>
                        <th class="py-3.5 px-4 text-center">Username</th>
                        <th class="py-3.5 px-4 text-center">Nama</th>
                        <th class="py-3.5 px-4 text-center">Email</th>
                        <th class="py-3.5 px-4 text-center">No. Telp</th>
                        <th class="py-3.5 px-4 text-center">Alamat</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody" class="divide-y divide-[#f2eae1]/8 text-xs sm:text-sm">
                    @forelse ($userList as $index => $user)
                        @php
                            $uUsername = $user->username ?? '-';
                            $uName = $user->name ?? '-';
                            $uEmail = $user->email ?? '-';
                            $uPhone = $user->no_telp ?? '-';
                            $uAddress = $user->alamat ?? '-';
                            $uJoined = $user->created_at ? $user->created_at->format('d M Y') : '-';
                            $searchBlob = strtolower($uUsername . ' ' . $uName . ' ' . $uEmail . ' ' . $uPhone . ' ' . $uAddress);
                        @endphp
                        <tr class="user-row hover:bg-[#f2eae1]/[0.03] transition-colors" data-search="{{ $searchBlob }}">
                            <td class="py-3.5 px-5 font-space text-xs text-stone-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-space font-semibold text-[#f2eae1]">{{ '@' . $uUsername }}</td>
                            <td class="py-3.5 px-4 text-stone-200">{{ $uName }}</td>
                            <td class="py-3.5 px-4 text-stone-400">{{ $uEmail }}</td>
                            <td class="py-3.5 px-4 text-stone-300 whitespace-nowrap">{{ $uPhone }}</td>
                            <td class="py-3.5 px-4 text-stone-400 max-w-[200px] truncate mx-auto">{{ $uAddress }}</td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button
                                        type="button"
                                        title="Detail User"
                                        aria-label="Detail User"
                                        class="btn-show-user w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] hover:border-[#f2eae1]/35 flex items-center justify-center transition-colors cursor-pointer"
                                        data-username="{{ $uUsername }}"
                                        data-name="{{ $uName }}"
                                        data-email="{{ $uEmail }}"
                                        data-phone="{{ $uPhone }}"
                                        data-address="{{ $uAddress }}"
                                        data-joined="{{ $uJoined }}"
                                    >
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>

                                    <button
                                        type="button"
                                        title="Edit User"
                                        aria-label="Edit User"
                                        class="btn-edit-user w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-amber-400 hover:border-amber-400/50 flex items-center justify-center transition-colors cursor-pointer"
                                        data-id="{{ $user->id }}"
                                        data-username="{{ $user->username ?? '' }}"
                                        data-name="{{ $user->name ?? '' }}"
                                        data-email="{{ $user->email ?? '' }}"
                                        data-phone="{{ $user->no_telp ?? '' }}"
                                        data-address="{{ $user->alamat ?? '' }}"
                                    >
                                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                                    </button>

                                    <button
                                        type="button"
                                        title="Hapus User"
                                        aria-label="Hapus User"
                                        class="btn-delete-user w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-[#ff6b6b] hover:border-[#c81d25]/60 flex items-center justify-center transition-colors cursor-pointer"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $uName }}"
                                    >
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-5 text-center text-sm text-stone-500">
                                Belum ada data user yang terdaftar.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="userEmptySearchRow" class="hidden">
                        <td colspan="7" class="py-12 px-5 text-center text-sm text-stone-500">
                            Tidak ada user yang cocok dengan pencarian tersebut.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="createUserModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl text-[#f2eae1]">
        <button type="button" data-close-modal="createUserModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-6">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">新規登録</div>
            <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-stone-400">Tambah Data</p>
            <h3 class="font-dela text-2xl sm:text-3xl uppercase text-[#f2eae1] mt-1">User Baru.</h3>
        </div>

        <form id="createUserForm" method="POST" action="{{ Route::has('admin.users.store') ? route('admin.users.store') : url('/admin/users') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="create_username" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Username</label>
                    <input id="create_username" type="text" name="username" required placeholder="akairamen_staff" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
                </div>
                <div>
                    <label for="create_name" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Nama Lengkap</label>
                    <input id="create_name" type="text" name="name" required placeholder="Nama Lengkap" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="create_email" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Email</label>
                    <input id="create_email" type="email" name="email" required placeholder="user@akairamen.id" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
                </div>
                <div>
                    <label for="create_no_telp" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">No. Telp</label>
                    <input id="create_no_telp" type="tel" name="no_telp" required placeholder="081234567890" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="create_alamat" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Alamat</label>
                <textarea id="create_alamat" name="alamat" rows="2" required placeholder="Alamat lengkap" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none resize-none"></textarea>
            </div>

            <div>
                <label for="create_password" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Kata Sandi</label>
                <input id="create_password" type="password" name="password" required placeholder="••••••••" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal="createUserModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

<div id="showUserModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-md rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl text-[#f2eae1]">
        <button type="button" data-close-modal="showUserModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-5">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">詳細情報</div>
            <p class="font-space text-[10px] tracking-[0.22em] uppercase text-stone-400 font-semibold">Detail Akun</p>
        </div>

        <div class="flex items-center gap-4 mb-6 pb-5 border-b border-[#f2eae1]/10">
            <div id="showUserInitial" class="w-14 h-14 rounded-xl border border-[#c81d25]/60 bg-[#0c0b0a] flex items-center justify-center font-dela text-xl text-[#c81d25] shrink-0">
                U
            </div>
            <div class="min-w-0">
                <h3 id="showUserName" class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1] truncate">-</h3>
                <p id="showUserUsername" class="font-space text-xs text-stone-400 truncate mt-0.5">-</p>
            </div>
        </div>

        <dl class="space-y-3.5 text-sm">
            <div class="flex items-center justify-between gap-4 py-1.5 border-b border-[#f2eae1]/6">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400">Email</dt>
                <dd id="showUserEmail" class="text-stone-200 text-right truncate">-</dd>
            </div>
            <div class="flex items-center justify-between gap-4 py-1.5 border-b border-[#f2eae1]/6">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400">No. Telp</dt>
                <dd id="showUserPhone" class="text-stone-200 text-right">-</dd>
            </div>
            <div class="flex items-center justify-between gap-4 py-1.5 border-b border-[#f2eae1]/6">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400">Terdaftar</dt>
                <dd id="showUserJoined" class="text-stone-300 text-right">-</dd>
            </div>
            <div class="py-1.5">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400 mb-1">Alamat</dt>
                <dd id="showUserAddress" class="text-stone-300 text-xs leading-relaxed">-</dd>
            </div>
        </dl>
    </div>
</div>

<div id="editUserModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl text-[#f2eae1]">
        <button type="button" data-close-modal="editUserModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-6">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">情報更新</div>
            <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-stone-400">Perbarui Data</p>
            <h3 class="font-dela text-2xl sm:text-3xl uppercase text-[#f2eae1] mt-1">Edit User.</h3>
        </div>

        <form id="editUserForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_username" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Username</label>
                    <input id="edit_username" type="text" name="username" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
                </div>
                <div>
                    <label for="edit_name" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Nama Lengkap</label>
                    <input id="edit_name" type="text" name="name" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_email" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Email</label>
                    <input id="edit_email" type="email" name="email" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
                </div>
                <div>
                    <label for="edit_no_telp" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">No. Telp</label>
                    <input id="edit_no_telp" type="tel" name="no_telp" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="edit_alamat" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Alamat</label>
                <textarea id="edit_alamat" name="alamat" rows="2" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none resize-none"></textarea>
            </div>

            <div>
                <label for="edit_password" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Kata Sandi Baru (Opsional)</label>
                <input id="edit_password" type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal="editUserModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteUserModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-sm rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1]">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl border border-[#c81d25]/40 bg-[#c81d25]/15 flex items-center justify-center text-[#ff6b6b] shrink-0">
                <i class="fa-regular fa-trash-can text-base"></i>
            </div>
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none">削除確認</div>
        </div>
        <h3 class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1]">Hapus User?</h3>
        <p class="text-xs sm:text-sm text-stone-400 mt-2 leading-relaxed">
            Akun <span id="deleteUserTargetName" class="text-[#f2eae1] font-semibold"></span> akan dihapus permanen dari database.
        </p>

        <form id="deleteUserForm" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" data-close-modal="deleteUserModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<div id="confirmUserActionModal" class="fixed inset-0 z-[140] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-[2px]">
    <div class="relative w-full max-w-sm rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1]">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl border border-[#c81d25]/40 bg-[#c81d25]/15 flex items-center justify-center text-[#c81d25] shrink-0">
                <i class="fa-solid fa-shield-halved text-base"></i>
            </div>
            <div>
                <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none">確認</div>
                <p id="confirmUserActionSubtitle" class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase text-stone-400 mt-1">Konfirmasi Data</p>
            </div>
        </div>

        <h3 id="confirmUserActionTitle" class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1]">Simpan Data?</h3>
        <p id="confirmUserActionMessage" class="text-xs sm:text-sm text-stone-400 mt-2 leading-relaxed">
            Pastikan seluruh data yang dimasukkan sudah benar sebelum disimpan.
        </p>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" id="cancelUserActionBtn" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirmUserActionBtn" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                Ya, Simpan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const toast = document.getElementById('userActionToast');
        if (toast) {
            let hideTimer = null;
            const hideToast = () => {
                toast.classList.remove('is-visible');
                if (hideTimer) clearTimeout(hideTimer);
            };

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.add('is-visible');
                });
            });

            hideTimer = setTimeout(hideToast, 3800);
            toast.addEventListener('click', hideToast);
        }

        const searchInput = document.getElementById('userSearchInput');
        const userRows = document.querySelectorAll('#userTableBody .user-row');
        const visibleCountEl = document.getElementById('userVisibleCount');
        const emptySearchRow = document.getElementById('userEmptySearchRow');

        if (searchInput && userRows.length) {
            searchInput.addEventListener('input', () => {
                const query = searchInput.value.trim().toLowerCase();
                let visible = 0;

                userRows.forEach((row) => {
                    const text = row.getAttribute('data-search') || '';
                    const match = text.includes(query);
                    row.classList.toggle('hidden', !match);
                    if (match) visible++;
                });

                if (visibleCountEl) visibleCountEl.textContent = visible;
                if (emptySearchRow) emptySearchRow.classList.toggle('hidden', visible > 0);
            });
        }

        const openModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const closeModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close-modal')));
        });

        ['createUserModal', 'showUserModal', 'editUserModal', 'deleteUserModal'].forEach((id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(id);
            });
        });

        const openCreateBtn = document.getElementById('openCreateUserBtn');
        if (openCreateBtn) {
            openCreateBtn.addEventListener('click', () => openModal('createUserModal'));
        }

        const createUserForm = document.getElementById('createUserForm');
        const editUserForm = document.getElementById('editUserForm');
        const confirmModal = document.getElementById('confirmUserActionModal');
        const confirmSubtitle = document.getElementById('confirmUserActionSubtitle');
        const confirmTitle = document.getElementById('confirmUserActionTitle');
        const confirmMessage = document.getElementById('confirmUserActionMessage');
        const confirmBtn = document.getElementById('confirmUserActionBtn');
        const cancelConfirmBtn = document.getElementById('cancelUserActionBtn');
        let pendingForm = null;

        const openConfirmDialog = (form, mode) => {
            pendingForm = form;
            if (mode === 'create') {
                const nameVal = (document.getElementById('create_name')?.value || '').trim();
                const usernameVal = (document.getElementById('create_username')?.value || '').trim();
                confirmSubtitle.textContent = 'Konfirmasi Tambah User';
                confirmTitle.textContent = 'Simpan User Baru?';
                confirmMessage.textContent = `Akun baru "${nameVal}" (@${usernameVal}) akan ditambahkan ke sistem Akai Ramen.`;
                confirmBtn.textContent = 'Ya, Simpan';
            } else {
                const nameVal = (document.getElementById('edit_name')?.value || '').trim();
                const usernameVal = (document.getElementById('edit_username')?.value || '').trim();
                confirmSubtitle.textContent = 'Konfirmasi Perubahan';
                confirmTitle.textContent = 'Update Data User?';
                confirmMessage.textContent = `Data akun "${nameVal}" (@${usernameVal}) akan diperbarui dengan informasi terbaru.`;
                confirmBtn.textContent = 'Ya, Perbarui';
            }
            openModal('confirmUserActionModal');
        };

        const cancelConfirmDialog = () => {
            pendingForm = null;
            closeModal('confirmUserActionModal');
        };

        if (createUserForm) {
            createUserForm.addEventListener('submit', (e) => {
                e.preventDefault();
                openConfirmDialog(createUserForm, 'create');
            });
        }

        if (editUserForm) {
            editUserForm.addEventListener('submit', (e) => {
                e.preventDefault();
                openConfirmDialog(editUserForm, 'edit');
            });
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => {
                if (!pendingForm) return;
                const formToSubmit = pendingForm;
                pendingForm = null;
                closeModal('confirmUserActionModal');
                formToSubmit.submit();
            });
        }

        if (cancelConfirmBtn) {
            cancelConfirmBtn.addEventListener('click', cancelConfirmDialog);
        }

        if (confirmModal) {
            confirmModal.addEventListener('click', (e) => {
                if (e.target === confirmModal) cancelConfirmDialog();
            });
        }

        document.addEventListener('click', (e) => {
            const showBtn = e.target.closest('.btn-show-user');
            if (showBtn) {
                const username = showBtn.getAttribute('data-username') || '-';
                document.getElementById('showUserInitial').textContent = username.charAt(0).toUpperCase();
                document.getElementById('showUserName').textContent = showBtn.getAttribute('data-name') || '-';
                document.getElementById('showUserUsername').textContent = '@' + username;
                document.getElementById('showUserEmail').textContent = showBtn.getAttribute('data-email') || '-';
                document.getElementById('showUserPhone').textContent = showBtn.getAttribute('data-phone') || '-';
                document.getElementById('showUserJoined').textContent = showBtn.getAttribute('data-joined') || '-';
                document.getElementById('showUserAddress').textContent = showBtn.getAttribute('data-address') || '-';
                openModal('showUserModal');
                return;
            }

            const editBtn = e.target.closest('.btn-edit-user');
            if (editBtn) {
                const id = editBtn.getAttribute('data-id');
                document.getElementById('editUserForm').action = "{{ url('/admin/users') }}/" + id;
                document.getElementById('edit_username').value = editBtn.getAttribute('data-username') || '';
                document.getElementById('edit_name').value = editBtn.getAttribute('data-name') || '';
                document.getElementById('edit_email').value = editBtn.getAttribute('data-email') || '';
                document.getElementById('edit_no_telp').value = editBtn.getAttribute('data-phone') || '';
                document.getElementById('edit_alamat').value = editBtn.getAttribute('data-address') || '';
                document.getElementById('edit_password').value = '';
                openModal('editUserModal');
                return;
            }

            const deleteBtn = e.target.closest('.btn-delete-user');
            if (deleteBtn) {
                const id = deleteBtn.getAttribute('data-id');
                document.getElementById('deleteUserForm').action = "{{ url('/admin/users') }}/" + id;
                document.getElementById('deleteUserTargetName').textContent = deleteBtn.getAttribute('data-name') || 'ini';
                openModal('deleteUserModal');
            }
        });
    })();
</script>