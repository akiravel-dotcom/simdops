<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Data Koperasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 border border-green-200 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('koperasi.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150 mb-4">
                        Tambah Data Baru
                    </a>

                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full border-collapse border border-slate-400">
                            <thead class="bg-slate-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider border border-slate-300">No.</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider border border-slate-300">Nama Koperasi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider border border-slate-300">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider border border-slate-300">Alamat</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-700 uppercase tracking-wider border border-slate-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @forelse ($koperasis as $koperasi)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border border-slate-300">{{ $koperasis->firstItem() + $loop->index }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border border-slate-300">{{ $koperasi->nama_koperasi }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap border border-slate-300">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $koperasi->status == 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $koperasi->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border border-slate-300">{{ $koperasi->alamat }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center border border-slate-300">
                                            <a href="{{ route('koperasi.edit', $koperasi->id) }}" class="inline-block px-3 py-1 text-xs font-bold text-white uppercase bg-blue-500 rounded-md hover:bg-blue-600">Edit</a>
                                            <form action="{{ route('koperasi.destroy', $koperasi->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-block px-3 py-1 text-xs font-bold text-white uppercase bg-red-500 rounded-md hover:bg-red-600">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500 border border-slate-300">
                                            Tidak ada data untuk ditampilkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $koperasis->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>