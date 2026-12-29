<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8">
<title>Professional Mockup Editor</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
html, body { width: 100%; height: 100%; overflow: hidden; }
body {
    touch-action: manipulation;
    overscroll-behavior: none;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
}

/* IMPORTANT: allow canvas interactions */
.canvas-container {
    pointer-events: auto !important;
}
.canvas-container canvas {
    pointer-events: auto !important;
    touch-action: none !important; /* IMPORTANT for mobile resize */
}

.canvas-container {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin: 0 auto !important;
    overflow: auto;
    position: relative;
    background: linear-gradient(45deg, rgba(255,255,255,0.02), rgba(255,255,255,0.05));
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.1);
}

.canvas-container canvas {
    display: block;
    margin: 0 auto;
    width: 300px;
    height: 400px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255,255,255,0.1);
    border-radius: 12px;
    background: white;
}

.tab-active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
}
.tab-btn {
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
}
.tab-btn:hover {
    background: rgba(102, 126, 234, 0.1);
    border-bottom-color: rgba(102, 126, 234, 0.5);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
    border: none;
}
.btn-primary:hover {
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    transform: translateY(-2px);
}

.tool-btn {
    background: rgba(55, 65, 81, 0.8);
    border: 1px solid rgba(107, 114, 128, 0.3);
    transition: all 0.2s ease;
    border-radius: 8px;
    cursor: pointer;
}
.tool-btn:hover {
    background: rgba(75, 85, 99, 1);
    border-color: rgba(102, 126, 234, 0.5);
    transform: translateY(-1px);
}
</style>
</head>

<body>

<div class="h-full flex flex-col bg-slate-900">

    <!-- Header -->
    <div class="bg-slate-800 border-b border-slate-700/50 px-4 py-3 flex items-center justify-between flex-shrink-0 shadow-lg">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center flex-shrink-0 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-white font-bold text-lg hidden sm:block">Professional Mockup Editor</h1>
                <p class="text-gray-400 text-xs">Design your perfect product</p>
            </div>
        </div>

        <button id="downloadBtn" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-lg flex items-center gap-2 hover:shadow-xl">
            Export Design
        </button>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex gap-4 p-4 overflow-hidden">

        <!-- Canvas Area -->
        <div class="flex-1 flex flex-col gap-4 min-w-0">
            <div class="flex-1 flex items-center justify-center">
                <div class="relative canvas-container w-full h-full">
                    <canvas id="canvas" width="300" height="400"></canvas>
                </div>
            </div>

            <div class="bg-slate-800/60 backdrop-blur border border-slate-700/50 rounded-lg px-3 py-2 text-xs text-gray-400 flex justify-between items-center">
                <span>Canvas: <span class="text-indigo-400 font-mono">300 × 400</span></span>
                <span id="selectedInfo">No object selected</span>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="w-80 flex flex-col gap-4 flex-shrink-0 overflow-y-auto hidden lg:flex">
            <div class="bg-slate-800/60 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-4 py-3 border-b border-slate-700/50">
                    <h3 class="text-white font-semibold text-sm">Operations</h3>
                </div>
                <div class="p-4 space-y-2">
                    <button id="centerBtn" class="tool-btn w-full py-2 px-3 rounded-lg text-sm font-medium text-gray-300">
                        Center on Canvas
                    </button>
                    <button id="bringFrontBtn" class="tool-btn w-full py-2 px-3 rounded-lg text-sm font-medium text-gray-300">
                        Bring to Front
                    </button>
                    <button id="deleteBtn" class="tool-btn w-full py-2 px-3 rounded-lg text-sm font-medium text-red-400 hover:bg-red-900/30">
                        Delete Object
                    </button>
                    <button id="resetBtn" class="tool-btn w-full py-2 px-3 rounded-lg text-sm font-medium text-gray-300">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Tabs -->
    <div class="bg-slate-800 border-t border-slate-700/50 flex-shrink-0 shadow-lg">
        <div class="grid grid-cols-4 gap-0 px-2">
            <button class="tab-btn tab-active py-3 px-2 text-xs font-medium flex flex-col items-center gap-1.5 text-gray-200" data-tab="upload">
                Image
            </button>
            <button class="tab-btn py-3 px-2 text-xs font-medium flex flex-col items-center gap-1.5 text-gray-400 hover:text-gray-200" data-tab="text">
                Text
            </button>
            <button class="tab-btn py-3 px-2 text-xs font-medium flex flex-col items-center gap-1.5 text-gray-400 hover:text-gray-200" data-tab="tools">
                Tools
            </button>
            <button class="tab-btn py-3 px-2 text-xs font-medium flex flex-col items-center gap-1.5 text-gray-400 hover:text-gray-200" data-tab="layers">
                Layers
            </button>
        </div>
    </div>

    <!-- Tab Content Panel -->
    <div class="bg-slate-800/95 backdrop-blur border-t border-slate-700/50 flex-shrink-0" style="max-height: 150px; overflow-y: auto;">

        <!-- Upload Tab -->
        <div id="upload-tab" class="tab-content p-4">
            <label for="uploadInput" class="block cursor-pointer group">
                <div class="border-2 border-dashed border-slate-600 rounded-lg p-6 text-center hover:border-indigo-500 transition-all bg-slate-700/30 group-hover:bg-slate-700/50">
                    <p class="text-sm font-semibold text-gray-200 group-hover:text-white">Upload Design Image</p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 10MB</p>
                </div>
                <input type="file" id="uploadInput" accept="image/*" class="hidden">
            </label>
        </div>

        <!-- Text Tab -->
        <div id="text-tab" class="tab-content hidden p-4 space-y-3">
            <button id="addTextBtn" class="btn-primary w-full text-white py-2 rounded-lg text-sm font-semibold">
                Add Text Layer
            </button>

            <div class="space-y-2">
                <label class="text-xs text-gray-300">Font Size</label>
                <input type="range" id="fontSize" min="12" max="120" value="40" class="w-full">
            </div>

            <div class="space-y-2">
                <label class="text-xs text-gray-300">Text Color</label>
                <input type="color" id="textColor" value="#000000" class="w-12 h-10 rounded">
            </div>
        </div>

        <!-- Tools Tab -->
        <div id="tools-tab" class="tab-content hidden p-4">
            <p class="text-gray-300 text-xs">Use right sidebar buttons (desktop).</p>
        </div>

        <!-- Layers Tab -->
        <div id="layers-tab" class="tab-content hidden p-4">
            <p class="text-gray-400 text-xs">Layers panel optional</p>
        </div>
    </div>
</div>


<script>
/****************************************************
 * CONFIG (Laravel)
 ****************************************************/
const CONFIG = {
    BASE_IMAGE_URL: "{{ asset('uploads/product_variations/' . $image->image) }}",
    MASK: @json($maskData ?? [])
};

console.log("CONFIG.BASE_IMAGE_URL:", CONFIG.BASE_IMAGE_URL);
console.log("CONFIG.MASK:", CONFIG.MASK);

const MASK_TRANSPARENT = (CONFIG.MASK && (
    CONFIG.MASK.transparent === true ||
    CONFIG.MASK.transparent === 'true' ||
    CONFIG.MASK.transparent === 1 ||
    CONFIG.MASK.transparent === '1'
)) ? true : false;

/****************************************************
 * DOM ELEMENTS
 ****************************************************/
const uploadInput = document.getElementById("uploadInput");
const downloadBtn = document.getElementById("downloadBtn");
const addTextBtn = document.getElementById("addTextBtn");
const fontSize = document.getElementById("fontSize");
const textColor = document.getElementById("textColor");

const centerBtn = document.getElementById("centerBtn");
const bringFrontBtn = document.getElementById("bringFrontBtn");
const deleteBtn = document.getElementById("deleteBtn");
const resetBtn = document.getElementById("resetBtn");
const selectedInfo = document.getElementById("selectedInfo");

/****************************************************
 * CANVAS SETUP
 ****************************************************/
const canvas = new fabric.Canvas("canvas", {
    preserveObjectStacking: true,
    selection: true,
    perPixelTargetFind: false,
    targetFindTolerance: 10
});

// Mobile touch fix
canvas.upperCanvasEl.style.touchAction = "none";

const CANVAS_SIZE = {
    width: canvas.getWidth(),
    height: canvas.getHeight()
};

let baseImage = null;
let userImage = null;

let mask = null;
let maskOverlay = null;

/****************************************************
 * HELPERS
 ****************************************************/
function getMaskBounds(maskObj) {
    const rect = maskObj.getBoundingRect(true, true);
    return {
        left: rect.left,
        top: rect.top,
        width: rect.width,
        height: rect.height
    };
}

function createClipFromMask(maskObj) {
    if (!maskObj) return null;

    if (maskObj instanceof fabric.Rect) {
        return new fabric.Rect({
            left: maskObj.left,
            top: maskObj.top,
            width: maskObj.width,
            height: maskObj.height,
            rx: maskObj.rx || 0,
            ry: maskObj.ry || 0,
            absolutePositioned: true
        });
    }

    if (maskObj instanceof fabric.Polygon) {
        const pts = (maskObj.points || []).map(p => ({ x: p.x, y: p.y }));
        return new fabric.Polygon(pts, {
            left: maskObj.left || 0,
            top: maskObj.top || 0,
            absolutePositioned: true
        });
    }

    return null;
}

/****************************************************
 * MASK SETUP (RECT + POLYGON)
 ****************************************************/
function setupMask() {
    if (!CONFIG.MASK || !CONFIG.MASK.type) {
        alert("Mask not found! Please configure mask in admin first.");
        return;
    }

    const sourceW = CONFIG.MASK.canvas?.width || 300;
    const sourceH = CONFIG.MASK.canvas?.height || 400;

    const scaleX = CANVAS_SIZE.width / sourceW;
    const scaleY = CANVAS_SIZE.height / sourceH;

    if (CONFIG.MASK.type === "rect") {
        const x = (CONFIG.MASK.x || 0) * scaleX;
        const y = (CONFIG.MASK.y || 0) * scaleY;
        const w = (CONFIG.MASK.width || 0) * scaleX;
        const h = (CONFIG.MASK.height || 0) * scaleY;
        const r = (CONFIG.MASK.radius || 0) * Math.min(scaleX, scaleY);

        mask = new fabric.Rect({
            left: x, top: y, width: w, height: h,
            rx: r, ry: r,
            absolutePositioned: true,
            selectable: false,
            evented: false,
            fill: "transparent"
        });

        maskOverlay = new fabric.Rect({
            left: x, top: y, width: w, height: h,
            rx: r, ry: r,
            fill: "rgba(255,107,53,0.25)",
            stroke: "#ff6b35",
            strokeWidth: 2,
            strokeDashArray: [6,6],
            selectable: false,
            evented: false,
            excludeFromExport: true
        });
    }

    if (CONFIG.MASK.type === "polygon") {
        const scaledPoints = CONFIG.MASK.points.map(p => ({
            x: (p.x || 0) * scaleX,
            y: (p.y || 0) * scaleY
        }));

        mask = new fabric.Polygon(scaledPoints, {
            left: 0,
            top: 0,
            absolutePositioned: true,
            selectable: false,
            evented: false,
            fill: "transparent"
        });

        maskOverlay = new fabric.Polygon(scaledPoints, {
            left: 0,
            top: 0,
            fill: "rgba(255,107,53,0.25)",
            stroke: "#ff6b35",
            strokeWidth: 2,
            strokeDashArray: [6,6],
            selectable: false,
            evented: false,
            excludeFromExport: true
        });
    }

    // IMPORTANT: overlay should not block selection
    maskOverlay.set({
        selectable: false,
        evented: false,
        hasBorders: false,
        hasControls: false,
        perPixelTargetFind: false
    });

    canvas.add(maskOverlay);
    canvas.bringToFront(maskOverlay);
    canvas.renderAll();
}

/****************************************************
 * LOAD BASE IMAGE
 ****************************************************/
function loadBaseImage(url) {
    fabric.Image.fromURL(url, (img) => {
        if (!img) return;

        const scale = Math.min(
            CANVAS_SIZE.width / img.width,
            CANVAS_SIZE.height / img.height
        );

        img.set({
            left: CANVAS_SIZE.width / 2,
            top: CANVAS_SIZE.height / 2,
            originX: "center",
            originY: "center",
            scaleX: scale,
            scaleY: scale,
            selectable: false,
            evented: false
        });

        baseImage = img;
        canvas.add(baseImage);

        if (MASK_TRANSPARENT) {
            canvas.bringToFront(baseImage);
        } else {
            canvas.sendToBack(baseImage);
        }

        if (maskOverlay) canvas.bringToFront(maskOverlay);
        canvas.renderAll();
    }, { crossOrigin: "anonymous" });
}

/****************************************************
 * UPLOAD IMAGE INSIDE MASK (RESIZE WORKING)
 ****************************************************/
uploadInput.addEventListener("change", (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (ev) => {
        fabric.Image.fromURL(ev.target.result, (img) => {
            if (userImage) canvas.remove(userImage);

            const bounds = getMaskBounds(mask);

            const scale = Math.min(
                (bounds.width / img.width) * 0.9,
                (bounds.height / img.height) * 0.9
            );

            img.set({
                left: bounds.left + bounds.width / 2,
                top: bounds.top + bounds.height / 2,
                originX: "center",
                originY: "center",
                scaleX: scale,
                scaleY: scale,

                selectable: true,
                evented: true,
                hasControls: true,
                hasBorders: true,
                lockUniScaling: false,

                cornerStyle: "circle",
                cornerSize: 12,
                transparentCorners: false,
                borderColor: "#667eea",
                cornerColor: "#667eea",
                padding: 6,

                clipPath: createClipFromMask(mask)
            });

            userImage = img;
            canvas.add(userImage);
            canvas.setActiveObject(userImage);

            if (maskOverlay) canvas.bringToFront(maskOverlay);
            if (baseImage && MASK_TRANSPARENT) canvas.bringToFront(baseImage);

            canvas.renderAll();
        });
    };
    reader.readAsDataURL(file);
});

/****************************************************
 * TEXT INSIDE MASK
 ****************************************************/
addTextBtn.addEventListener("click", () => {
    const bounds = getMaskBounds(mask);

    const t = new fabric.IText("Your Text", {
        left: bounds.left + bounds.width / 2,
        top: bounds.top + bounds.height / 2,
        originX: "center",
        originY: "center",
        fontSize: 40,
        fill: "#000000",
        clipPath: createClipFromMask(mask),
        selectable: true
    });

    canvas.add(t);
    canvas.setActiveObject(t);
    canvas.renderAll();
});

fontSize.addEventListener("input", () => {
    const obj = canvas.getActiveObject();
    if (obj && obj.type === "i-text") {
        obj.set("fontSize", parseInt(fontSize.value));
        canvas.renderAll();
    }
});

textColor.addEventListener("input", () => {
    const obj = canvas.getActiveObject();
    if (obj && obj.type === "i-text") {
        obj.set("fill", textColor.value);
        canvas.renderAll();
    }
});

/****************************************************
 * OPERATIONS
 ****************************************************/
centerBtn.addEventListener("click", () => {
    const obj = canvas.getActiveObject();
    if (!obj || obj === baseImage || obj === maskOverlay) return;

    obj.set({
        left: CANVAS_SIZE.width / 2,
        top: CANVAS_SIZE.height / 2,
        originX: "center",
        originY: "center"
    });
    obj.setCoords();
    canvas.renderAll();
});

bringFrontBtn.addEventListener("click", () => {
    const obj = canvas.getActiveObject();
    if (!obj || obj === baseImage || obj === maskOverlay) return;

    canvas.bringToFront(obj);
    if (maskOverlay) canvas.bringToFront(maskOverlay);
    if (baseImage && MASK_TRANSPARENT) canvas.bringToFront(baseImage);
    canvas.renderAll();
});

deleteBtn.addEventListener("click", () => {
    const obj = canvas.getActiveObject();
    if (!obj || obj === baseImage || obj === maskOverlay) return;

    canvas.remove(obj);
    canvas.discardActiveObject();
    canvas.renderAll();
});

resetBtn.addEventListener("click", () => {
    if (!confirm("Clear all items?")) return;

    canvas.getObjects().forEach(o => {
        if (o !== baseImage && o !== maskOverlay) canvas.remove(o);
    });

    userImage = null;
    uploadInput.value = "";
    canvas.renderAll();
});

/****************************************************
 * EXPORT
 ****************************************************/
downloadBtn.addEventListener("click", () => {
    canvas.discardActiveObject();
    canvas.renderAll();

    const link = document.createElement("a");
    link.download = "mockup-" + Date.now() + ".png";
    link.href = canvas.toDataURL({ format: "png", quality: 1, multiplier: 2 });
    link.click();
});

/****************************************************
 * TAB SWITCH
 ****************************************************/
document.querySelectorAll(".tab-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("tab-active"));
        this.classList.add("tab-active");

        document.querySelectorAll(".tab-content").forEach(c => c.classList.add("hidden"));
        document.getElementById(this.dataset.tab + "-tab").classList.remove("hidden");
    });
});

/****************************************************
 * SELECTION INFO
 ****************************************************/
canvas.on("selection:created", (e) => {
    selectedInfo.textContent = e.selected?.[0] ? ("Selected: " + e.selected[0].type) : "No object selected";
});
canvas.on("selection:updated", (e) => {
    selectedInfo.textContent = e.selected?.[0] ? ("Selected: " + e.selected[0].type) : "No object selected";
});
canvas.on("selection:cleared", () => {
    selectedInfo.textContent = "No object selected";
});

/****************************************************
 * INIT
 ****************************************************/
setupMask();
loadBaseImage(CONFIG.BASE_IMAGE_URL);
</script>

</body>
</html>
