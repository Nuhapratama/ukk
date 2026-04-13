<x-siswa-layout title="Profil Saya">

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Profil Saya</h1>
        <p class="text-sm text-gray-400 mt-0.5">Informasi akun dan data siswa</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Info Siswa --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Data Siswa</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">NIS</span>
                    <span class="font-medium text-gray-800">{{ $siswa->nis }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Kelas</span>
                    <span class="font-medium text-gray-800">{{ $siswa->kelas }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Jurusan</span>
                    <span class="font-medium text-gray-800">{{ $siswa->jurusan ?? '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Tgl Lahir</span>
                    <span class="font-medium text-gray-800">{{ $siswa->tanggal_lahir?->format('d M Y') ?? '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Status</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">{{ $siswa->status->label() }}</span>
                </div>
            </div>
        </div>

        {{-- Edit Profil --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Edit Profil</h2>
            <form method="POST" action="{{ route('siswa.profil.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-xs text-gray-400 mb-3">Kosongkan jika tidak ingin ganti password</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Password Baru</label>
                            <input type="password" name="password"
                                class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

    </div>

</x-siswa-layout>
