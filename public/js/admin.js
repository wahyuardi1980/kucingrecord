document.addEventListener("DOMContentLoaded", () => {
    let calendarEl = document.getElementById("calendar");
    let modalEl = document.getElementById("catModal");
    let modal = new bootstrap.Modal(modalEl);

    let cal = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        events: "/events",
        height: "auto", // 👈 DI SINI

        dateClick(info) {
            // RESET FORM (MODE TAMBAH)
            document.getElementById("catForm").reset();
            document.getElementById("record_id").value = "";
            document.getElementById("record_date").value = info.dateStr;

            document.getElementById("btnDelete").classList.add("d-none");
            document.getElementById("btnSave").innerText = "Simpan";

            modal.show();
        },

        eventClick(info) {
            let data = info.event.extendedProps;

            document.getElementById("record_id").value = info.event.id;
            document.getElementById("record_date").value = info.event.startStr;
            document.getElementById("nama_kucing").value = data.nama_kucing;
            document.getElementById("jenis_kelamin").value = data.jenis_kelamin;
            document.getElementById("cuaca").value = data.cuaca;
            document.getElementById("waktu").value = data.waktu;

            document.getElementById("btnDelete").classList.remove("d-none");
            document.getElementById("btnSave").innerText = "Update";

            modal.show();
        },
    });

    cal.render();

    // SAVE / UPDATE
    document.getElementById("btnSave").addEventListener("click", () => {
        let id = document.getElementById("record_id").value;
        let isUpdate = !!id;
        let url = isUpdate ? `/update/${id}` : "/save";

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
            body: JSON.stringify({
                record_date: document.getElementById("record_date").value,
                nama_kucing: document.getElementById("nama_kucing").value,
                jenis_kelamin: document.getElementById("jenis_kelamin").value,
                cuaca: document.getElementById("cuaca").value,
                waktu: document.getElementById("waktu").value,
            }),
        }).then(() => {
            modal.hide();
            cal.refetchEvents();

            if (isUpdate) {
                Swal.fire("Terupdate!", "Data berhasil diupdate.", "success");
            } else {
                Swal.fire("Tersimpan!", "Data berhasil disimpan.", "success");
            }
        });
    });

    // DELETE
    document.getElementById("btnDelete").addEventListener("click", () => {
        let id = document.getElementById("record_id").value;

        Swal.fire({
            title: "Yakin hapus?",
            text: "Data ini tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/delete/${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                    },
                }).then(() => {
                    modal.hide();
                    cal.refetchEvents();

                    Swal.fire("Terhapus!", "Data berhasil dihapus.", "success");
                });
            }
        });
    });
});

// fitur dark mode
const toggleDark = document.getElementById("toggleDark");
const label = document.querySelector('label[for="toggleDark"]');

// load dari localStorage
if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
    toggleDark.checked = true;
}

toggleDark.addEventListener("change", () => {
    if (toggleDark.checked) {
        document.body.classList.add("dark-mode");
        localStorage.setItem("theme", "dark");
    } else {
        document.body.classList.remove("dark-mode");
        localStorage.setItem("theme", "light");
    }
});

toggleDark.addEventListener("change", () => {
    const isDark = toggleDark.checked;
    label.textContent = isDark ? "🌙" : "☀️";
});
