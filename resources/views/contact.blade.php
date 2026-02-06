@extends('layouts.frontend')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <h2 class="mb-4 text-center fw-bold">📞 Hubungi Kami</h2>

        <p class="text-center text-muted mb-4">
            Punya pertanyaan atau ingin bekerjasama?
            Silakan hubungi kami melalui form di bawah ini.
        </p>

        <form method="POST" action="#">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" placeholder="Nama lengkap">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="email@example.com">
            </div>

            <div class="mb-3">
                <label class="form-label">Pesan</label>
                <textarea class="form-control" rows="5" placeholder="Tulis pesan anda..."></textarea>
            </div>

            <div class="text-center">
                <button class="btn btn-primary px-5 rounded-pill">
                    Kirim Pesan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
