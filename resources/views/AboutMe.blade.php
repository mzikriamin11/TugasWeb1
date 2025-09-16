
@extends('layouts.app')

@section('content')
<section class="page-section" id="contact">

<div class="container">
<!-- Contact Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase  mb-0" style='color: #CB0139;'>About Me</h2>
                <!-- Icon Divider-->
                <div class="divider-custom">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>

</div>
<div class="row justify-content-center">
 <div class="row">
        <!-- Data diri -->
        <div class="col-md-8">
            <table class="table table-bordered">
                <tr>
                    <th width="150">Nama</th>
                    <td>Muhammad Zikri Amin</td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td>6304250090</td>
                </tr>
                <tr>
                    <th>Prodi</th>
                    <td>D4- Rekayasa Perangkat Lunak</td>
                </tr>
                <tr>
                    <th>No Kontak</th>
                    <td>+62821-7226-xxxx</td>
                </tr>
                <tr>
                    <th>Media Sosial</th>
                    <td>
                        <ul>
                            <li>Instagram: @mzikriamin11</li>
                            <li>Email: mzikriamin@gmail.com</li>
                        </ul>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Foto profil -->
        <div class="col-md-4 text-center">
            <div class="border rounded p-3 bg-light">
                <p>Foto Profil</p>
                <img src="{{ asset('images/foto.jpg') }}" alt="Foto Produk" width="300">
            </div>
        </div>
    </div>

     <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <div class="mt-5">
    <h4>Video Produk</h4>
    <div class="ratio ratio-16x9">
        <iframe 
            src="https://www.youtube.com/embed/B2gncVMxDgU" 
            title="Video Produk"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
        </iframe>
    </div>
                       
                    </div>
                </div>
            </div>

</div>
</section>


@endsection