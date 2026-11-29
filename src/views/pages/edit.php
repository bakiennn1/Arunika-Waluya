<div id="editModal" class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <section id="editModalContent" class="w-full max-w-lg border border-editorial-border bg-editorial-surface rounded-sm flex flex-col max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300">

        <div class="flex items-center justify-between border-b border-editorial-border px-6 py-4 shrink-0">
            <div class="flex items-center gap-3">
                <span class="font-mono text-xs text-editorial-accent font-bold">02</span>
                <h2 class="font-display font-semibold text-lg tracking-tight text-editorial-text">Ubah Data Pasien</h2>
            </div>
            <button type="button" id="btnCloseEditModal" class="text-editorial-muted hover:text-editorial-text transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="editForm" class="flex-1 flex flex-col overflow-hidden" method="POST">
            <input type="hidden" id="editId" name="patient_id">

            <div class="flex-1 overflow-y-auto px-6 py-4 flex flex-col gap-4">

                <div class="flex flex-col gap-1.5">
                    <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editName">Nama Pasien</label>
                    <input type="text" id="editName" name="name" required placeholder="e.g. Budi Santoso"
                        class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 outline-none rounded-sm font-sans transition-colors placeholder:text-editorial-muted/40">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editAge">Usia (Tahun)</label>
                        <input type="number" id="editAge" name="age" required placeholder="e.g. 45"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 outline-none rounded-sm font-sans transition-colors placeholder:text-editorial-muted/40">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editGender">Jenis Kelamin</label>
                        <select id="editGender" name="gender" required
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 pr-10 outline-none rounded-sm font-sans transition-colors">
                            <option value="1">Laki-laki</option>
                            <option value="2">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editSymptom">Gejala Utama / Keluhan</label>
                    <input type="text" id="editSymptom" name="main_symptom" required placeholder="e.g. Sesak napas berat, nyeri dada"
                        class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 outline-none rounded-sm font-sans transition-colors placeholder:text-editorial-muted/40">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editTemp">Suhu (°C)</label>
                        <input type="number" step="0.1" id="editTemp" name="temperature" required placeholder="e.g. 39.2"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editSpo2">SpO₂ (%)</label>
                        <input type="number" id="editSpo2" name="spo2" required placeholder="e.g. 85"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editSys">TD Sistolik (mmHg)</label>
                        <input type="number" id="editSys" name="systolic_bp" required placeholder="e.g. 120"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editDia">TD Diastolik (mmHg)</label>
                        <input type="number" id="editDia" name="diastolic_bp" required placeholder="e.g. 80"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editHr">Frek. Nadi (x/menit)</label>
                        <input type="number" id="editHr" name="heart_rate" required placeholder="e.g. 110"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editRr">Frek. Napas (x/menit)</label>
                        <input type="number" id="editRr" name="respiratory_rate" required placeholder="e.g. 24"
                            class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="font-mono text-[11px] text-editorial-muted uppercase tracking-wider" for="editComorbid">Riwayat Penyakit Komorbid</label>
                    <input type="text" id="editComorbid" name="comorbidities" placeholder="e.g. Hipertensi, Diabetes, Asma (Kosongkan jika tidak ada)"
                        class="bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 outline-none rounded-sm font-sans transition-colors placeholder:text-editorial-muted/40">
                </div>
            </div>

            <div class="border-t border-editorial-border px-6 py-4 shrink-0 bg-editorial-surface">
                <button type="submit"
                    class="w-full h-11 bg-editorial-accent hover:bg-editorial-accentHover text-white font-mono text-xs font-semibold uppercase tracking-wider transition-all duration-150 rounded-sm flex items-center justify-center gap-2">
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </section>
</div>
