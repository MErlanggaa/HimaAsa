<div id="vote-confirm-modal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 border border-[#C5A46D]/30">
        <div class="flex items-start justify-between gap-3">
            <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <button type="button" data-close-vote-modal class="p-1.5 rounded-lg text-[#72503A]/70 hover:text-[#493025] hover:bg-[#F3EBDD]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="space-y-2">
            <span id="modal-candidate-order" class="inline-block px-3 py-1 rounded-full bg-[#352119] text-[#E0C995] text-xs font-extrabold"></span>
            <h2 class="text-xl font-extrabold text-[#352119]">Konfirmasi Pilihan Suara</h2>
            <p class="text-sm text-[#493025]/80">Apakah Anda yakin memilih pasangan calon berikut?</p>
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#C5A46D]/30">
                <p id="modal-candidate-names" class="font-extrabold text-[#352119]"></p>
                <p id="modal-candidate-tagline" class="text-xs text-[#72503A] mt-1"></p>
            </div>
            <p class="text-xs text-rose-700 font-semibold">
                Perhatian: Pilihan bersifat final, rahasia, dan tidak dapat diubah setelah suara dikirim.
            </p>
        </div>

        <form action="{{ route('voting.cast') }}" method="POST" class="flex flex-col sm:flex-row gap-3 pt-1">
            @csrf
            <input type="hidden" name="candidate_id" id="modal-candidate-id" value="">
            <input type="hidden" name="confirmed" value="1">

            <button type="button" data-close-vote-modal
                    class="flex-1 py-3 rounded-xl border border-[#C5A46D]/40 text-[#493025] font-bold text-sm hover:bg-[#FAF7F2]">
                Kembali
            </button>
            <button type="submit"
                    class="flex-1 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-extrabold text-sm hover:opacity-95">
                Konfirmasi & Kirim Suara
            </button>
        </form>
    </div>
</div>
