
<x-header/>
<!-- SECTION EKSTRAKULIKULER -->
<section class="container my-5">
  <h2 class="text-center mb-5 fw-bold" style="color: #0d47a1;">Ekstrakurikuler</h2>

  <div class="d-flex flex-wrap justify-content-center gap-3">
    @foreach ($data as $item)
      <div style="flex: 0 0 calc(20% - 12px);"> <!-- 100% / 5 = 20% -->
        <div class="card h-100 shadow-sm text-center">
          <img src="{{ $item->foto }}" 
               class="card-img-top rounded-3 mx-auto mt-3"
               style="width: 120px; height: 120px; object-fit: cover;" >
          <div class="card-body">
            <h6>{{ $item->nama }}</h6>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>
<x-footer/>