<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="icon" type="image/x-icon" href="img/logo-apk.png" />

  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js'></script>
  <title>Admin | Cat Calender</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
          <a class="nav-link btn btn-primary btn-sm" href=" {{ '/logout' }} ">Logout <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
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
                  
                  {{-- <input type="hidden" id="event_id">
                   --}}
                  <input type="hidden" id="record_id">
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
                <button class="btn btn-danger d-none" id="btnDelete">Hapus</button>
                <button class="btn btn-primary" id="btnSave">Simpan</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
  <script src="js/admin.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>