@extends('layouts.app')

@section('content')
<section class="page-section portfolio" id="portfolio">
            <div class="container">
                <!-- Portfolio Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase  mb-0" style='color: #CB0139'>Product</h2>
                <!-- Icon Divider-->
                <div class="divider-custom">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- Portfolio Grid Items-->
                <div class="row justify-content-center">
                    <!-- Portfolio Item 1-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal1">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak1.png') }}"  alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 2-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal2">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak2.png') }}"  alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 3-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal3">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak3.png') }}"  alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 4-->
                    <div class="col-md-6 col-lg-4 mb-5 mb-lg-0">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal4">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak4.png') }}"  alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 5-->
                    <div class="col-md-6 col-lg-4 mb-5 mb-md-0">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal5">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak5.png') }}"  alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 6-->
                    <div class="col-md-6 col-lg-4">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal6">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/KotakTisu.png') }}"  alt="..." />
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- Portfolio Modals-->
        <!-- Portfolio Modal 1-->
        <div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" aria-labelledby="portfolioModal1" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title text-uppercase mb-0" style='color: #CB0139'>Tanjak Sarang Kerengga</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                    <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak1.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    
                                    <p class="mb-4">
                                       Tanjak Sarang Kerengga adalah salah satu jenis tanjak Melayu yang memiliki bentuk unik, 
                                       dibuat dari kain songket atau tenun, dan sering dipakai pada acara-acara adat tertentu 
                                       untuk menunjukkan martabat dan identitas budaya. Nama "Sarang Kerengga" merujuk pada bentuk
                                        atau pola tertentu dari tanjak tersebut, yang dibuat tangan dan mencerminkan warisan budaya Melayu
                                    </p>
<div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Tanjak Melayu</td>
        </tr>

        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Jenis Tanjak</td>
          <td class="text-start">: Tanjak Sarang Kerengga</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Ukuran</td>
          <td class="text-start">: 53-64 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Size</td>
          <td class="text-start">: All Size</td>
        </tr>
                <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>


                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Portfolio Modal 2-->
        <div class="portfolio-modal modal fade" id="portfolioModal2" tabindex="-1" aria-labelledby="portfolioModal2" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title text-uppercase mb-0" style='color: #CB0139'>Tanjak Dendam Tak Sudah</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                   <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak2.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    

<p class="mb-4">
                                        "Tanjak dendam tak sudah" merujuk pada sejenis tanjak (penutup kepala tradisional Melayu) dengan
                                         motif atau ikatan yang disebut "Dendam Tak Sudah", yang melambangkan keinginan kuat seseorang untuk
                                          mencapai sesuatu atau mengartikan semangat juang. "Dendam" dalam konteks ini bukanlah amarah, melainkan 
                                        hasrat yang gigih untuk meraih cita-cita, dan diwujudkan dalam bentuk ikatan atau motif yang rumit pada tanjak
                                    </p>
<div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Tanjak Melayu</td>
        </tr>

        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Jenis Tanjak</td>
          <td class="text-start">: Tanjak Dendam Tak Sudah</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Ukuran</td>
          <td class="text-start">: 53-64 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Size</td>
          <td class="text-start">: All Size</td>
        </tr>
                <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>


                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Portfolio Modal 3-->
        <div class="portfolio-modal modal fade" id="portfolioModal3" tabindex="-1" aria-labelledby="portfolioModal3" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title text-uppercase mb-0" style='color: #CB0139'>Tanjak Dendam Tak Sudah</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                    <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak3.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    
<p class="mb-4">
                                        "Tanjak dendam tak sudah" merujuk pada sejenis tanjak (penutup kepala tradisional Melayu) dengan
                                         motif atau ikatan yang disebut "Dendam Tak Sudah", yang melambangkan keinginan kuat seseorang untuk
                                          mencapai sesuatu atau mengartikan semangat juang. "Dendam" dalam konteks ini bukanlah amarah, melainkan 
                                        hasrat yang gigih untuk meraih cita-cita, dan diwujudkan dalam bentuk ikatan atau motif yang rumit pada tanjak
                                    </p>
<div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Tanjak Melayu</td>
        </tr>

        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Jenis Tanjak</td>
          <td class="text-start">: Tanjak Dendam Tak Sudah</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Ukuran</td>
          <td class="text-start">: 53-64 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Size</td>
          <td class="text-start">: All Size</td>
        </tr>
                <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>


                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Portfolio Modal 4-->
        <div class="portfolio-modal modal fade" id="portfolioModal4" tabindex="-1" aria-labelledby="portfolioModal4" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title  text-uppercase mb-0" style='color: #CB0139'>Tanjak Ayam Patah Kepak</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                    <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak4.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    <p class="mb-4">
                                        Tanjak Ayam Patah Kepak adalah salah satu jenis tanjak atau destar Melayu yang terkenal dengan
                                         bentuknya menyerupai kepak ayam yang patah, dan mulai populer pada tahun 1984 saat dipakai oleh 
                                         Sultan Perak, Almarhum Sultan Azlan Muhibbuddin Shah. Tanjak ini memiliki ciri khas yang unik dan 
                                         dipakai untuk acara adat istiadat serta resmi di
                                         kalangan masyarakat Melayu, dengan warna dan dokoh yang menandakan status pemakainya
                                    </p>
<div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Tanjak Melayu</td>
        </tr>

        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Jenis Tanjak</td>
          <td class="text-start">: Tanjak Ayam Patah Kepak</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Ukuran</td>
          <td class="text-start">: 53-64 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Size</td>
          <td class="text-start">: All Size</td>
        </tr>
                <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>

                                   
                                   
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Portfolio Modal 5-->
        <div class="portfolio-modal modal fade" id="portfolioModal5" tabindex="-1" aria-labelledby="portfolioModal5" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title text-uppercase mb-0" style='color: #CB0139'>Tanjak</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                    <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/Tanjak5.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    <p class="mb-4">
                                       Tanjak pial ayam adalah salah satu jenis tanjak (penutup kepala tradisional Melayu) yang merupakan bentuk penyederhanaan dari tanjak lain, dan memiliki makna keberanian serta kesederhanaan, terinspirasi dari bentuk jengger atau pial ayam yang berwarna merah pada kepala ayam
                                    
<div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Tanjak Melayu</td>
        </tr>

        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Jenis Tanjak</td>
          <td class="text-start">: Tanjak Pial Ayam </td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Ukuran</td>
          <td class="text-start">: 53-64 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Size</td>
          <td class="text-start">: All Size</td>
        </tr>
                <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>

                                    
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Portfolio Modal 6-->
        <div class="portfolio-modal modal fade" id="portfolioModal6" tabindex="-1" aria-labelledby="portfolioModal6" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!-- Portfolio Modal - Title-->
                                    <h2 class="portfolio-modal-title  text-uppercase mb-0" style='color: #CB0139'>Kotak Tisu</h2>
                                    <!-- Icon Divider-->
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <!-- Portfolio Modal - Image-->
                                    <img class="img-fluid  border rounded p-3 bg-light" src="{{ asset('images/KotakTisu.png') }}"  alt="..." />
                                    <!-- Portfolio Modal - Text-->
                                    <p class="mb-4">Tempat tisu yang dilapisi oleh songket Melayu. Memiliki Berbagai Macam Warna & Motif sehingga bagus untuk di atas meja</p>
 <div class="mt-5">
  <h4>Spesifikasi Produk</h4>
  <div class="table-responsive">
    <table class="table table-borderless align-middle">
      <tbody>
        <tr>
          <td class="text-start fw-semibold" style="width:30%;">Nama Produk</td>
          <td class="text-start">: Kotak Tisu Lapis Kain Songket</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Panjang</td>
          <td class="text-start">: 15 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Lebar</td>
          <td class="text-start">: 5 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Tinggi</td>
          <td class="text-start">: 4 Cm</td>
        </tr>
        <tr>
          <td class="text-start fw-semibold">Bahan </td>
          <td class="text-start">: Kain Songket Melayu Berbagai Motif</td>
        </tr>
        
      </tbody>
    </table>
  </div>
</div>
                 
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Close Window
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
@endsection