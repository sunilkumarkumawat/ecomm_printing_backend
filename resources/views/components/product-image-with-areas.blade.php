@props(['image', 'width' => 100, 'height' => 100, 'showAreas' => true])

@php
    $maskData = $image->printable_areas ? json_decode($image->printable_areas, true) : null;
    $hasMask = !empty($maskData);
    
    // Canvas dimensions from mask data
    $mobileCanvasWidth = $maskData['canvas']['width'] ?? 400;
    $mobileCanvasHeight = $maskData['canvas']['height'] ?? 500;
@endphp

<div class="product-image-container" 
     style="position: relative; display: inline-block; width: {{ $width }}px; height: {{ $height }}px;"
     @if($hasMask) 
         title="Click to view printable area configuration" 
         onclick="showImageMaskPopover(this, {{ json_encode($maskData) }}, '{{ asset('uploads/product_variations/' . $image->image) }}')"
         style="cursor: pointer;"
     @endif>
     
    <img src="{{ asset('uploads/product_variations/' . $image->image) }}" 
         style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;" 
         class="img-thumbnail {{ $hasMask ? 'has-printable-areas' : '' }}" 
         title="{{ $image->image }}">
    
    @if($showAreas && $hasMask)
        @if($maskData['type'] === 'rect')
            @php
                // Convert mobile canvas coordinates to display image percentages
                $leftPercent = (($maskData['x'] ?? 0) / $mobileCanvasWidth) * 100;
                $topPercent = (($maskData['y'] ?? 0) / $mobileCanvasHeight) * 100;
                $widthPercent = (($maskData['width'] ?? 0) / $mobileCanvasWidth) * 100;
                $heightPercent = (($maskData['height'] ?? 0) / $mobileCanvasHeight) * 100;
                
                // Scale radius proportionally to display size
                $radiusPercent = ($maskData['radius'] ?? 0) / $mobileCanvasWidth * $width;
            @endphp
            
            <!-- Rectangular Mask Overlay -->
            <div class="printable-area-overlay" 
                 style="position: absolute; 
                        left: {{ $leftPercent }}%; 
                        top: {{ $topPercent }}%; 
                        width: {{ $widthPercent }}%; 
                        height: {{ $heightPercent }}%; 
                        border: 2px solid #ff6b35; 
                        background: rgba(255, 107, 53, 0.4);
                        border-radius: {{ $radiusPercent }}px;
                        pointer-events: none;
                        z-index: 1;
                        box-sizing: border-box;">
                <div class="area-label" 
                     style="position: absolute; 
                            top: -18px; 
                            left: 0; 
                            background: #ff6b35; 
                            color: white; 
                            padding: 1px 4px; 
                            font-size: 8px; 
                            border-radius: 2px; 
                            white-space: nowrap;
                            font-weight: bold;">
                    {{ $maskData['width'] }}×{{ $maskData['height'] }}
                </div>
            </div>
        @elseif($maskData['type'] === 'polygon' && isset($maskData['points']))
            <!-- Polygon Mask Overlay -->
            @php
                $points = collect($maskData['points'])->map(function($point) use ($mobileCanvasWidth, $mobileCanvasHeight, $width, $height) {
                    $x = (($point['x'] ?? 0) / $mobileCanvasWidth) * $width;
                    $y = (($point['y'] ?? 0) / $mobileCanvasHeight) * $height;
                    return $x . ',' . $y;
                })->implode(' ');
            @endphp
            
            <svg style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1;">
                <polygon points="{{ $points }}" 
                         fill="rgba(255, 107, 53, 0.4)" 
                         stroke="#ff6b35" 
                         stroke-width="2"/>
            </svg>
            
            <div class="area-label" 
                 style="position: absolute; 
                        top: 2px; 
                        left: 2px; 
                        background: #ff6b35; 
                        color: white; 
                        padding: 1px 4px; 
                        font-size: 8px; 
                        border-radius: 2px; 
                        font-weight: bold;
                        z-index: 2;">
                {{ count($maskData['points']) }}pts
            </div>
        @endif
        
        <!-- Configuration Badge -->
        <div class="areas-count-badge" 
             style="position: absolute; 
                    top: 2px; 
                    right: 2px; 
                    background: rgba(255, 107, 53, 0.9); 
                    color: white; 
                    padding: 1px 4px; 
                    font-size: 8px; 
                    border-radius: 8px; 
                    font-weight: bold;
                    z-index: 2;">
            {{ $maskData['type'] === 'rect' ? 'RECT' : 'POLY' }}
        </div>
    @endif
</div>

@push('styles')
<style>
.has-printable-areas {
    border: 2px solid #ff6b35 !important;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
}

.has-printable-areas:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease;
}

.printable-area-overlay {
    animation: pulse-border 2s infinite;
}

@keyframes pulse-border {
    0% { border-color: #ff6b35; }
    50% { border-color: #ff8c5a; }
    100% { border-color: #ff6b35; }
}
</style>
@endpush