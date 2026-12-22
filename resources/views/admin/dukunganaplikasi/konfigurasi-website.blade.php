@extends('layouts.vertical')

@section('title', 'Konfigurasi Website')

@section('content')
    <link href="{{ asset('assets/css/admin/dukunganaplikasi/konfigurasi-website.css') }}?v={{ filemtime(public_path('assets/css/admin/dukunganaplikasi/konfigurasi-website.css')) }}" rel="stylesheet" type="text/css" />
    @include('layouts.partials.page-title', ['title' => 'Konfigurasi Website', 'subtitle' => 'Dukungan Aplikasi'])

    <div class="row">
        <div class="col-xl-3 col-lg-4 mb-3">
            <div class="nav flex-column nav-pills welcome-config-tabs gap-1 p-1 bg-light-subtle rounded-3 border" id="welcomeConfigTabs" role="tablist" aria-orientation="vertical">
                <button type="button" class="nav-link active text-start fw-semibold d-flex align-items-center py-2 px-3" id="welcome-tab-logos-btn" data-bs-toggle="tab" data-bs-target="#welcome-tab-logos" role="tab" aria-controls="welcome-tab-logos" aria-selected="true" title="Logo Header dan Footer"><i class="ti ti-photo fs-18 me-2"></i><span>Logo</span></button>
                <button type="button" class="nav-link text-start fw-semibold d-flex align-items-center py-2 px-3" id="welcome-tab-identity-btn" data-bs-toggle="tab" data-bs-target="#welcome-tab-identity" role="tab" aria-controls="welcome-tab-identity" aria-selected="false" title="Identitas dan Hero"><i class="ti ti-world fs-18 me-2"></i><span>Identitas &amp; Hero</span></button>
                <button type="button" class="nav-link text-start fw-semibold d-flex align-items-center py-2 px-3" id="welcome-tab-sections-btn" data-bs-toggle="tab" data-bs-target="#welcome-tab-sections" role="tab" aria-controls="welcome-tab-sections" aria-selected="false" title="Menu dan Section"><i class="ti ti-layout-list fs-18 me-2"></i><span>Menu &amp; Section</span></button>
                <button type="button" class="nav-link text-start fw-semibold d-flex align-items-center py-2 px-3" id="welcome-tab-footer-btn" data-bs-toggle="tab" data-bs-target="#welcome-tab-footer" role="tab" aria-controls="welcome-tab-footer" aria-selected="false" title="Footer"><i class="ti ti-layout-bottombar fs-18 me-2"></i><span>Footer</span></button>
            </div>
        </div>
        <div class="col-xl-9 col-lg-8">
            <div class="tab-content" id="welcomeConfigTabsContent">
                <div class="tab-pane fade show active" id="welcome-tab-logos" role="tabpanel" aria-labelledby="welcome-tab-logos-btn" tabindex="0">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-1">Logo Welcome Inspinia</h4><p class="text-muted mb-0">Logo ini khusus untuk halaman welcome. Logo Dashboard tetap dikelola di Profil Aplikasi.</p></div>
                <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.branding.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="card-body row g-3">
                        @foreach (['header_logo_dark' => 'Header untuk mode terang', 'header_logo_light' => 'Header untuk mode gelap', 'footer_logo_dark' => 'Footer untuk mode terang', 'footer_logo_light' => 'Footer untuk mode gelap'] as $field => $label)
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                                @php($logoFallback = str_ends_with($field, '_dark') ? 'assets_default/images/logo-black.png' : 'assets_default/images/logo.png')
                                <div class="mb-2"><img src="{{ $welcomeSettings->assetUrl($field, $logoFallback) }}" alt="{{ $label }}" style="max-height:48px;max-width:180px;object-fit:contain"></div>
                                <input class="form-control" type="file" id="{{ $field }}" name="{{ $field }}" accept="image/*">
                                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="clear[]" value="{{ $field }}" id="clear_{{ $field }}"><label class="form-check-label" for="clear_{{ $field }}">Gunakan logo bawaan Inspinia</label></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer text-end"><button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>Simpan Logo</button></div>
                </form>
            </div>

                </div>
                <div class="tab-pane fade" id="welcome-tab-identity" role="tabpanel" aria-labelledby="welcome-tab-identity-btn" tabindex="0">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-1">Identitas Halaman dan Konten Hero</h4><p class="text-muted mb-0">Pengaturan ini hanya berlaku untuk landing welcome dan tidak mengubah Profil Aplikasi Dashboard.</p></div>
                <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.identity-hero.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <h5 class="mb-3">Identitas dan SEO</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6"><label class="form-label" for="welcome_page_title">Judul halaman</label><input class="form-control" id="welcome_page_title" name="page_title" maxlength="180" value="{{ old('page_title', $welcomeSettings->page_title) }}" placeholder="Judul tab browser"></div>
                            <div class="col-md-3"><label class="form-label" for="welcome_language">Bahasa halaman</label><select class="form-select" id="welcome_language" name="language"><option value="id" @selected(old('language', $welcomeSettings->language ?: 'id') === 'id')>Indonesia</option><option value="en" @selected(old('language', $welcomeSettings->language) === 'en')>English</option></select></div>
                            <div class="col-md-3"><label class="form-label" for="welcome_favicon">Favicon welcome</label><div class="mb-2"><img src="{{ $welcomeSettings->assetUrl('welcome_favicon', 'assets_default/images/favicon.ico') }}" alt="Favicon welcome" width="24" height="24"></div><input class="form-control" type="file" id="welcome_favicon" name="welcome_favicon" accept="image/*"><div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="clear_favicon" name="clear_favicon" value="1"><label class="form-check-label" for="clear_favicon">Gunakan favicon bawaan</label></div></div>
                            <div class="col-12"><label class="form-label" for="welcome_meta_description">Meta description</label><textarea class="form-control" id="welcome_meta_description" name="meta_description" rows="2" maxlength="500">{{ old('meta_description', $welcomeSettings->meta_description) }}</textarea></div>
                            <div class="col-md-8"><label class="form-label" for="welcome_meta_keywords">Meta keywords</label><input class="form-control" id="welcome_meta_keywords" name="meta_keywords" maxlength="500" value="{{ old('meta_keywords', $welcomeSettings->meta_keywords) }}"></div>
                            <div class="col-md-4"><label class="form-label" for="welcome_meta_author">Meta author</label><input class="form-control" id="welcome_meta_author" name="meta_author" maxlength="120" value="{{ old('meta_author', $welcomeSettings->meta_author) }}"></div>
                        </div>
                        <h5 class="mb-3">Hero Section</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="hero_eyebrow">Teks kecil di atas judul</label><input class="form-control" id="hero_eyebrow" name="hero_eyebrow" maxlength="180" value="{{ old('hero_eyebrow', $welcomeSettings->hero_eyebrow) }}"></div>
                            <div class="col-md-6"><label class="form-label" for="hero_title">Judul utama</label><input class="form-control" id="hero_title" name="hero_title" maxlength="255" value="{{ old('hero_title', $welcomeSettings->hero_title) }}"></div>
                            <div class="col-12"><label class="form-label" for="hero_description">Deskripsi Hero</label><textarea class="form-control" id="hero_description" name="hero_description" rows="3" maxlength="1000">{{ old('hero_description', $welcomeSettings->hero_description) }}</textarea></div>
                            <div class="col-md-3"><label class="form-label" for="hero_primary_label">Tombol utama</label><input class="form-control" id="hero_primary_label" name="hero_primary_label" maxlength="60" value="{{ old('hero_primary_label', $welcomeSettings->hero_primary_label) }}"></div>
                            <div class="col-md-3"><label class="form-label" for="hero_primary_url">URL tombol utama</label><input class="form-control" id="hero_primary_url" name="hero_primary_url" maxlength="2048" value="{{ old('hero_primary_url', $welcomeSettings->hero_primary_url) }}"></div>
                            <div class="col-md-3"><label class="form-label" for="hero_secondary_label">Tombol kedua</label><input class="form-control" id="hero_secondary_label" name="hero_secondary_label" maxlength="60" value="{{ old('hero_secondary_label', $welcomeSettings->hero_secondary_label) }}"></div>
                            <div class="col-md-3"><label class="form-label" for="hero_secondary_url">URL tombol kedua</label><input class="form-control" id="hero_secondary_url" name="hero_secondary_url" maxlength="2048" value="{{ old('hero_secondary_url', $welcomeSettings->hero_secondary_url) }}"></div>
                            <div class="col-md-6"><label class="form-label" for="hero_image">Gambar Hero</label><div class="mb-2"><img src="{{ $welcomeSettings->assetUrl('hero_image', 'assets_default/images/dashboard-1.png') }}" alt="{{ $welcomeSettings->hero_image_alt ?: 'Gambar Hero saat ini' }}" class="img-fluid rounded border" style="max-height:140px"></div><input class="form-control" type="file" id="hero_image" name="hero_image" accept="image/*"><small class="text-muted">Maksimal 5 MB. Jika kosong, gambar bawaan Inspinia digunakan.</small><div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="clear_hero_image" name="clear_hero_image" value="1"><label class="form-check-label" for="clear_hero_image">Gunakan gambar bawaan Inspinia</label></div></div>
                            <div class="col-md-6"><label class="form-label" for="hero_image_alt">Teks alternatif gambar</label><input class="form-control" id="hero_image_alt" name="hero_image_alt" maxlength="180" value="{{ old('hero_image_alt', $welcomeSettings->hero_image_alt) }}" placeholder="Deskripsi singkat gambar"></div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2"><button class="btn btn-outline-secondary" type="button" id="welcomePreviewButton" title="Pratinjau perubahan di tab baru"><i class="ti ti-eye me-1"></i>Pratinjau</button><button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>Simpan Identitas &amp; Hero</button></div>
                </form>
            </div>

                </div>
                <div class="tab-pane fade" id="welcome-tab-sections" role="tabpanel" aria-labelledby="welcome-tab-sections-btn" tabindex="0">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-1">Tambah Section dari Partial Blade</h4>
                    <p class="text-muted mb-0">Simpan file bernama <code>welcome-section-nama.blade.php</code> di <code>resources/views/website/default/partials/</code>. Gunakan ID section sesuai nama, misalnya <code>id="nama"</code>, lalu daftarkan di sini.</p>
                </div>
                <div class="card-body">
                    @if ($availablePartialSections->isNotEmpty())
                        <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.sections.store') }}" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-8">
                                <label for="welcomeSectionKey" class="form-label">File Section</label>
                                <select id="welcomeSectionKey" name="section_key" class="form-select" required>
                                    @foreach ($availablePartialSections as $partial)
                                        <option value="{{ $partial['section_key'] }}">{{ $partial['view_name'] }}.blade.php</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-outline-primary"><i class="ti ti-plus me-1"></i>Tambahkan Section</button>
                            </div>
                        </form>
                    @else
                        <p class="text-muted mb-0">Belum ada file section baru. Tambahkan file dengan pola <code>welcome-section-nama.blade.php</code> pada folder partials.</p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.update') }}">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h4 class="card-title mb-1">Tampilan Welcome Inspinia</h4>
                            <p class="text-muted mb-0">Menu dan section saling terhubung. Satu urutan dipakai untuk menu desktop, menu mobile, dan posisi section welcome.</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info" role="status">
                            Panel ini hanya mengatur section bawaan Inspinia. Isi section tetap berasal dari file Blade aplikasi.
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">Periksa kembali nilai pengaturan yang dimasukkan.</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 110px">Urutan</th>
                                        <th>Section</th>
                                        <th style="min-width: 220px">Label Menu</th>
                                        <th class="text-center">Tampilkan menu &amp; section</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sections as $index => $section)
                                        <tr>
                                            <td>
                                                <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section->id }}">
                                                <input type="number" name="sections[{{ $index }}][orders]" class="form-control" min="1" max="100" value="{{ old("sections.$index.orders", $section->orders) }}" aria-label="Urutan {{ $section->section_name }}">
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $section->section_name }}</div>
                                                <small class="text-muted"><code>#{{ $section->section_key }}</code></small>
                                            </td>
                                            <td>
                                                <input type="text" name="sections[{{ $index }}][nav_title]" class="form-control" maxlength="60" value="{{ old("sections.$index.nav_title", $section->nav_title) }}" placeholder="Label navigasi">
                                            </td>
                                            <td class="text-center">
                                                <input type="hidden" name="sections[{{ $index }}][is_visible]" value="0">
                                                <input type="checkbox" name="sections[{{ $index }}][is_visible]" value="1" class="form-check-input" @checked(old("sections.$index.is_visible", $section->is_active && $section->show_in_nav)) aria-label="Tampilkan menu dan section {{ $section->section_name }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Simpan Pengaturan</button>
                    </div>
                </div>
            </form>

                </div>
                <div class="tab-pane fade" id="welcome-tab-footer" role="tabpanel" aria-labelledby="welcome-tab-footer-btn" tabindex="0">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-1">Bagian Footer</h4><p class="text-muted mb-0">Atur grup sosial dan menu footer, isi tautan, urutan, serta visibilitas.</p></div>
                <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.footer.update') }}">
                    @csrf @method('PUT')
                    <div class="card-body">
                        @foreach ($footerGroups as $groupIndex => $group)
                            <div class="border rounded p-3 mb-3">
                                <div class="row g-2 align-items-end mb-3">
                                    <input type="hidden" name="groups[{{ $groupIndex }}][id]" value="{{ $group->id }}">
                                    <div class="col-md-5"><label class="form-label">Nama grup</label><input class="form-control" name="groups[{{ $groupIndex }}][title]" value="{{ $group->title }}" maxlength="80" required></div>
                                    <div class="col-md-2"><label class="form-label">Urutan</label><input class="form-control" type="number" min="1" max="100" name="groups[{{ $groupIndex }}][orders]" value="{{ $group->orders }}" required></div>
                                    <div class="col-md-3"><span class="badge bg-secondary-subtle text-secondary">{{ $group->type === 'social' ? 'Sosial media' : 'Menu tautan' }}</span></div>
                                    <div class="col-md-2 form-check"><input class="form-check-input" type="checkbox" name="groups[{{ $groupIndex }}][is_active]" value="1" id="group_{{ $group->id }}" @checked($group->is_active)><label class="form-check-label" for="group_{{ $group->id }}">Tampilkan</label></div>
                                </div>
                                @foreach ($group->links as $linkIndex => $link)
                                    @php($linkKey = $group->id . '_' . $link->id)
                                    <input type="hidden" name="links[{{ $linkKey }}][id]" value="{{ $link->id }}">
                                    <div class="row g-2 align-items-center mb-2">
                                        <div class="col-md-3"><input class="form-control" name="links[{{ $linkKey }}][label]" value="{{ $link->label }}" aria-label="Label tautan"></div>
                                        <div class="col-md-4"><input class="form-control" name="links[{{ $linkKey }}][url]" value="{{ $link->url }}" aria-label="URL tautan"></div>
                                        <div class="col-md-2"><input class="form-control" name="links[{{ $linkKey }}][icon]" value="{{ $link->icon }}" placeholder="Ikon opsional" aria-label="Kelas ikon"></div>
                                        <div class="col-md-1"><input class="form-control" type="number" min="1" max="100" name="links[{{ $linkKey }}][orders]" value="{{ $link->orders }}" aria-label="Urutan"></div>
                                        <div class="col-md-2 form-check ps-5"><input class="form-check-input" type="checkbox" name="links[{{ $linkKey }}][is_active]" value="1" id="link_{{ $link->id }}" @checked($link->is_active)><label class="form-check-label" for="link_{{ $link->id }}">Tampilkan</label></div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer text-end"><button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>Simpan Footer</button></div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Tambah Grup atau Tautan Footer</h4></div>
                <div class="card-body row g-4">
                    <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.footer-groups.store') }}" class="col-lg-5 row g-2 align-items-end">
                        @csrf<div class="col-6"><label class="form-label">Nama grup</label><input class="form-control" name="title" maxlength="80" required></div><div class="col-3"><label class="form-label">Jenis</label><select class="form-select" name="type"><option value="links">Menu</option><option value="social">Sosial</option></select></div><div class="col-3"><button class="btn btn-outline-primary">Tambah grup</button></div>
                    </form>
                    <form method="POST" action="{{ route('admin.dukunganaplikasi.konfigurasi-website.footer-links.store') }}" class="col-lg-7 row g-2 align-items-end">
                        @csrf<div class="col-md-3"><label class="form-label">Grup</label><select class="form-select" name="group_id" required>@foreach ($footerGroups as $group)<option value="{{ $group->id }}">{{ $group->title }}</option>@endforeach</select></div><div class="col-md-2"><label class="form-label">Label</label><input class="form-control" name="label" required></div><div class="col-md-3"><label class="form-label">URL</label><input class="form-control" name="url" value="#!" required></div><div class="col-md-2"><label class="form-label">Ikon (opsional)</label><input class="form-control" name="icon" placeholder="ti ti-brand-x"></div><div class="col-md-2"><button class="btn btn-outline-primary">Tambah tautan</button></div>
                    </form>
                </div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/admin/dukunganaplikasi/konfigurasi-website.js') }}?v={{ filemtime(public_path('assets/js/admin/dukunganaplikasi/konfigurasi-website.js')) }}"></script>
@endsection
