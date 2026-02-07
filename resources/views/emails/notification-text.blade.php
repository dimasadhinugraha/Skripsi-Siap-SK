========================================
SIAP SK DESA CIASMARA
Sistem Informasi Administrasi Pelayanan
Surat Keterangan
========================================

@if(isset($greeting))
{{ $greeting }}
@endif

@foreach($lines as $line)
{{ $line }}

@endforeach

@if(isset($actionText) && isset($actionUrl))
{{ $actionText }}:
{{ $actionUrl }}
@endif

@if(isset($additionalLines) && count($additionalLines) > 0)
----------------------------------------
@foreach($additionalLines as $line)
{{ $line }}

@endforeach
@endif

========================================
KANTOR DESA CIASMARA
----------------------------------------
Jl. Raya Ciasmara, Kecamatan Pamijahan
Kabupaten Bogor, Jawa Barat

Email: administrasi@siapsk-ciasmara.com
Website: siapsk-ciasmara.com
========================================

Email ini dikirim secara otomatis oleh sistem.
Mohon tidak membalas email ini.
