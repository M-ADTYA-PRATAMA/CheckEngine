
document.addEventListener('alpine:init', () => {
    Alpine.data('checkEngine', () => ({
        mobileMenuOpen: false,
        jenisMotor: 'matic',
        startKm: '',
        endKm: '',
        showResult: false,
        fieldErrors: { startKm: null, endKm: null },
        hasilKomponen: [],

        savingStatus: 'idle',

        showToast: false,
        toastMessage: '',
        toastType: 'info',
        toastTimeout: null,

        masterKomponen: [
            { id: 'oli-mesin', name: 'Oli Mesin', cat: 'Pelumas', interval: 2000, soonRatio: 0.15, types: ['matic', 'kopling'] },
            { id: 'kampas-rem', name: 'Kampas Rem', cat: 'Pengereman', interval: 10000, soonRatio: 0.10, types: ['matic', 'kopling'] },
            { id: 'servis-cvt', name: 'Servis CVT', cat: 'Transmisi Otomatis', interval: 8000, soonRatio: 0.10, types: ['matic'] },
            { id: 'kampas-kopling', name: 'Kampas Kopling', cat: 'Transmisi Manual', interval: 20000, soonRatio: 0.10, types: ['kopling'] },
        ],

        fmt(n) {
            return Math.round(n).toLocaleString('id-ID');
        },

        validateKmField(raw) {
            const trimmed = raw.toString().trim();

            if (trimmed === '') {
                return { value: NaN, error: 'Kolom ini wajib diisi.' };
            }
            if (!/^-?\d+$/.test(trimmed)) {
                return { value: NaN, error: 'Hanya boleh diisi angka, tanpa huruf/simbol.' };
            }

            const num = parseInt(trimmed, 10);
            if (num < 0) {
                return { value: NaN, error: 'Tidak boleh bernilai negatif.' };
            }

            return { value: num, error: null };
        },

        scrollToId(id) {
            this.$nextTick(() => {
                setTimeout(() => {
                    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            });
        },

        triggerToast(msg, type = 'info') {
            this.toastMessage = msg;
            this.toastType = type;
            this.showToast = true;
            if (this.toastTimeout) clearTimeout(this.toastTimeout);
            this.toastTimeout = setTimeout(() => {
                this.showToast = false;
            }, 5000);
        },

        validateInput() {
            const startCheck = this.validateKmField(this.startKm);
            const endCheck = this.validateKmField(this.endKm);

            const fieldErrors = {
                startKm: startCheck.error,
                endKm: endCheck.error,
            };

            const start = startCheck.value;
            const end = endCheck.value;

            if (!fieldErrors.startKm && !fieldErrors.endKm && end < start) {
                fieldErrors.endKm = 'Tidak boleh lebih kecil dari kilometer awal.';
            }

            return { fieldErrors, start, end };
        },

        hitungKomponen(used) {
            const komponenDisaring = this.masterKomponen.filter((item) => item.types.includes(this.jenisMotor));

            const hasil = komponenDisaring.map((item) => {
                const remaining = item.interval - used;
                const soonThreshold = item.interval * item.soonRatio;

                let state = 'good';
                if (remaining <= 0) state = 'over';
                else if (remaining <= soonThreshold) state = 'soon';

                const progress = Math.min(100, Math.max(0, (used / item.interval) * 100));

                return {
                    name: item.name,
                    cat: item.cat,
                    interval: item.interval,
                    used,
                    remaining,
                    state,
                    progress,
                };
            });

            const order = { over: 0, soon: 1, good: 2 };
            hasil.sort((a, b) => order[a.state] - order[b.state] || a.remaining - b.remaining);

            return hasil;
        },

        notifikasiRingkasan(hasil) {
            const overCount = hasil.filter((x) => x.state === 'over').length;
            const soonCount = hasil.filter((x) => x.state === 'soon').length;

            if (overCount > 0) {
                this.triggerToast(`Analisis selesai. <strong>${overCount} komponen perlu diganti</strong>.`, 'error');
            } else if (soonCount > 0) {
                this.triggerToast(`Analisis selesai. <strong>${soonCount} komponen perlu diperiksa</strong>.`, 'warning');
            } else {
                this.triggerToast('Analisis selesai. Semua komponen <strong>masih layak digunakan</strong>.', 'success');
            }
        },

        async simpanKeServer(payload) {
            this.savingStatus = 'saving';
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                const res = await fetch('/riwayat-analisis', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token ?? '',
                    },
                    body: JSON.stringify(payload),
                });

                if (!res.ok) {
                    throw new Error(`Gagal menyimpan (status ${res.status})`);
                }

                this.savingStatus = 'saved';
            } catch (err) {
                console.error('Gagal menyimpan riwayat ke server:', err);
                this.savingStatus = 'error';
            }
        },

        jalankanAnalisis() {
            this.showResult = false;

            const { fieldErrors, start, end } = this.validateInput();
            this.fieldErrors = fieldErrors;

            const adaError = Object.values(fieldErrors).some((msg) => msg !== null);
            if (adaError) {
                return;
            }

            const used = end - start;
            this.hasilKomponen = this.hitungKomponen(used);
            this.notifikasiRingkasan(this.hasilKomponen);

            this.showResult = true;
            this.scrollToId('panelResult');

            this.simpanKeServer({
                jenis_motor: this.jenisMotor,
                km_awal: start,
                km_akhir: end,
                hasil_analisis: this.hasilKomponen,
            });
        },

        resetData() {
            this.startKm = '';
            this.endKm = '';
            this.showResult = false;
            this.fieldErrors = { startKm: null, endKm: null };
            this.hasilKomponen = [];
            this.savingStatus = 'idle';

            this.triggerToast('Formulir berhasil di-reset.', 'info');
            this.scrollToId('panelInput');
        },

        pilihJenisMotor(jenis) {
            this.jenisMotor = jenis;
            this.showResult = false;
        },
    }));
});