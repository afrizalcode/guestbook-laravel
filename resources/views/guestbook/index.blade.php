<!DOCTYPE html>
<html>
<head>
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container my-5">
    <h1 class="text-center mb-4">Buku Tamu</h1>

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form Tambah Tamu -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body bg-primary">
                    <form action="{{ route('guestbook.store') }}" method="POST">
                        @csrf
                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Nama"
                                   value="{{ old('name') }}"
                                   required>
                            <div class="text-danger small" id="error-name">
                                @error('name'){{ $message }}@enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email (opsional)</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Email"
                                   value="{{ old('email') }}">
                            <div class="text-danger small" id="error-email">
                                @error('email'){{ $message }}@enderror
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea name="message"
                                      id="message"
                                      rows="4"
                                      class="form-control @error('message') is-invalid @enderror"
                                      placeholder="Pesan"
                                      required>{{ old('message') }}</textarea>
                            <div class="text-danger small" id="error-message">
                                @error('message'){{ $message }}@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="btn-submit">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Tamu -->
    <h2 class="mb-3 text-center">Daftar Tamu</h2>
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            @foreach($guests as $guest)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body bg-info">
                        <h5 class="card-title">{{ ucwords($guest->name) }} <small class="text-muted">({{ $guest->email ?? '-' }})</small></h5>
                        <p class="card-text">{{ $guest->message }}</p>
                        <p class="text-end"><small class="text-muted">{{ $guest->created_at->format('d M Y H:i') }}</small></p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
// ==========================
//  LIVE VALIDATION SCRIPT
// ==========================

document.addEventListener("DOMContentLoaded", function(){

    const nameEl   = document.getElementById("name");
    const emailEl  = document.getElementById("email");
    const msgEl    = document.getElementById("message");
    const btn      = document.getElementById("btn-submit");

    const errorName = document.getElementById("error-name");
    const errorEmail = document.getElementById("error-email");
    const errorMsg = document.getElementById("error-message");

    // Agar error tidak muncul sebelum user menyentuh input
    let nameTouched = false;
    let emailTouched = false;
    let msgTouched = false;

    // Regex nama hanya huruf, spasi, tanda hubung (-), apostrof (')
    const nameRegex = /^[A-Za-z\s'\-]+$/;

    function validateName(){
        const v = nameEl.value.trim();

        if (!nameTouched) return true;

        if (v.length === 0){
            errorName.innerText = "Nama wajib diisi";
            return false;
        }
        if (v.length < 3){
            errorName.innerText = "Nama minimal 3 karakter";
            return false;
        }
        if (!nameRegex.test(v)){
            errorName.innerText = "Nama hanya boleh berisi huruf, spasi, apostrof (') atau tanda hubung (-).";
            return false;
        }

        errorName.innerText = "";
        return true;
    }

    function validateEmail(){
        const v = emailEl.value.trim();
        if (!emailTouched) return true;

        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (v.length > 0 && !regex.test(v)){
            errorEmail.innerText = "Format email tidak valid";
            return false;
        }

        errorEmail.innerText = "";
        return true;
    }

    function validateMessage(){
        const v = msgEl.value.trim();
        if (!msgTouched) return true;

        if (v.length === 0){
            errorMsg.innerText = "Pesan wajib diisi";
            return false;
        }
        if (v.length < 5){
            errorMsg.innerText = "Pesan minimal 5 karakter";
            return false;
        }

        errorMsg.innerText = "";
        return true;
    }

    // Nonaktifkan tombol kalau salah
    function checkSubmit(){
        btn.disabled = !(validateName() && validateEmail() && validateMessage());
    }

    nameEl.addEventListener("input", function(){
        nameTouched = true;
        validateName();
        checkSubmit();
    });

    emailEl.addEventListener("input", function(){
        emailTouched = true;
        validateEmail();
        checkSubmit();
    });

    msgEl.addEventListener("input", function(){
        msgTouched = true;
        validateMessage();
        checkSubmit();
    });

    // Prevent submit bila masih error
    document.querySelector("form").addEventListener("submit", function(e){
        if (!(validateName() && validateEmail() && validateMessage())){
            e.preventDefault();
        }
    });

});
</script>


</body>
</html>