@if($letter->status === 'approved')
    <div class="card mb-4 border-l-4 border-l-green-500">
        <h3 class="text-base font-semibold text-gray-900 mb-1">Dokumen Surat</h3>
        <p class="text-sm text-gray-500 mb-4">
            Unduh surat yang sudah disetujui untuk dicetak dan cap basah manual, lalu unggah hasil scan/foto surat cap basah.
        </p>

        <div class="flex flex-wrap gap-3 mb-5">
            @if(auth()->user()->isAdmin() || auth()->user()->isKepalaSekolah())
                <a href="{{ route('letters.download', $letter) }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Unduh PDF Disetujui
                </a>
                <a href="{{ route('letters.print', $letter) }}" target="_blank" class="btn-secondary">
                    Pratinjau PDF
                </a>
            @endif

            @if($letter->hasStampedFile())
                @if(auth()->user()->isAdmin() || (optional($letter->letterRequest)->user_id === auth()->id()))
                    <a href="{{ route('letters.download.stamped', $letter) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Surat Cap Basah
                    </a>
                @endif
            @endif
        </div>

        @if($letter->hasStampedFile())
            <x-form.alert type="success">
                Surat cap basah sudah diunggah pada {{ $letter->stamped_at?->translatedFormat('d F Y H:i') }}.
                @if(optional($letter->letterRequest)->user)
                    Pemohon ({{ $letter->letterRequest->user->name }}) dapat mengunduh surat cap basah.
                @endif
            </x-form.alert>
        @elseif(auth()->user()->isAdmin())
            <form action="{{ route('letters.upload.stamped', $letter) }}" method="POST" enctype="multipart/form-data" class="border-t border-gray-100 pt-5 mt-2">
                @csrf
                <x-form.group label="Unggah surat cap basah" name="stamped_file" hint="Setelah cap basah manual, scan atau foto surat lalu unggah di sini (PDF, JPG, PNG — maks. 10 MB)." required>
                    <div class="form-file-zone max-w-lg">
                        <input type="file" name="stamped_file" accept=".pdf,.jpg,.jpeg,.png" required id="stampedFile">
                        <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-sm font-medium text-gray-700">Klik untuk unggah surat cap basah</p>
                        <p id="stampedFileName" class="text-xs text-[#2d337a] font-medium mt-2 hidden"></p>
                    </div>
                </x-form.group>
                <button type="submit" class="btn-primary mt-4">Unggah Cap Basah</button>
            </form>
        @endif
    </div>
@endif
