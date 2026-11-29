document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('triageModal');
    const modalContent = document.getElementById('modalContent');
    const btnOpen = document.getElementById('btnOpenModal');
    const btnClose = document.getElementById('btnCloseModal');

    if (btnOpen && modal && modalContent) {
        
        btnOpen.addEventListener('click', () => {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);
        });

        const closeModal = () => {
            modal.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300); 
        };

        if (btnClose) {
            btnClose.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }
});

const triageForm = document.getElementById("triageForm");
let   isSubmit   = false;
if (triageForm) {
    triageForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (isSubmit) {
            Swal.fire({
                title: "Peringatan",
                text: "Data sedang diproses...",
                icon: "Warning",
                confirmButtonText: "OK"
            });
            return;
        }

        const submitBtn = triageForm.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        isSubmit = true;

        Swal.fire({
            title: "Informasi",
            text: "Mohon tunggu sebentar.",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const formData = new FormData(triageForm);
            const response = await fetch(triageForm.action, {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (response.ok && result.status === "berhasil") {
                await Swal.fire({
                    title: "Informasi",
                    text: result.message || "Data pasien berhasil diproses.",
                    icon: "success",
                    confirmButtonText: "OK"
                });

                triageForm.reset();
                isSubmit = false;
            } else {
                Swal.fire({
                    title: "Peringatan",
                    text: result.message || "Terjadi kesalahan saat memproses data.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        } catch (err) {
            Swal.fire({
                title: "Peringatan",
                text: "Tidak dapat terhubung ke server.",
                icon: "error",
                confirmButtonText: "OK"
            });
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
}