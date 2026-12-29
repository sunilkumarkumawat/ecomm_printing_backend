@extends('layout.app')

@section('title','Mask Setup')

@section('admins')
<div class="row">

<!-- LEFT -->
<div class="col-md-8">
    <div class="card card-orange-outline">
        <div class="card-header">
            <h4>Mask Setup – {{ $product->name }}</h4>
        </div>

        <div class="card-body">

            <select id="imageSelector" class="form-control mb-2">
                <option value="">Select image</option>
                @foreach($product->variations as $variation)
                    @foreach($variation->images as $image)
                        <option
                            data-url="{{ asset('uploads/product_variations/'.$image->image) }}"
                            data-variation="{{ $variation->id }}"
                            data-image="{{ $image->id }}">
                            {{ $variation->color->name ?? 'Color' }}
                        </option>
                    @endforeach
                @endforeach
            </select>

            <div class="mb-2">
                <select id="maskType" class="form-control">
                    <option value="rect">Rectangle</option>
                    <option value="polygon">Custom Shape (Polygon)</option>
                </select>
            </div>

            <div class="mb-2">
                <button id="addRect" class="btn btn-success btn-sm">Add Rectangle</button>
                <button id="startDraw" class="btn btn-info btn-sm">Draw Polygon</button>
                <button id="closeShape" class="btn btn-warning btn-sm">Close Shape</button>
                <button id="deleteMask" class="btn btn-danger btn-sm">Delete</button>
                <button id="saveMask" class="btn btn-primary btn-sm">Save</button>
                <button id="testMockup" class="btn btn-outline-success btn-sm" disabled>
                    <i class="fa fa-paint-brush"></i> Test Mockup Editor
                </button>
            </div>

            <div class="canvas-wrapper" style="overflow-x: auto;">
                <canvas id="fabricCanvas" width="300" height="400"></canvas>
            </div>

        </div>
    </div>
</div>

<!-- RIGHT -->
<div class="col-md-4">
    <div class="card card-orange-outline">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-cogs me-2"></i>Mask Properties
            </h5>
        </div>
        <div class="card-body">

            <div id="coordsPanel" class="mb-3 p-3 bg-light rounded">
                <div class="text-muted text-center">
                    <i class="fa fa-mouse-pointer fa-2x mb-2"></i>
                    <p>Select a mask to view coordinates</p>
                </div>
            </div>

            <div id="radiusPanel" style="display: none;">
                <label class="form-label">
                    <i class="fa fa-adjust me-1"></i>Border Radius
                </label>
                <input type="range" id="radiusControl" min="0" max="120" value="0" class="form-range mb-2">
                <div class="d-flex justify-content-between">
                    <small class="text-muted">0px</small>
                    <small><strong>Radius: <span id="radiusValue">0</span>px</strong></small>
                    <small class="text-muted">120px</small>
                </div>
            </div>

            <hr>

            <div class="mb-2">
                <h6>
                    <i class="fa fa-cog me-1"></i>Image Options
                </h6>
            </div>
            <div class="mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="transparentCheckbox">
                    <label class="form-check-label" for="transparentCheckbox">Transparent Image</label>
                </div>
            </div>

            <div class="mb-2">
                <h6>
                    <i class="fa fa-code me-1"></i>JSON Output
                </h6>
            </div>
            <div id="output" class="p-2 bg-dark text-light rounded" style="font-size: 11px; max-height: 300px; overflow-y: auto;">
                <div class="text-muted text-center py-3">
                    <i class="fa fa-file-code-o fa-2x mb-2"></i>
                    <p>JSON will appear here</p>
                </div>
            </div>

        </div>
    </div>
</div>

</div>
<style>
.card-orange-outline{
    border:1px solid #ff6b35;
    border-radius:6px;
}
.card-orange-outline .card-header{
    background:#ff6b35;
    color:#fff;
}
.canvas-wrapper{
    border:2px solid #ff6b35;
    padding:10px;
    display:flex;
    align-items: center;
    justify-content: center;
    background:#fff;
    overflow: auto;
    width: 100%;
    max-width: 100%;
    min-height: 540px;
}

.canvas-wrapper canvas {
    display: block;
    margin: 0 auto;
    width: 100%;
    max-width: 380px;
    height: auto;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.15);
    border-radius: 4px;
}

.text-sm {
    font-size: 0.875rem;
}

#coordsPanel {
    min-height: 120px;
}

#output {
    font-family: 'Courier New', monospace;
    white-space: pre-wrap;
    word-break: break-all;
}

#output pre {
    margin: 0;
    color: #00ff00;
}

.form-range::-webkit-slider-thumb {
    background: #ff6b35;
}

.form-range::-moz-range-thumb {
    background: #ff6b35;
    border: none;
}

@keyframes blink {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0.3; }
}
</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>
<script>
/* ===== CONFIG ===== */
// Canvas size - FIXED 300×400 (same for both configuration and mockup editor)
const CANVAS_SIZE = { width: 300, height: 400 };

// Scaling will depend on Fabric canvas zoom — compute at runtime
function getCanvasZoom() {
    try { return canvas.getZoom() || 1; } catch (e) { return 1; }
}

fabric.Object.prototype.objectCaching = false;

function debounce(fn, delay) {
    let t;
    return function(...args) {
        clearTimeout(t);
        t = setTimeout(() => fn.apply(this, args), delay);
    };
}

function applyResponsiveLayoutAdmin() {
    const wrapper = document.querySelector('.canvas-wrapper');
    if (!wrapper || !canvas) return;

    // Get actual available space inside wrapper
    const containerWidth = wrapper.clientWidth || window.innerWidth;
    const containerHeight = wrapper.clientHeight || window.innerHeight;

    // Calculate scale based on container size (with small margin)
    const availableWidth = Math.max(containerWidth - 20, 240);
    const availableHeight = Math.max(containerHeight - 20, 300);

    const scaleX = availableWidth / CANVAS_SIZE.width;
    const scaleY = availableHeight / CANVAS_SIZE.height;
    const scale = Math.min(1, Math.min(scaleX, scaleY));

    // Set Fabric zoom
    canvas.setZoom(scale);

    // Update canvas DOM dimensions
    const canv = document.getElementById('fabricCanvas');
    if (canv) {
        const newWidth = Math.round(CANVAS_SIZE.width * scale);
        const newHeight = Math.round(CANVAS_SIZE.height * scale);

        canv.style.width = newWidth + 'px';
        canv.style.height = newHeight + 'px';
        canv.style.display = 'block';
    }

    // Update wrapper to match canvas size for proper centering
    wrapper.style.width = '100%';
    wrapper.style.height = Math.round(CANVAS_SIZE.height * scale) + 'px';

    // Critical: reset canvas viewport and recalculate interaction coordinates
    canvas.calcOffset();
    canvas.renderAll();
}

// Apply responsive layout on load and when window resizes
window.addEventListener('resize', debounce(applyResponsiveLayoutAdmin, 120));
window.addEventListener('orientationchange', () => setTimeout(applyResponsiveLayoutAdmin, 300));
setTimeout(applyResponsiveLayoutAdmin, 100);

/* ===== STATE ===== */
let canvas = new fabric.Canvas('fabricCanvas');
let activeMask = null;
let drawPoints = [];
let drawing = false;

let currentVariation = null;
let currentImage = null;
let existingConfigurations = @json($existingConfigurations ?? []);

/* ===== LOAD IMAGE ===== */
$('#imageSelector').on('change',function(){
    const opt = $(this).find(':selected');
    const url = opt.data('url');
    currentVariation = opt.data('variation');
    currentImage = opt.data('image');

    if(!url) return;

    fabric.Image.fromURL(url,img=>{
        canvas.clear();
        activeMask = null;
        drawPoints = [];

        // Center and fit image to canvas
        const scale = Math.min(
            CANVAS_SIZE.width / img.width,
            CANVAS_SIZE.height / img.height
        );

        img.set({
            scaleX: scale,
            scaleY: scale,
            left: CANVAS_SIZE.width / 2,
            top: CANVAS_SIZE.height / 2,
            originX: 'center',
            originY: 'center',
            selectable: false
        });

        canvas.add(img);
        canvas.sendToBack(img);

        // Load existing mask configuration if available
        loadExistingMask();

        // Apply responsive layout after image loads
        setTimeout(applyResponsiveLayoutAdmin, 50);
    });
});

/* ===== LOAD EXISTING MASK ===== */
function loadExistingMask() {
    if (!currentVariation || !currentImage) return;

    const key = `${currentVariation}-${currentImage}`;
    const maskData = existingConfigurations[key];

    // Set transparent checkbox state (if present in saved configuration)
    $('#transparentCheckbox').prop('checked', maskData && maskData.transparent ? true : false);

    if (!maskData) return;

    if (maskData.type === 'rect') {
        // Convert saved (logical) coordinates to admin canvas coordinates using current zoom
        const zoom = getCanvasZoom();
        const adminX = (maskData.x || 0) * zoom;
        const adminY = (maskData.y || 0) * zoom;
        const adminWidth = (maskData.width || 0) * zoom;
        const adminHeight = (maskData.height || 0) * zoom;

        const rect = new fabric.Rect({
            left: adminX,
            top: adminY,
            width: adminWidth,
            height: adminHeight,
            rx: parseFloat(maskData.radius) || 0,
            ry: parseFloat(maskData.radius) || 0,
            fill: 'rgba(255,107,53,0.3)',
            stroke: '#ff6b35',
            strokeWidth: 2,
            lockUniScaling: true,
            cornerColor: '#ff6b35'
        });

        canvas.add(rect);
        canvas.setActiveObject(rect);
        activeMask = rect;

        // Force update the display to show exact saved coordinates
        setTimeout(() => {
            // Override the calculated coordinates with exact saved values
            const exactMobileX = parseInt(maskData.x);
            const exactMobileY = parseInt(maskData.y);
            const exactMobileW = parseInt(maskData.width);
            const exactMobileH = parseInt(maskData.height);
            const exactRadius = parseInt(maskData.radius) || 0;

            $('#coordsPanel').html(`
                <div class="mb-2">
                    <strong>Rectangle Mask (Loaded)</strong>
                </div>
                <div class="text-sm">
                    <strong>Coordinates (300×400 Canvas):</strong><br>
                    X: ${exactMobileX}px<br>
                    Y: ${exactMobileY}px<br>
                    Width: ${exactMobileW}px<br>
                    Height: ${exactMobileH}px<br>
                    Radius: ${exactRadius}px
                </div>
            `);

            // Show exact saved JSON
            const exactMaskData = {
                canvas: CANVAS_SIZE,
                type: 'rect',
                x: exactMobileX,
                y: exactMobileY,
                width: exactMobileW,
                height: exactMobileH,
                radius: exactRadius,
                transparent: maskData && maskData.transparent ? true : false
            };

            $('#output').html(`<strong>Loaded Configuration:</strong><br><pre>${JSON.stringify(exactMaskData, null, 2)}</pre>`);
            $('#output').prepend('<div class="text-info mb-1"><i class="fa fa-database"></i> Exact Saved Data</div>');
        }, 100);

        // Update UI
        $('#maskType').val('rect');
        $('#radiusControl').val(parseFloat(maskData.radius) || 0);
        $('#radiusValue').text(parseInt(maskData.radius) || 0);

        toastr.success('Existing mask configuration loaded with exact coordinates');
    }

    if (maskData.type === 'polygon' && maskData.points) {
        // Convert saved (logical) polygon points to admin canvas coordinates using current zoom
        const zoom = getCanvasZoom();
        const adminPoints = maskData.points.map(p => ({
            x: (parseFloat(p.x) || 0) * zoom,
            y: (parseFloat(p.y) || 0) * zoom
        }));

        const poly = new fabric.Polygon(adminPoints, {
            fill: 'rgba(255,107,53,0.3)',
            stroke: '#ff6b35',
            strokeWidth: 2,
            lockUniScaling: true,
            cornerColor: '#ff6b35'
        });

        canvas.add(poly);
        canvas.setActiveObject(poly);
        activeMask = poly;

        // Force update the display to show exact saved coordinates
        setTimeout(() => {
            const exactPoints = maskData.points.map(p => ({
                x: parseInt(p.x),
                y: parseInt(p.y)
            }));

            const bounds = poly.getBoundingRect();
            const exactBounds = {
                x: Math.min(...exactPoints.map(p => p.x)),
                y: Math.min(...exactPoints.map(p => p.y)),
                width: Math.max(...exactPoints.map(p => p.x)) - Math.min(...exactPoints.map(p => p.x)),
                height: Math.max(...exactPoints.map(p => p.y)) - Math.min(...exactPoints.map(p => p.y))
            };

            $('#coordsPanel').html(`
                <div class="mb-2">
                    <strong>Polygon Mask (Loaded)</strong>
                </div>
                <div class="row text-sm">
                    <div class="col-6">
                        <strong>Mobile Bounds:</strong><br>
                        X: ${exactBounds.x}px<br>
                        Y: ${exactBounds.y}px<br>
                        W: ${exactBounds.width}px<br>
                        H: ${exactBounds.height}px<br>
                        Points: ${exactPoints.length}
                    </div>
                    <div class="col-6">
                        <strong>Admin Bounds:</strong><br>
                        X: ${Math.round(bounds.left)}px<br>
                        Y: ${Math.round(bounds.top)}px<br>
                        W: ${Math.round(bounds.width)}px<br>
                        H: ${Math.round(bounds.height)}px<br>
                        Scale: 1.00
                    </div>
                </div>
            `);

            // Show exact saved JSON
            const exactMaskData = {
                canvas: CANVAS_SIZE,
                type: 'polygon',
                points: exactPoints,
                transparent: maskData && maskData.transparent ? true : false
            };

            $('#output').html(`<strong>Loaded Configuration:</strong><br><pre>${JSON.stringify(exactMaskData, null, 2)}</pre>`);
            $('#output').prepend('<div class="text-info mb-1"><i class="fa fa-database"></i> Exact Saved Data</div>');
        }, 100);

        // Update UI
        $('#maskType').val('polygon');

        toastr.success('Existing polygon mask loaded with exact coordinates');
    }
}

/* ===== ADD RECT ===== */
$('#addRect').on('click',()=>{
    if($('#maskType').val() !== 'rect') return;

    const rect = new fabric.Rect({
        left:120,
        top:90,
        width:180,
        height:220,
        rx:0,
        ry:0,
        fill:'rgba(255,107,53,0.3)',
        stroke:'#ff6b35',
        strokeWidth:2,
        lockUniScaling:true,
        cornerColor:'#ff6b35'
    });

    canvas.add(rect);
    canvas.setActiveObject(rect);
    activeMask = rect;
    applyResponsiveLayoutAdmin();
});

/* ===== POLYGON DRAW ===== */
$('#startDraw').on('click',()=>{
    if($('#maskType').val() !== 'polygon') return;
    drawPoints = [];
    drawing = true;
    activeMask && canvas.remove(activeMask);
});

canvas.on('mouse:down',e=>{
    if(!drawing) return;
    const p = canvas.getPointer(e.e);
    drawPoints.push({x:p.x,y:p.y});

    canvas.add(new fabric.Circle({
        left:p.x-3, top:p.y-3, radius:3,
        fill:'#ff6b35', selectable:false
    }));
});

$('#closeShape').on('click',()=>{
    if(drawPoints.length < 3) return alert('Min 3 points');

    const poly = new fabric.Polygon(drawPoints,{
        fill:'rgba(255,107,53,0.3)',
        stroke:'#ff6b35',
        strokeWidth:2,
        lockUniScaling:true,
        cornerColor:'#ff6b35'
    });

    canvas.add(poly);
    canvas.setActiveObject(poly);
    activeMask = poly;
    drawing = false;
    applyResponsiveLayoutAdmin();
});

/* ===== DELETE ===== */
$('#deleteMask').on('click',()=>{
    if(activeMask){
        canvas.remove(activeMask);
        activeMask = null;
        clearPanel();
        toastr.info('Mask deleted');
    } else {
        toastr.warning('No mask selected to delete');
    }
});

/* ===== SYNC PANEL ===== */
canvas.on('object:modified',syncPanel);
canvas.on('object:moving',syncPanel);
canvas.on('object:scaling',syncPanel);
canvas.on('object:rotating',syncPanel);
canvas.on('selection:created',syncPanel);
canvas.on('selection:updated',syncPanel);
canvas.on('selection:cleared',clearPanel);

function clearPanel() {
    activeMask = null;
    $('#coordsPanel').html(`
        <div class="text-muted text-center">
            <i class="fa fa-mouse-pointer fa-2x mb-2"></i>
            <p>Select a mask to view coordinates</p>
        </div>
    `);
    $('#radiusPanel').hide();
    $('#output').html(`
        <div class="text-muted text-center py-3">
            <i class="fa fa-file-code-o fa-2x mb-2"></i>
            <p>JSON will appear here</p>
        </div>
    `);
}

function syncPanel(){
    const obj = canvas.getActiveObject();
    if(!obj) {
        $('#coordsPanel').html('<div class="text-muted">Select a mask</div>');
        $('#output').text('');
        return;
    }

    activeMask = obj;

    if(obj.type === 'rect'){
        $('#radiusPanel').show();

        const radius = obj.rx || 0;
        $('#radiusControl').val(radius);
        $('#radiusValue').text(radius);

        // Get the current bounding box of the resized/moved rectangle (in DOM/scaled coords)
        const boundingRect = obj.getBoundingRect();
        const zoom = getCanvasZoom();

        // Convert back to logical (saved) coordinates by dividing by zoom
        const x = Math.round(boundingRect.left / zoom);
        const y = Math.round(boundingRect.top / zoom);
        const width = Math.round(boundingRect.width / zoom);
        const height = Math.round(boundingRect.height / zoom);

        $('#coordsPanel').html(`
            <div class="mb-2">
                <strong>Rectangle Mask</strong>
            </div>
            <div class="text-sm">
                <strong>Coordinates (300×400 Canvas):</strong><br>
                X: ${x}px<br>
                Y: ${y}px<br>
                Width: ${width}px<br>
                Height: ${height}px<br>
                Radius: ${radius}px<br>
                Scale: ${obj.scaleX.toFixed(2)}
            </div>
        `);

        // Update real-time JSON output
        const maskData = {
            canvas: CANVAS_SIZE,
            type: 'rect',
            x: parseInt(x),
            y: parseInt(y),
            width: parseInt(width),
            height: parseInt(height),
            radius: parseInt(radius),
            transparent: $('#transparentCheckbox').is(':checked')
        };

        $('#output').html(`<strong>Real-time JSON:</strong><br><pre>${JSON.stringify(maskData, null, 2)}</pre>`);

        // Add live indicator
        $('#output').prepend('<div class="text-success mb-1"><i class="fa fa-circle text-success" style="animation: blink 1s infinite;"></i> Live Preview</div>');
    }

    if(obj.type === 'polygon'){
        $('#radiusPanel').hide();

        // Calculate polygon bounds and mobile points converting from scaled coords to logical coords
        const bounds = obj.getBoundingRect();
        const zoom = getCanvasZoom();
        const mobileBounds = {
            x: Math.round(bounds.left / zoom),
            y: Math.round(bounds.top / zoom),
            width: Math.round(bounds.width / zoom),
            height: Math.round(bounds.height / zoom)
        };

        // Convert points to logical (saved) coordinates
        const mobilePoints = obj.points.map(p => ({
            x: parseInt(Math.round((p.x + obj.left) / zoom)),
            y: parseInt(Math.round((p.y + obj.top) / zoom))
        }));

        $('#coordsPanel').html(`
            <div class="mb-2">
                <strong>Polygon Mask</strong>
            </div>
            <div class="row text-sm">
                <div class="col-6">
                    <strong>Mobile Bounds:</strong><br>
                    X: ${mobileBounds.x}px<br>
                    Y: ${mobileBounds.y}px<br>
                    W: ${mobileBounds.width}px<br>
                    H: ${mobileBounds.height}px<br>
                    Points: ${mobilePoints.length}
                </div>
                <div class="col-6">
                    <strong>Admin Bounds:</strong><br>
                    X: ${Math.round(bounds.left)}px<br>
                    Y: ${Math.round(bounds.top)}px<br>
                    W: ${Math.round(bounds.width)}px<br>
                    H: ${Math.round(bounds.height)}px<br>
                    Scale: ${obj.scaleX.toFixed(2)}
                </div>
            </div>
        `);

        // Update real-time JSON output
        const maskData = {
            canvas: CANVAS_SIZE,
            type: 'polygon',
            points: mobilePoints,
            transparent: $('#transparentCheckbox').is(':checked')
        };

        $('#output').html(`<strong>Real-time JSON:</strong><br><pre>${JSON.stringify(maskData, null, 2)}</pre>`);

        // Add live indicator
        $('#output').prepend('<div class="text-success mb-1"><i class="fa fa-circle text-success" style="animation: blink 1s infinite;"></i> Live Preview</div>');
    }
}

/* ===== RADIUS ===== */
$('#radiusControl').on('input',function(){
    if(!activeMask || activeMask.type!=='rect') return;

    const r = parseInt(this.value);
    const maxR = Math.min(activeMask.width * activeMask.scaleX, activeMask.height * activeMask.scaleY)/2;
    const finalRadius = Math.min(r, maxR);

    activeMask.set({ rx: finalRadius, ry: finalRadius });
    $('#radiusValue').text(finalRadius);
    canvas.renderAll();

    // Update real-time display
    syncPanel();
});

/* ===== SAVE ===== */
$('#saveMask').on('click',()=>{
    if(!activeMask) {
        toastr.error('No mask selected to save');
        return;
    }

    if(!currentVariation || !currentImage) {
        toastr.error('Please select an image first');
        return;
    }

    let data = { canvas: CANVAS_SIZE };

    if(activeMask.type === 'rect'){
        // Get the current bounding box of the resized/moved rectangle
        const boundingRect = activeMask.getBoundingRect();
        // Account for canvas zoom to obtain logical coordinates
        const zoom = getCanvasZoom();
        const x = Math.round(boundingRect.left / zoom);
        const y = Math.round(boundingRect.top / zoom);
        const width = Math.round(boundingRect.width / zoom);
        const height = Math.round(boundingRect.height / zoom);
        const radius = Math.round(activeMask.rx || 0);

        data.type = 'rect';
        data.x = parseInt(x);
        data.y = parseInt(y);
        data.width = parseInt(width);
        data.height = parseInt(height);
        data.radius = parseInt(radius);
    }

    if(activeMask.type === 'polygon'){
        // Convert polygon points to logical coordinates accounting for zoom
        const zoom = getCanvasZoom();
        const points = activeMask.points.map(p => ({
            x: Math.round((p.x + activeMask.left) / zoom),
            y: Math.round((p.y + activeMask.top) / zoom)
        }));

        data.type = 'polygon';
        data.points = points.map(p => ({
            x: parseInt(p.x),
            y: parseInt(p.y)
        }));
    }

    // Attach transparent flag to saved data
    data.transparent = $('#transparentCheckbox').is(':checked');

    // Show the data being saved
    $('#output').html(`<strong>Saving...</strong><br><pre>${JSON.stringify(data, null, 2)}</pre>`);

    $.ajax({
        url: "{{ route('product.configuration.save', $product->id) }}",
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            variation_id: currentVariation,
            image_id: currentImage,
            mask: data
        },
        success: function(response) {
            if (response.success) {
                toastr.success('Mask configuration saved successfully!');
                $('#output').prepend('<div class="text-success mb-2"><i class="fa fa-check-circle"></i> Saved Successfully</div>');
            } else {
                toastr.error(response.message || 'Failed to save configuration');
            }
        },
        error: function(xhr, status, error) {
            console.error('Save error:', xhr.responseText);
            toastr.error('Error saving configuration. Please try again.');

            // Restore real-time display
            syncPanel();
        }
    });
});

/* ===== TEST MOCKUP EDITOR ===== */
$('#testMockup').on('click', () => {
    if (!currentVariation || !currentImage) {
        toastr.error('Please select an image first');
        return;
    }

    const url = `{{ route('mockup.editor', ['productId' => $product->id, 'variationId' => '__VARIATION__', 'imageId' => '__IMAGE__']) }}`
        .replace('__VARIATION__', currentVariation)
        .replace('__IMAGE__', currentImage);

    window.open(url, '_blank');
});

// Enable/disable test mockup button based on selection
$('#imageSelector').on('change', function() {
    const hasSelection = $(this).val() !== '';
    $('#testMockup').prop('disabled', !hasSelection);
});
</script>


@endsection
