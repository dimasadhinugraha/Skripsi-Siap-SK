@props([
    'src' => '',
    'alt' => '',
    'class' => '',
    'loading' => 'lazy',
    'fetchpriority' => null,
    'sizes' => '100vw',
    'width' => null,
    'height' => null,
])

@php
    use App\Services\ImageOptimizationService;
    
    // Get WebP version if available
    $webpSrc = ImageOptimizationService::getWebPPath($src);
    $hasWebP = !empty($webpSrc);
    
    // Get final source URL
    $finalSrc = $src;
    if (str_starts_with($src, 'news/') || str_starts_with($src, 'public/')) {
        $finalSrc = Storage::url($src);
    } elseif (!str_starts_with($src, 'http') && !str_starts_with($src, '/storage')) {
        $finalSrc = $src;
    }
    
    // Build attributes
    $imgAttributes = [
        'class' => $class,
        'alt' => $alt,
        'loading' => $loading,
    ];
    
    if ($fetchpriority) {
        $imgAttributes['fetchpriority'] = $fetchpriority;
    }
    
    if ($width) {
        $imgAttributes['width'] = $width;
    }
    
    if ($height) {
        $imgAttributes['height'] = $height;
    }
@endphp

@if($hasWebP)
<picture>
    <source srcset="{{ $webpSrc }}" type="image/webp" sizes="{{ $sizes }}">
    <img src="{{ $finalSrc }}" 
         @foreach($imgAttributes as $key => $value)
             @if($value) {{ $key }}="{{ $value }}" @endif
         @endforeach
    >
</picture>
@else
<img src="{{ $finalSrc }}" 
     @foreach($imgAttributes as $key => $value)
         @if($value) {{ $key }}="{{ $value }}" @endif
     @endforeach
>
@endif
