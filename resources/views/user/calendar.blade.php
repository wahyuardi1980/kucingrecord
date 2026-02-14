<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Cat Calendar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="css/style.css">
<link rel="icon" type="image/x-icon" href="img/logo-apk.png" />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js'></script>

<script>
  document.addEventListener('DOMContentLoaded',()=>{

 let calendarEl = document.getElementById('calendar');

 let cal = new FullCalendar.Calendar(calendarEl,{
  initialView:'dayGridMonth',
  events:'/events',

  dateClick(info){
    document.getElementById('record_date').value = info.dateStr;
    let modal = new bootstrap.Modal(document.getElementById('catModal'));
    modal.show();
  }
 });

 cal.render();

 document.getElementById('btnSave').addEventListener('click', function(){

   fetch('/save',{
    method:'POST',
    headers:{
      'Content-Type':'application/json',
      'X-CSRF-TOKEN':'{{ csrf_token() }}'
    },
    body:JSON.stringify({
      record_date: document.getElementById('record_date').value,
      nama_kucing: document.getElementById('nama_kucing').value,
      jenis_kelamin: document.getElementById('jenis_kelamin').value,
      cuaca: document.getElementById('cuaca').value,
      waktu: document.getElementById('waktu').value
    })
   })
   .then(()=>{

     bootstrap.Modal.getInstance(
       document.getElementById('catModal')
     ).hide();

     // 🔴 INI YANG BIKIN TITIK MERAH MUNCUL
     cal.refetchEvents();
   });

 });

});

</script>
</head>
<body>

  {{-- navbar --}}
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    {{-- <a class="navbar-brand" href="#">Cat Calender</a> --}}
    <a class="navbar-brand" href=" {{ '/' }} ">
      <img src="img/logo-apk.png" alt="" width="150" height="100">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link btn btn-primary btn-sm" href=" {{ '/login' }} ">Masuk <i class="fa-solid fa-share-from-square"></i></a>
        </li>
        <li class="nav-item">
          <div class="form-check form-switch ms-3">
            <input class="form-check-input" type="checkbox" id="toggleDark">
            <label class="form-check-label" for="toggleDark">
              ☀️
            </label>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row">
    <div class="col-12">
      {{-- <h3 class="text-center mt-5">Aplikasi Jadwal Kucing</h3> --}}
      <div class="col-12 mt-3">
        <div id="calendar">
        </div>
        <!-- MODAL FORM -->
        <div class="modal fade" id="catModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Form Data Kucing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <form id="catForm">

                  <input type="hidden" id="record_date">

                  <div class="mb-2">
                    <label>Nama Kucing</label>
                    <input type="text" id="nama_kucing" class="form-control" required>
                  </div>

                  <div class="mb-2">
                    <label>Jenis Kelamin</label>
                    <select id="jenis_kelamin" class="form-control">
                      <option>Jantan</option>
                      <option>Betina</option>
                    </select>
                  </div>

                  <div class="mb-2">
                    <label>Cuaca</label>
                    <select id="cuaca" class="form-control">
                      <option>Panas</option>
                      <option>Panas Sedang</option>
                      <option>Berawan</option>
                      <option>Mendung</option>
                      <option>Hujan</option>
                      <option>Hujan Lebat</option>
                    </select>
                  </div>

                  <div class="mb-2">
                    <label>Waktu</label>
                    <select id="waktu" class="form-control">
                      <option>Pagi</option>
                      <option>Siang</option>
                      <option>Sore</option>
                      <option>Malam</option>
                      <option>Dini Hari</option>
                    </select>
                  </div>

                </form>
              </div>

              <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnSave">Simpan</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<footer class="app-footer">
    © 2026 — Created by <strong>Wahyu Ardiansyah</strong>
</footer>
<script src="js/dashboard.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>
