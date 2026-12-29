<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mockup Design Editor</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap">
    <style>
        :root {
            --bg: #f6f2ec;
            --bg-deep: #efe7de;
            --card: #ffffff;
            --ink: #1a1a1a;
            --muted: #6f6a63;
            --line: #e5ddd3;
            --accent: #2e8a88;
            --accent-soft: rgba(46, 138, 136, 0.16);
            --pill: #f2ebe3;
            --shadow: 0 14px 30px rgba(22, 20, 18, 0.08);
            --shadow-soft: 0 8px 18px rgba(22, 20, 18, 0.06);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background: #0f0f0f;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow: hidden; /* Prevent body scroll, handle inside containers */
            color: #fff;
            height: 100vh;
        }

        .editor-container {
            display: flex;
            height: 100vh;
            flex-direction: column;
            padding-bottom: 60px; /* Added padding to prevent content being hidden behind fixed footer */
        }

        /* Canvas Area - Fixed (Non-scrollable) */
        .canvas-area {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1a1a1a;
            padding: 12px;
            position: relative;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .canvas-wrapper {
            position: relative;
            background: #2a2a2a;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        #canvas {
            display: block;
        }



        /* Floating Toolbar (Compact) - Moved to Top */
        .canvas-toolbar {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(46, 138, 136, 0.95); /* Changed to #2e8a88 */
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); /* White border */
            border-radius: 10px;
            padding: 3px;
            display: flex;
            gap: 3px;
            box-shadow: 0 8px 32px rgba(46, 138, 136, 0.3); /* Updated shadow */
        }

        .canvas-tool-btn {
            width: 28px;
            height: 28px;
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.9); /* White text */
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .canvas-tool-btn:active { transform: scale(0.9); }
        .canvas-tool-btn.active, .canvas-tool-btn:hover {
            background: rgba(255, 255, 255, 0.2); /* White hover background */
            color: #ffffff; /* Pure white on hover */
        }

        /* Controls Area - Scrollable */
        .controls-wrapper {
            flex: 1; /* Take remaining space */
            display: flex;
            flex-direction: column;
            background: #0f0f0f;
            overflow-y: auto; /* Enable scrolling here */
            position: relative;
            padding-bottom: 60px; /* Added padding to prevent content being hidden behind fixed footer */
        }

        /* Compact Tabs - Left Sidebar (Original Position) */
        .control-tabs {
            display: flex;
            flex-direction: column;
            background: transparent;
            border: none;
            position: fixed;
            left: 12px;
            top: 80px;
            z-index: 50;
            padding: 0;
            gap: 6px;
            width: 44px;
        }

        .tab-btn {
            width: 44px;
            height: 44px;
            padding: 0;
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(46, 138, 136, 0.4); /* Changed to #2e8a88 */
            cursor: pointer;
            font-size: 8px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1px;
            border-radius: 6px;
            position: relative;
        }

        .tab-btn i { font-size: 12px; }

        .tab-btn[data-tab="adjust"],
        .tab-btn[data-tab="layers"] {
            display: none;
        }

        .tab-btn.active {
            color: #fff;
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%); /* Updated gradient */
            border-color: rgba(46, 138, 136, 0.8); /* Updated border */
            box-shadow: 0 4px 12px rgba(46, 138, 136, 0.3); /* Updated shadow */
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            background: transparent;
            border-radius: 0;
        }

        .tab-content-area {
            padding: 8px;
        }

        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.2s ease; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(400px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Compact Sections */
        .section {
            background: #1a1a1a;
            border-radius: 8px;
            padding: 8px;
            margin-bottom: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .section-title {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Compact Buttons */
        .btn-primary {
            width: 100%;
            padding: 8px 10px;
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%); /* Changed to #2e8a88 gradient */
            border: none;
            color: white;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            box-shadow: 0 4px 12px rgba(46, 138, 136, 0.3); /* Changed shadow */
            margin-bottom: 5px;
        }

        .btn-primary:active { transform: scale(0.98); }

        .btn-secondary {
            width: 100%;
            padding: 6px 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.9);
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-bottom: 5px;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        /* Compact Button Groups */
        .btn-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px;
            margin-bottom: 6px;
        }

        .btn-group-3 { grid-template-columns: repeat(3, 1fr); }

        .btn-icon {
            padding: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            font-size: 14px;
        }

        .btn-icon span {
            font-size: 8px;
            font-weight: 600;
        }

        .btn-icon.active {
            background: rgba(99, 102, 241, 0.2);
            border-color: #6366f1;
            color: #6366f1;
        }

        .btn-icon:active { transform: scale(0.95); }

        /* Compact Upload Area */
        .upload-area {
            position: relative;
            padding: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 2px dashed rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 8px;
        }

        .upload-area:hover { border-color: #6366f1; background: rgba(99, 102, 241, 0.05); }
        .upload-area input {
            position: absolute; opacity: 0; width: 100%; height: 100%; top: 0; left: 0; cursor: pointer;
        }

        .upload-icon {
            width: 28px; height: 28px;
            margin: 0 auto 3px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: #6366f1;
        }

        .upload-text { font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.9); }
        .upload-subtext { font-size: 9px; color: rgba(255, 255, 255, 0.5); }

        /* Controls & Sliders */
        .control-group { margin-bottom: 8px; }
        .control-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;
        }
        .control-label { font-size: 9px; font-weight: 700; color: rgba(255, 255, 255, 0.7); text-transform: uppercase; }
        .control-value {
            font-size: 10px; font-weight: 700; color: #6366f1;
            background: rgba(99, 102, 241, 0.1); padding: 1px 5px; border-radius: 3px;
        }

        .range-slider { width: 100%; height: 28px; display: flex; align-items: center; }
        .form-range {
            width: 100%; height: 4px; background: rgba(255, 255, 255, 0.1);
            border-radius: 2px; outline: none; -webkit-appearance: none; cursor: pointer;
        }
        .form-range::-webkit-slider-thumb {
            -webkit-appearance: none; width: 16px; height: 16px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: 2px solid #1a1a1a; border-radius: 50%; cursor: pointer;
        }

        /* Color Picker */
        .color-picker-wrapper { display: flex; gap: 6px; align-items: center; }
        .color-picker-input {
            flex: 1; height: 36px; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px;
            position: relative; overflow: hidden;
        }
        .color-picker-input input[type="color"] {
            position: absolute; width: 100%; height: 100%; border: none; cursor: pointer;
        }
        .color-presets { display: grid; grid-template-columns: repeat(6, 1fr); gap: 3px; }
        .color-preset {
            width: 100%; aspect-ratio: 1; border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.1); cursor: pointer;
        }
        .color-preset.active { border-color: #6366f1; }

        /* Select Box Styling */
        #imageSelector {
            background: #1a1a1a !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            padding: 8px !important;
            border-radius: 6px !important;
        }

        #imageSelector option {
            background: #2a2a2a !important;
            color: white !important;
            padding: 8px !important;
        }

        #imageSelector option:hover {
            background: #6366f1 !important;
            color: white !important;
        }

        #imageSelector option:checked {
            background: linear-gradient(#6366f1, #6366f1) !important;
            background-color: #6366f1 !important;
            color: white !important;
        }

        /* Info Box */
        .info-box {
            background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 8px; padding: 8px; display: flex; gap: 8px; margin-bottom: 10px;
        }
        .info-box-icon {
            width: 24px; height: 24px; background: rgba(245, 158, 11, 0.2);
            border-radius: 6px; display: flex; align-items: center; justify-content: center;
            color: #f59e0b; font-size: 12px; flex-shrink: 0;
        }
        .info-box-title { font-size: 11px; font-weight: 700; color: #f59e0b; margin-bottom: 1px; }
        .info-box-text { font-size: 9px; color: rgba(245, 158, 11, 0.8); line-height: 1.3; }

        /* Property Card */
        .property-card {
            background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 8px; padding: 10px;
        }
        .property-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .property-row:last-child { border-bottom: none; }
        .property-label { font-size: 10px; color: rgba(255, 255, 255, 0.6); }
        .property-value { font-size: 11px; color: rgba(255, 255, 255, 0.9); font-weight: 700; }

        /* Mobile App Style Two-Column Layout for Text Tab */
        .text-tab-layout {
            display: flex;
            gap: 8px;
            height: 100%;
        }

        .text-left-panel, .text-right-panel {
            flex: 1;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            padding: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .text-panel-header {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .text-panel-header i {
            font-size: 12px;
            color: #2e8a88; /* Changed to #2e8a88 */
        }

        /* Compact Controls for Mobile Style */
        .compact-control-group {
            margin-bottom: 8px;
        }

        .compact-control-label {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 4px;
            display: block;
        }

        .compact-font-select {
            width: 100%;
            background: #1a1a1a;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 4px;
            padding: 6px;
            font-size: 10px;
        }

        .compact-range-slider {
            width: 100%;
            margin: 4px 0;
        }

        .compact-color-picker {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        .compact-color-input {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .compact-color-presets {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .compact-color-preset {
            width: 20px;
            height: 20px;
            border-radius: 3px;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.2s;
        }

        .compact-color-preset:hover {
            transform: scale(1.1);
            border-color: #2e8a88; /* Changed to #2e8a88 */
        }

        .compact-style-buttons {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
        }

        .compact-style-btn {
            flex: 1;
            padding: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }

        .compact-style-btn:hover,
        .compact-style-btn.active {
            background: rgba(46, 138, 136, 0.2); /* Changed to #2e8a88 */
            border-color: #2e8a88; /* Changed to #2e8a88 */
            color: #2e8a88; /* Changed to #2e8a88 */
        }

        .compact-align-buttons {
            display: flex;
            gap: 2px;
        }

        .compact-align-btn {
            flex: 1;
            padding: 4px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .compact-align-btn:hover,
        .compact-align-btn.active {
            background: rgba(46, 138, 136, 0.2); /* Changed to #2e8a88 */
            border-color: #2e8a88; /* Changed to #2e8a88 */
            color: #2e8a88; /* Changed to #2e8a88 */
        }

        /* Variant Categories */
        .variant-category {
            margin-bottom: 12px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }

        .variant-header {
            padding: 10px 12px;
            background: rgba(46, 138, 136, 0.1);
            border-bottom: 1px solid rgba(46, 138, 136, 0.2);
            cursor: pointer;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            transition: all 0.2s;
            min-height: 44px;
        }

        .variant-header:hover {
            background: rgba(46, 138, 136, 0.15);
        }

        .variant-title {
            font-size: 11px;
            font-weight: 700;
            color: #2e8a88;
            display: flex;
            align-items: flex-start;
            gap: 6px;
            flex: 1;
        }

        .variant-title i {
            margin-top: 2px;
            flex-shrink: 0;
        }

        .variant-count {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.1);
            padding: 2px 6px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .variant-toggle {
            font-size: 10px;
            color: #2e8a88;
            transition: transform 0.2s;
            margin-top: 2px;
        }

        .variant-category.collapsed .variant-toggle {
            transform: rotate(0deg);
        }

        .variant-category.collapsed .variant-toggle i {
            transform: rotate(0deg);
        }

        .variant-images {
            padding: 8px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 6px;
            transition: all 0.3s ease;
        }

        .variant-category.collapsed .variant-images {
            display: none;
        }

        /* Image Thumbnails Grid */
        .image-thumbnails-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)); /* Reduced from 80px */
            gap: 6px; /* Reduced from 8px */
            padding: 6px 0; /* Reduced from 8px */
        }

        .image-thumbnail {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px; /* Reduced from 8px */
            padding: 4px; /* Reduced from 6px */
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .image-thumbnail:hover {
            border-color: rgba(46, 138, 136, 0.5); /* Changed to #2e8a88 */
            background: rgba(46, 138, 136, 0.1); /* Changed to #2e8a88 */
        }

        .image-thumbnail.active {
            border-color: #2e8a88; /* Changed to #2e8a88 */
            background: rgba(46, 138, 136, 0.2); /* Changed to #2e8a88 */
            box-shadow: 0 0 12px rgba(46, 138, 136, 0.3); /* Changed to #2e8a88 */
        }

        .image-thumbnail img {
            width: 100%;
            height: 45px; /* Reduced from 60px */
            object-fit: contain; /* Changed from cover to contain */
            border-radius: 3px; /* Reduced from 4px */
            margin-bottom: 3px; /* Reduced from 4px */
            background: rgba(255, 255, 255, 0.02); /* Added subtle background */
        }

        .thumbnail-label {
            font-size: 8px; /* Reduced from 9px */
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
            line-height: 1.2; /* Added for better text spacing */
        }

        .image-thumbnail.active .thumbnail-label {
            color: #2e8a88; /* Changed to #2e8a88 */
        }

        /* Variant Size Management Styles */
        .variant-size-manager {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 8px;
        }

        .variant-size-item {
            padding: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .variant-size-item:last-child {
            border-bottom: none;
        }

        .variant-size-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .variant-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select-all-sizes {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
        }

        .select-all-checkbox {
            width: 12px;
            height: 12px;
            accent-color: #2e8a88;
            cursor: pointer;
        }

        .select-all-checkbox:indeterminate {
            accent-color: #f59e0b;
        }

        .variant-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .variant-color-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }

        .variant-name {
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
        }

        .variant-toggle-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #2e8a88;
            cursor: pointer;
        }

        .size-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 6px;
            margin-top: 6px;
            transition: all 0.3s ease;
        }

        .variant-size-item.disabled .size-options {
            opacity: 0.3;
            pointer-events: none;
        }

        .size-option {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            transition: all 0.2s;
        }

        .size-option:hover {
            background: rgba(46, 138, 136, 0.1);
            border-color: rgba(46, 138, 136, 0.3);
        }

        .size-option.selected {
            background: rgba(46, 138, 136, 0.2);
            border-color: #2e8a88;
        }

        .size-checkbox {
            width: 14px;
            height: 14px;
            accent-color: #2e8a88;
            cursor: pointer;
        }

        .size-label {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            flex: 1;
        }

        .size-option.selected .size-label {
            color: #2e8a88;
        }

        .quantity-input {
            width: 40px;
            height: 24px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            color: white;
            text-align: center;
            font-size: 10px;
            font-weight: 600;
        }

        .quantity-input:focus {
            outline: none;
            border-color: #2e8a88;
            background: rgba(46, 138, 136, 0.1);
        }

        .selected-variants-summary {
            background: rgba(46, 138, 136, 0.1);
            border: 1px solid rgba(46, 138, 136, 0.3);
            border-radius: 8px;
            padding: 8px;
            margin-top: 8px;
        }

        .summary-header {
            font-size: 10px;
            font-weight: 700;
            color: #2e8a88;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .summary-item {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2px;
            display: flex;
            justify-content: space-between;
        }

        .summary-total {
            font-size: 10px;
            font-weight: 700;
            color: #2e8a88;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid rgba(46, 138, 136, 0.3);
            display: flex;
            justify-content: space-between;
        }
        .empty-state { text-align: center; padding: 30px 10px; }
        .empty-state-icon {
            width: 48px; height: 48px; margin: 0 auto 8px;
            background: rgba(255, 255, 255, 0.05); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: rgba(255, 255, 255, 0.3);
        }
        .empty-state-title { font-size: 13px; font-weight: 700; color: rgba(255, 255, 255, 0.7); }
        .empty-state-text { font-size: 10px; color: rgba(255, 255, 255, 0.4); }

        /* Footer */
        .editor-footer {
            background: #1a1a1a;
            border-top: 1px solid rgba(46, 138, 136, 0.1);
            padding: 8px 12px;
            display: flex;
            gap: 6px;
            position: fixed; /* Changed from sticky to fixed */
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000; /* Increased z-index to ensure it's always on top */
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.3); /* Added shadow for better visibility */
        }

        .footer-btn {
            flex: 1; 
            padding: 8px; /* Reduced from 10px */
            border-radius: 6px; /* Reduced from 8px */
            border: none;
            font-size: 11px; /* Reduced from 12px */
            font-weight: 700; 
            cursor: pointer;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 4px; /* Reduced from 6px */
            transition: all 0.2s;
        }
        .footer-btn-primary {
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%); /* Changed to #2e8a88 */
            color: white;
            box-shadow: 0 3px 8px rgba(46, 138, 136, 0.3); /* Reduced shadow and updated color */
        }
        .footer-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(46, 138, 136, 0.4);
        }
        .footer-btn-secondary {
            background: rgba(255, 255, 255, 0.05); 
            border: 1px solid rgba(255, 255, 255, 0.2); /* Increased border opacity */
            color: rgba(255, 255, 255, 0.9); /* Increased text opacity */
        }
        .footer-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(46, 138, 136, 0.5); /* Added teal hover border */
            color: #2e8a88; /* Teal text on hover */
        }

        /* Loader Styles */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .loader-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .loader-container {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        .spinner {
            width: 48px;
            height: 48px;
            margin: 0 auto 15px;
            border: 4px solid rgba(99, 102, 241, 0.2);
            border-top-color: #6366f1;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loader-text {
            font-size: 14px;
            color: white;
            font-weight: 600;
        }

        /* Desktop */
        @media (min-width: 769px) {
            body { background: #1a1a1a; }
            .editor-container { flex-direction: row; }
            .canvas-area {
                flex: 1; border-right: 1px solid rgba(255, 255, 255, 0.05);
                height: 100vh;
            }
            .controls-wrapper {
                width: 320px; flex: 0 0 320px; border-left: 1px solid rgba(255, 255, 255, 0.05);
                height: 100vh;
            }
            .control-tabs { display: none; }
            .tab-content { display: block; margin-bottom: 20px; }
            .section { margin-bottom: 12px; }
            .tab-content-area { padding: 16px; }
        }
        /* ===== Visual Refresh Overrides ===== */
        body {
            background:
                radial-gradient(120% 120% at 10% 0%, rgba(255, 255, 255, 0.8) 0%, rgba(246, 242, 236, 0.8) 48%, rgba(239, 231, 222, 0.9) 100%),
                linear-gradient(180deg, #f8f5f0 0%, #efe7de 100%);
            font-family: "Manrope", "Segoe UI", sans-serif;
            overflow: auto;
            color: var(--ink);
            min-height: 100vh;
        }

        .editor-container {
            min-height: 100vh;
            height: auto;
            padding: 12px 12px 96px;
            max-width: 720px;
            margin: 0 auto;
            gap: 12px;
        }

        .canvas-area {
            background: var(--card);
            padding: 16px 12px 22px;
            border-radius: 18px;
            box-shadow: var(--shadow);
            border: 1px solid var(--line);
        }

        .canvas-wrapper {
            background: #f5f5f5;
            box-shadow: var(--shadow-soft);
            border-radius: 16px;
            border: 1px solid var(--line);
        }

        .canvas-toolbar {
            top: 14px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 4px;
            gap: 4px;
            box-shadow: var(--shadow-soft);
        }

        .canvas-tool-btn { color: var(--ink); }
        .canvas-tool-btn.active, .canvas-tool-btn:hover {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .controls-wrapper {
            background: transparent;
            overflow: visible;
            gap: 10px;
        }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .control-tabs {
            flex-direction: row;
            background: var(--card);
            border: 1px solid var(--line);
            position: static;
            padding: 6px;
            gap: 6px;
            border-radius: 14px;
            box-shadow: var(--shadow-soft);
            width: auto;
            left: auto;
        }

        .tab-btn {
            width: auto;
            min-width: 72px;
            height: 36px;
            padding: 8px 12px;
            background: var(--pill);
            border: 1px solid transparent;
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
            flex-direction: row;
            gap: 6px;
            border-radius: 999px;
            letter-spacing: 0.2px;
        }

        .tab-btn.active {
            color: #fff;
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%);
            border-color: rgba(224, 107, 60, 0.6);
            box-shadow: 0 6px 14px rgba(224, 107, 60, 0.25);
        }

        .section {
            background: var(--card);
            border-radius: 16px;
            padding: 14px;
            border: 1px solid var(--line);
            box-shadow: var(--shadow-soft);
        }

        .section-title {
            font-size: 11px;
            color: var(--ink);
        }

        .btn-primary {
            padding: 10px 12px;
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%);
            border-radius: 10px;
            box-shadow: 0 6px 14px rgba(224, 107, 60, 0.25);
        }

        .btn-secondary {
            background: var(--pill);
            border: 1px solid var(--line);
            color: var(--muted);
            border-radius: 10px;
        }

        .upload-area {
            background: #fcfaf7;
            border: 2px dashed rgba(224, 107, 60, 0.25);
            border-radius: 12px;
        }

        .upload-area:hover {
            border-color: #2e8a88;
            background: rgba(224, 107, 60, 0.08);
        }

        .upload-icon {
            background: rgba(224, 107, 60, 0.12);
            color: #2e8a88;
        }

        .control-label { color: var(--muted); }
        .control-value {
            color: #2e8a88;
            background: rgba(224, 107, 60, 0.12);
            border-radius: 6px;
        }

        .form-range::-webkit-slider-thumb {
            background: linear-gradient(135deg, #2e8a88, #3a9d9b);
            border: 2px solid #fff;
        }

        #imageSelector {
            background: #fff !important;
            border: 1px solid var(--line) !important;
            color: var(--ink) !important;
            border-radius: 10px !important;
        }

        #imageSelector option {
            background: #fff !important;
            color: var(--ink) !important;
        }

        #imageSelector option:hover {
            background: rgba(224, 107, 60, 0.12) !important;
            color: var(--ink) !important;
        }

        #imageSelector option:checked {
            background: linear-gradient(#2e8a88, #2e8a88) !important;
            background-color: #2e8a88 !important;
            color: white !important;
        }

        .info-box {
            background: #fff7ed;
            border: 1px solid rgba(224, 107, 60, 0.25);
            border-radius: 12px;
        }

        .property-card {
            background: #fffaf5;
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .property-row { border-bottom: 1px dashed rgba(26, 26, 26, 0.08); }
        .property-label { color: var(--muted); }
        .property-value { color: var(--ink); }

        .text-left-panel, .text-right-panel {
            background: #fffaf5;
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .text-panel-header {
            color: var(--ink);
            border-bottom: 1px solid var(--line);
        }

        .text-panel-header i { color: var(--accent); }

        .compact-font-select {
            background: #fff;
            border: 1px solid var(--line);
            color: var(--ink);
            border-radius: 8px;
        }

        .compact-color-preset:hover { border-color: var(--accent); }
        .compact-style-btn:hover, .compact-style-btn.active,
        .compact-align-btn:hover, .compact-align-btn.active {
            background: rgba(224, 107, 60, 0.16);
            border-color: #2e8a88;
            color: #2e8a88;
        }

        .variant-category {
            background: var(--card);
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .variant-header {
            background: #fff8f2;
            border-bottom: 1px solid rgba(224, 107, 60, 0.2);
        }

        .variant-title, .variant-toggle { color: var(--accent); }
        .variant-count { color: var(--muted); background: var(--pill); }

        .image-thumbnail {
            background: #fffaf5;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 6px;
        }

        .image-thumbnail:hover {
            border-color: rgba(224, 107, 60, 0.5);
            background: rgba(224, 107, 60, 0.08);
        }

        .image-thumbnail.active {
            border-color: #2e8a88;
            background: rgba(224, 107, 60, 0.18);
            box-shadow: 0 0 12px rgba(224, 107, 60, 0.25);
        }

        .image-thumbnail img { background: #fff; }
        .image-thumbnail.active .thumbnail-label { color: var(--accent); }

        .variant-size-manager {
            background: #fffaf5;
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .variant-help {
            font-size: 11px;
            color: var(--muted);
            margin: 6px 0 10px;
            line-height: 1.4;
        }

        .variant-steps {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .variant-step {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 700;
            color: var(--accent);
            background: var(--pill);
            border: 1px solid var(--line);
            padding: 4px 8px;
            border-radius: 999px;
        }

        .variant-size-item { border-bottom: 1px solid rgba(26, 26, 26, 0.06); }
        .variant-color-dot { border: 2px solid rgba(26, 26, 26, 0.15); }
        .variant-name { color: var(--ink); }
        .variant-toggle-checkbox, .size-checkbox { accent-color: #2e8a88; }

        .variant-controls label {
            font-size: 10px;
            color: var(--muted);
            font-weight: 600;
        }

        .variant-size-header { cursor: pointer; }
        .variant-size-header .variant-controls { cursor: default; }
        .variant-color-dot { box-shadow: 0 0 0 3px rgba(46, 138, 136, 0.08); }
        .variant-size-header {
            background: #fff8f2;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 8px 10px;
        }

        .size-option {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .size-option {
            border-radius: 999px;
            padding: 6px 10px;
            gap: 6px;
        }

        .size-checkbox {
            display: none;
        }

        .size-label {
            font-size: 11px;
            font-weight: 700;
        }

        .quantity-input {
            width: 36px;
            height: 22px;
            padding: 0;
            display: inline-flex;
            text-align: center;
        }

        .qty-stepper {
            display: none;
            align-items: center;
            gap: 4px;
        }

        .qty-btn {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--accent);
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .size-option.selected .qty-stepper {
            display: inline-flex;
        }

        .variant-color-dot {
            width: 22px;
            height: 22px;
        }

        .size-option:hover {
            background: rgba(224, 107, 60, 0.08);
            border-color: rgba(224, 107, 60, 0.3);
        }

        .size-option.selected {
            background: rgba(224, 107, 60, 0.18);
            border-color: #2e8a88;
        }

        .size-label { color: var(--muted); }
        .size-option.selected .size-label { color: var(--accent); }

        .qty-label {
            font-size: 9px;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .quantity-input {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
        }

        .quantity-input:focus {
            border-color: #2e8a88;
            background: rgba(224, 107, 60, 0.08);
        }

        .selected-variants-summary {
            background: rgba(224, 107, 60, 0.1);
            border: 1px solid rgba(224, 107, 60, 0.3);
            border-radius: 12px;
        }

        .summary-header, .summary-total { color: #2e8a88; }
        .summary-item { color: var(--muted); }
        .summary-total { border-top: 1px solid rgba(224, 107, 60, 0.3); }

        .empty-state-icon {
            background: rgba(224, 107, 60, 0.12);
            color: #2e8a88;
        }

        .empty-state-title { color: var(--ink); }
        .empty-state-text { color: var(--muted); }

        .editor-footer {
            background: #fff;
            border-top: 1px solid var(--line);
            box-shadow: 0 -6px 18px rgba(22, 20, 18, 0.08);
        }

        .footer-btn-primary {
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%);
            box-shadow: 0 3px 10px rgba(224, 107, 60, 0.3);
        }

        .footer-btn-primary:hover {
            box-shadow: 0 6px 14px rgba(224, 107, 60, 0.35);
        }

        .footer-btn-secondary {
            background: var(--pill);
            border: 1px solid var(--line);
            color: var(--muted);
        }

        .footer-btn-secondary:hover {
            background: rgba(224, 107, 60, 0.12);
            border-color: rgba(224, 107, 60, 0.5);
            color: #2e8a88;
        }

        .loader-container {
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .spinner {
            border: 4px solid rgba(224, 107, 60, 0.2);
            border-top-color: #2e8a88;
        }

        .loader-text { color: var(--ink); }

        /* Alert Modal */
        .alert-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 15, 15, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
            z-index: 10000;
            backdrop-filter: blur(6px);
        }

        .alert-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .alert-modal-card {
            width: min(360px, 92vw);
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 16px;
            transform: translateY(6px);
            transition: transform 0.2s ease;
        }

        .alert-modal.show .alert-modal-card {
            transform: translateY(0);
        }

        .alert-modal-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .alert-modal-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(224, 107, 60, 0.12);
            color: #2e8a88;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .alert-modal-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--ink);
        }

        .alert-modal-body {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .alert-modal-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .alert-modal-btn {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: var(--pill);
            color: var(--muted);
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .alert-modal-btn.primary {
            background: linear-gradient(135deg, #2e8a88 0%, #3a9d9b 100%);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 6px 14px rgba(224, 107, 60, 0.2);
        }

        .alert-modal-btn:hover {
            transform: translateY(-1px);
        }

        @media (min-width: 769px) {
            .editor-container { max-width: 980px; flex-direction: column; }
            .canvas-area { padding: 20px; height: auto; }
            .controls-wrapper { width: auto; flex: initial; height: auto; }
            .control-tabs { display: flex; }
            .tab-content-area { padding: 10px 4px; }
        }
    </style>
</head>
<body>

<div class="editor-container">

    <!-- Loader Overlay -->
    <div class="loader-overlay" id="loaderOverlay">
        <div class="loader-container">
            <div class="spinner"></div>
            <div class="loader-text">Saving Design...</div>
        </div>
    </div>

    <!-- Alert Modal -->
    <div class="alert-modal" id="alertModal" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="alert-modal-card" role="document">
            <div class="alert-modal-header">
                <div class="alert-modal-icon"><i class="fas fa-exclamation-circle"></i></div>
                <div class="alert-modal-title" id="alertModalTitle">Attention</div>
            </div>
            <div class="alert-modal-body" id="alertModalMessage"></div>
            <div class="alert-modal-actions">
                <button type="button" class="alert-modal-btn primary" id="alertModalOkBtn">OK</button>
            </div>
        </div>
    </div>

    <div class="canvas-area">
        <div class="canvas-wrapper">
            <canvas id="canvas" width="300" height="400"></canvas>
        </div>

        <div class="canvas-toolbar">
            <button class="canvas-tool-btn" id="undoBtn" title="Undo">
                <i class="fas fa-undo"></i>
            </button>
            <button class="canvas-tool-btn" id="fitBtn" title="Fit to Screen">
                <i class="fas fa-compress"></i>
            </button>
            <button class="canvas-tool-btn" id="centerObjBtn" title="Center Object">
                <i class="fas fa-crosshairs"></i>
            </button>
            <button class="canvas-tool-btn" id="duplicateBtn" title="Duplicate">
                <i class="fas fa-copy"></i>
            </button>
            <button class="canvas-tool-btn" id="deleteObjBtn" title="Delete">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <div class="section-title">
                <i class="fas fa-print"></i> Printable Areas
            </div>
        </div>
        <div id="imageSelectorContainer"></div>
    </div>

    <div class="controls-wrapper">
        <div class="control-tabs">
            <button class="tab-btn active" data-tab="images" @if(isset($product) && (int)$product->category_id === 1) style="display: none;" @endif>
                <i class="fas fa-images"></i>
                <span>Images</span>
            </button>
            <button class="tab-btn" data-tab="design">
                <i class="fas fa-upload"></i>
                <span>Design</span>
            </button>
            <button class="tab-btn" data-tab="text">
                <i class="fas fa-font"></i>
                <span>Text</span>
            </button>
            <button class="tab-btn" data-tab="adjust">
                <i class="fas fa-sliders-h"></i>
                <span>Adjust</span>
            </button>
            <button class="tab-btn" data-tab="layers">
                <i class="fas fa-layer-group"></i>
                <span>Layers</span>
            </button>
        </div>

        <div class="tab-content-area">
            <div class="tab-content active" data-tab-content="images">
                <div class="section" id="variantSizeSection" @if(isset($product) && (int)$product->category_id === 1) style="display: none;" @endif>
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-ruler-combined"></i> Variant & Size Selection
                        </div>
                    </div>

                    <select id="imageSelector" class="form-control mb-2" style="display: none;">
                        @if(isset($allImages) && !empty($allImages))
                            @foreach($allImages as $idx => $img)
                                <option value="{{ $idx }}" data-variation="{{ $img['variation_id'] }}" data-image="{{ $img['image_id'] }}" {{ $idx == 0 ? 'selected' : '' }}>
                                    {{ $img['color'] }} - Image {{ $idx + 1 }}
                                </option>
                            @endforeach
                        @endif
                    </select>

                    <div class="variant-help">
                        Tap the color chip to enable a variant, then choose sizes and set quantities.
                        <div class="variant-steps">
                            <span class="variant-step"><i class="fas fa-toggle-on"></i> Enable Variant</span>
                            <span class="variant-step"><i class="fas fa-check"></i> Choose Sizes</span>
                            <span class="variant-step"><i class="fas fa-hashtag"></i> Add Qty</span>
                        </div>
                    </div>
                    
                    <div id="variantSizeManager">
                        <!-- This will be populated by JavaScript -->
                    </div>
                    
                    <div class="btn-group" style="margin-top: 8px;">
                        <button class="btn-secondary" id="selectAllVariantsBtn">
                            <i class="fas fa-check-double"></i> Select All
                        </button>
                        <button class="btn-secondary" id="clearVariantsBtn">
                            <i class="fas fa-times"></i> Clear All
                        </button>
                    </div>
                </div>
            </div>

            <div class="tab-content" data-tab-content="design">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Design
                        </div>
                    </div>

                    <button class="btn-primary" id="uploadImageBtn">
                        <i class="fas fa-image"></i>
                        Upload Design
                    </button>
                    <input type="file" id="uploadImage" accept="image/*" style="display: none;">
                </div>
            </div>

            <div class="tab-content" data-tab-content="text">
                <div class="text-tab-layout">
                    <!-- Left Panel - Add Text -->
                    <div class="text-left-panel">
                        <div class="text-panel-header">
                            <i class="fas fa-plus-circle"></i>
                            Add Text
                        </div>
                        
                        <button class="btn-primary" id="addTextBtn" style="width: 100%; padding: 8px; font-size: 11px;">
                            <i class="fas fa-plus"></i> Add Text Layer
                        </button>

                        <div id="noTextSelection" class="empty-state" style="margin-top: 12px; padding: 12px;">
                            <div class="empty-state-icon"><i class="fas fa-font"></i></div>
                            <div class="empty-state-title">No Text Selected</div>
                        </div>
                    </div>

                    <!-- Right Panel - Text Controls -->
                    <div class="text-right-panel">
                        <div class="text-panel-header">
                            <i class="fas fa-edit"></i>
                            Text Controls
                        </div>

                        <div id="textControls" style="display: none;">
                            <!-- Font Family -->
                            <div class="compact-control-group">
                                <label class="compact-control-label">Font Family</label>
                                <select id="fontFamily" class="compact-font-select">
                                    <option value="Arial" style="background: #1a1a1a; color: white;">Arial</option>
                                    <option value="Helvetica" style="background: #1a1a1a; color: white;">Helvetica</option>
                                    <option value="Times New Roman" style="background: #1a1a1a; color: white;">Times New Roman</option>
                                    <option value="Georgia" style="background: #1a1a1a; color: white;">Georgia</option>
                                    <option value="Verdana" style="background: #1a1a1a; color: white;">Verdana</option>
                                    <option value="Courier New" style="background: #1a1a1a; color: white;">Courier New</option>
                                    <option value="Impact" style="background: #1a1a1a; color: white;">Impact</option>
                                    <option value="Comic Sans MS" style="background: #1a1a1a; color: white;">Comic Sans MS</option>
                                    <option value="Trebuchet MS" style="background: #1a1a1a; color: white;">Trebuchet MS</option>
                                    <option value="Lucida Console" style="background: #1a1a1a; color: white;">Lucida Console</option>
                                    <option value="Palatino" style="background: #1a1a1a; color: white;">Palatino</option>
                                    <option value="Garamond" style="background: #1a1a1a; color: white;">Garamond</option>
                                </select>
                            </div>

                            <!-- Font Size -->
                            <div class="compact-control-group">
                                <label class="compact-control-label">Size: <span id="fontSizeDisplay">32</span>px</label>
                                <input type="range" id="fontSize" min="12" max="120" value="32" class="compact-range-slider">
                            </div>

                            <!-- Text Color -->
                            <div class="compact-control-group">
                                <label class="compact-control-label">Color</label>
                                <div class="compact-color-picker">
                                    <input type="color" id="textColor" value="#000000" class="compact-color-input">
                                    <div class="compact-color-presets">
                                        <div class="compact-color-preset" style="background: #000000;" data-color="#000000"></div>
                                        <div class="compact-color-preset" style="background: #ffffff; border-color: #333;" data-color="#ffffff"></div>
                                        <div class="compact-color-preset" style="background: #ef4444;" data-color="#ef4444"></div>
                                        <div class="compact-color-preset" style="background: #3b82f6;" data-color="#3b82f6"></div>
                                        <div class="compact-color-preset" style="background: #10b981;" data-color="#10b981"></div>
                                        <div class="compact-color-preset" style="background: #f59e0b;" data-color="#f59e0b"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Text Style -->
                            <div class="compact-control-group">
                                <label class="compact-control-label">Style</label>
                                <div class="compact-style-buttons">
                                    <button class="compact-style-btn" id="boldBtn">
                                        <i class="fas fa-bold"></i> <span>B</span>
                                    </button>
                                    <button class="compact-style-btn" id="italicBtn">
                                        <i class="fas fa-italic"></i> <span>I</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Text Alignment -->
                            <div class="compact-control-group">
                                <label class="compact-control-label">Alignment</label>
                                <div class="compact-align-buttons">
                                    <button class="compact-align-btn" id="alignLeftBtn">
                                        <i class="fas fa-align-left"></i>
                                    </button>
                                    <button class="compact-align-btn" id="alignCenterBtn">
                                        <i class="fas fa-align-center"></i>
                                    </button>
                                    <button class="compact-align-btn" id="alignRightBtn">
                                        <i class="fas fa-align-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" data-tab-content="adjust">
                <div id="adjustControls" style="display: none;">
                    <div class="section">
                        <div class="control-group">
                            <div class="control-header">
                                <span class="control-label">Opacity</span>
                                <span class="control-value"><span id="opacityDisplay">100</span>%</span>
                            </div>
                            <div class="range-slider">
                                <input type="range" id="opacity" min="0" max="1" step="0.01" value="1" class="form-range">
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-header">
                            <div class="section-title"><i class="fas fa-expand-arrows-alt"></i> Transform</div>
                        </div>
                        <div class="control-group">
                            <div class="control-header">
                                <span class="control-label">Scale</span>
                                <span class="control-value"><span id="scaleDisplay">100</span>%</span>
                            </div>
                            <div class="range-slider">
                                <input type="range" id="scale" min="10" max="200" value="100" class="form-range">
                            </div>
                        </div>
                        <div class="control-group">
                            <div class="control-header">
                                <span class="control-label">Rotation</span>
                                <span class="control-value"><span id="rotateDisplay">0</span>°</span>
                            </div>
                            <div class="range-slider">
                                <input type="range" id="rotate" min="0" max="360" value="0" class="form-range">
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-header">
                            <div class="section-title"><i class="fas fa-tools"></i> Actions</div>
                        </div>
                        <button class="btn-secondary" id="bringFrontBtn">
                            <i class="fas fa-layer-group"></i> Bring to Front
                        </button>
                        <button class="btn-secondary" id="sendBackBtn">
                            <i class="fas fa-layer-group"></i> Send to Back
                        </button>
                        <button class="btn-secondary btn-danger" id="deleteBtn">
                            <i class="fas fa-trash-alt"></i> Delete Object
                        </button>
                    </div>
                </div>

                <div id="noAdjustSelection" class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-sliders-h"></i></div>
                    <div class="empty-state-title">No Object Selected</div>
                </div>
            </div>

            <div class="tab-content" data-tab-content="layers">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-info-circle"></i> Properties
                        </div>
                    </div>
                    <div id="properties" style="display: none;">
                        <div class="property-card" id="propertiesContent"></div>
                    </div>
                    <div id="noLayerSelection" class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-layer-group"></i></div>
                        <div class="empty-state-title">No Object Selected</div>
                    </div>
                </div>
            </div>

            <div style="height: 20px;"></div>
        </div>

        <div class="editor-footer">
            <button class="footer-btn footer-btn-secondary" id="resetBtn">
                <i class="fas fa-redo"></i> Clear
            </button>
            <button class="footer-btn footer-btn-primary" id="saveDesignBtn">
                <i class="fas fa-save"></i> Save Design
            </button>
        </div>
    </div>
</div>

<script>
// ==================== INITIALIZATION ====================
const CONFIG = {
    BASE_IMAGE_URL: '{{ $image->image ? asset("uploads/product_variations/" . $image->image) : "" }}',
    MASK: @json($maskData ?? []),
    ALL_IMAGES: @json($allImages ?? []),
    PRODUCT_ID: {{ isset($product->id) ? $product->id : 0 }},
    CATEGORY_ID: {{ isset($product->category_id) ? (int)$product->category_id : 0 }},
    USER_ID: (() => {
        // Try to get userId from query parameter first (for mobile)
        const urlParams = new URLSearchParams(window.location.search);
        const queryUserId = urlParams.get('userId');
        if (queryUserId) return parseInt(queryUserId, 10);

        // Fall back to blade variable (for desktop)
        return {{ isset($userId) ? $userId : 0 }};
    })(),
    CSRF_TOKEN: '{{ csrf_token() }}',
    SAVE_URL: '{{ url("/save-mockup-design") }}',
    REDIRECT_URL: '{{ url("/product-management") }}'
};

const CANVAS_SIZE = { width: 300, height: 400 };

let canvas;
let baseImage = null;
let maskOverlay = null;
let maskShape = null;
let selectedObject = null;
let isTransparent = false;
let designStorage = {};
let currentImageIndex = 0;
let uploadedDesignImage = {};

// Handle data passed from React Native WebView
window.initializeFromWebView = function(data) {
    if (data.allImages && data.allImages.length > 0) CONFIG.ALL_IMAGES = data.allImages;
    if (data.productId) CONFIG.PRODUCT_ID = data.productId;
    if (data.baseImageUrl) CONFIG.BASE_IMAGE_URL = data.baseImageUrl;
    if (data.maskData) CONFIG.MASK = data.maskData;
    if (data.categoryId !== undefined && data.categoryId !== null) {
        CONFIG.CATEGORY_ID = parseInt(data.categoryId, 10) || 0;
    }

    console.log('WebView data initialized:', CONFIG);
    console.log('Images available:', CONFIG.ALL_IMAGES.length);
    setupImageSelector();
    setupVariantSizeManager(); // Add variant size management
    applyCategoryDefaults();
    loadBaseImage();
    setupMask();
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('===== MOCKUP EDITOR INITIALIZATION =====');
    console.log('CONFIG.PRODUCT_ID:', CONFIG.PRODUCT_ID);
    console.log('CONFIG.USER_ID:', CONFIG.USER_ID);
    console.log('CONFIG.BASE_IMAGE_URL:', CONFIG.BASE_IMAGE_URL);
    console.log('CONFIG.ALL_IMAGES:', CONFIG.ALL_IMAGES);
    console.log('CONFIG.MASK:', CONFIG.MASK);
    console.log('==========================================');

    initCanvas();
    setupTabs();
    attachEventListeners();

    // Setup everything after a short delay
    setTimeout(() => {
        console.log('Setting up - Images available:', CONFIG.ALL_IMAGES ? CONFIG.ALL_IMAGES.length : 0);
        setupImageSelector();
        setupVariantSizeManager(); // Add variant size management
        applyCategoryDefaults();
        setupMask();
        loadBaseImage();

        // Initialize design storage for the current image
        setTimeout(() => {
            saveCurrentDesign();
        }, 500);
    }, 100);
});

// ==================== IMAGE SELECTOR ====================
function setupImageSelector() {
    console.log('setupImageSelector called. Images:', CONFIG.ALL_IMAGES, 'Length:', CONFIG.ALL_IMAGES ? CONFIG.ALL_IMAGES.length : 0);

    if (!CONFIG.ALL_IMAGES || CONFIG.ALL_IMAGES.length === 0) {
        console.warn('No images available in CONFIG');
        $('#imageSelectorContainer').html('<p style="color: #888; font-size: 12px;">No images available</p>');
        return;
    }

    // Group images by variant/color
    const groupedImages = {};
    CONFIG.ALL_IMAGES.forEach((img, idx) => {
        const variantKey = img.color || `Variant ${img.variation_id || idx + 1}`;
        if (!groupedImages[variantKey]) {
            groupedImages[variantKey] = {
                color: img.color,
                color_hex: img.color_hex,
                sizes: img.sizes || [],
                sizes_text: img.sizes_text || '',
                images: []
            };
        }
        groupedImages[variantKey].images.push({...img, originalIndex: idx});
    });

    // Create variant categories HTML
    let categoriesHtml = '<div class="variant-categories">';
    
    Object.keys(groupedImages).forEach((variantName, categoryIndex) => {
        const variantData = groupedImages[variantName];
        const images = variantData.images;
        const isFirstCategory = categoryIndex === 0;
        const collapsedClass = isFirstCategory ? '' : 'collapsed';
        
        categoriesHtml += `
            <div class="variant-category ${collapsedClass}" data-variant="${variantName}">
                <div class="variant-header" onclick="toggleVariantCategory('${variantName}')">
                    <div class="variant-title">
                        <i class="fas fa-palette"></i>
                        <div>
                            <div style="font-weight: 700; margin-bottom: 2px;">${variantName}</div>
                            ${variantData.sizes_text ? `<div style="font-size: 9px; color: rgba(255, 255, 255, 0.6); font-weight: 400;">Sizes: ${variantData.sizes_text}</div>` : ''}
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 8px; margin-top: 2px;">
                        <div class="variant-count">${images.length} image${images.length > 1 ? 's' : ''}</div>
                        <div class="variant-toggle">
                            <i class="fas ${isFirstCategory ? 'fa-chevron-down' : 'fa-chevron-right'}"></i>
                        </div>
                    </div>
                </div>
                <div class="variant-images">
        `;
        
        // Add images for this variant
        images.forEach((img, imgIndex) => {
            const isActive = (categoryIndex === 0 && imgIndex === 0) ? 'active' : '';
            categoriesHtml += `
                <div class="image-thumbnail ${isActive}" 
                     data-index="${img.originalIndex}" 
                     data-variation="${img.variation_id || ''}" 
                     data-image="${img.image_id || ''}"
                     onclick="selectImage(${img.originalIndex})">
                    <img src="${img.image_url}" alt="${img.color || `Image ${img.originalIndex + 1}`}">
                    <div class="thumbnail-label">Image ${imgIndex + 1}</div>
                </div>
            `;
        });
        
        categoriesHtml += `
                </div>
            </div>
        `;
    });
    
    categoriesHtml += '</div>';
    
    $('#imageSelectorContainer').html(categoriesHtml);

    // Hide the select element since we're using variant categories now
    $('#imageSelector').hide();

    console.log('Variant categories setup complete. Categories:', Object.keys(groupedImages).length);
}

// ==================== VARIANT SIZE MANAGEMENT ====================
let selectedVariants = {}; // Store selected variants and their sizes with quantities

function shouldHideVariantSizeSection() {
    return parseInt(CONFIG.CATEGORY_ID, 10) === 1;
}

function updateVariantSectionVisibility() {
    const section = document.getElementById('variantSizeSection');
    if (!section) return;
    section.style.display = shouldHideVariantSizeSection() ? 'none' : '';
}

function applyDefaultVariantSelection() {
    if (!shouldHideVariantSizeSection()) return;

    clearAllVariants();

    const firstVariantItem = $('#variantSizeManager .variant-size-item').first();
    if (!firstVariantItem.length) return;

    const variantName = firstVariantItem.data('variant');
    const variantId = firstVariantItem.data('variant-id');
    if (!variantName || !variantId) return;

    const firstSizeOption = firstVariantItem.find('.size-option').first();
    if (!firstSizeOption.length) return;

    const size = firstSizeOption.data('size');
    const sizeId = firstSizeOption.data('size-id');
    if (!size || !sizeId) return;

    const sizeCheckbox = $(`#${sizeId}_checkbox`);
    if (sizeCheckbox.length) {
        sizeCheckbox.prop('checked', true);
    }

    toggleSize(variantName, variantId, size, sizeId);

    const qtyInput = $(`#${sizeId}_quantity`);
    if (qtyInput.length) {
        qtyInput.val(1);
        updateQuantity(variantName, variantId, size, sizeId);
    }
}

function applyCategoryDefaults() {
    updateVariantSectionVisibility();
    applyDefaultVariantSelection();
}

function setupVariantSizeManager() {
    console.log('Setting up variant size manager');
    
    if (!CONFIG.ALL_IMAGES || CONFIG.ALL_IMAGES.length === 0) {
        $('#variantSizeManager').html('<p style="color: #888; font-size: 12px;">No variants available</p>');
        return;
    }

    // Group images by variant/color
    const groupedVariants = {};
    CONFIG.ALL_IMAGES.forEach((img, idx) => {
        const variantKey = img.color || `Variant ${img.variation_id || idx + 1}`;
        if (!groupedVariants[variantKey]) {
            groupedVariants[variantKey] = {
                color: img.color,
                color_hex: img.color_hex,
                sizes: img.sizes || [],
                sizes_text: img.sizes_text || '',
                variation_id: img.variation_id,
                images: []
            };
        }
        groupedVariants[variantKey].images.push({...img, originalIndex: idx});
    });

    let variantHtml = '<div class="variant-size-manager">';
    
    Object.keys(groupedVariants).forEach((variantName) => {
        const variantData = groupedVariants[variantName];
        const variantId = `variant_${variantData.variation_id || variantName.replace(/\s+/g, '_')}`;
        
        variantHtml += `
            <div class="variant-size-item" data-variant="${variantName}" data-variant-id="${variantId}">
                <div class="variant-size-header">
                    <div class="variant-info">
                        <div class="variant-color-dot" style="background-color: ${variantData.color_hex || '#ccc'}"></div>
                        <div class="variant-name">${variantName}</div>
                    </div>
                    <div class="variant-controls">
                        <div class="select-all-sizes">
                            <input type="checkbox" class="select-all-checkbox" id="${variantId}_selectall" 
                                   onchange="selectAllSizesForVariant('${variantName}', '${variantId}')">
                            <label for="${variantId}_selectall">Select all sizes</label>
                        </div>
                        <div class="select-all-sizes">
                            <input type="checkbox" class="variant-toggle-checkbox" id="${variantId}_toggle" 
                                   onchange="toggleVariant('${variantName}', '${variantId}')">
                            <label for="${variantId}_toggle">Enable</label>
                        </div>
                    </div>
                </div>
        `;
        
        if (variantData.sizes && variantData.sizes.length > 0) {
            variantHtml += '<div class="size-options">';
            
            variantData.sizes.forEach((size) => {
                const sizeId = `${variantId}_${size.replace(/\s+/g, '_')}`;
                variantHtml += `
                    <div class="size-option" data-size="${size}" data-size-id="${sizeId}">
                        <input type="checkbox" class="size-checkbox" id="${sizeId}_checkbox" 
                               onchange="toggleSize('${variantName}', '${variantId}', '${size}', '${sizeId}')">
                        <label class="size-label" for="${sizeId}_checkbox">${size}</label>
                        <span class="qty-label">Qty</span>
                        <div class="qty-stepper">
                            <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease quantity">-</button>
                            <input type="number" class="quantity-input" id="${sizeId}_quantity" 
                                   min="1" max="999" value="1" 
                                   onchange="updateQuantity('${variantName}', '${variantId}', '${size}', '${sizeId}')">
                            <button type="button" class="qty-btn" data-action="increase" aria-label="Increase quantity">+</button>
                        </div>
                    </div>
                `;
            });
            
            variantHtml += '</div>';
        } else {
            variantHtml += `
                <div class="size-options">
                    <div class="size-option" data-size="One Size" data-size-id="${variantId}_onesize">
                        <input type="checkbox" class="size-checkbox" id="${variantId}_onesize_checkbox" 
                               onchange="toggleSize('${variantName}', '${variantId}', 'One Size', '${variantId}_onesize')">
                        <label class="size-label" for="${variantId}_onesize_checkbox">One Size</label>
                        <span class="qty-label">Qty</span>
                        <div class="qty-stepper">
                            <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease quantity">-</button>
                            <input type="number" class="quantity-input" id="${variantId}_onesize_quantity" 
                                   min="1" max="999" value="1" 
                                   onchange="updateQuantity('${variantName}', '${variantId}', 'One Size', '${variantId}_onesize')">
                            <button type="button" class="qty-btn" data-action="increase" aria-label="Increase quantity">+</button>
                        </div>
                    </div>
                </div>
            `;
        }
        
        variantHtml += '</div>';
    });
    
    variantHtml += '</div>';
    
    // Add summary section
    variantHtml += `
        <div class="selected-variants-summary" id="variantsSummary" style="display: none;">
            <div class="summary-header">
                <i class="fas fa-shopping-cart"></i> Selected Items
            </div>
            <div id="summaryContent"></div>
        </div>
    `;
    
    $('#variantSizeManager').html(variantHtml);
    updateVariantsSummary();
}

function toggleVariant(variantName, variantId) {
    const isChecked = $(`#${variantId}_toggle`).is(':checked');
    const variantItem = $(`.variant-size-item[data-variant-id="${variantId}"]`);
    
    if (isChecked) {
        // Enable variant
        variantItem.removeClass('disabled');
        if (!selectedVariants[variantName]) {
            selectedVariants[variantName] = {
                variantId: variantId,
                sizes: {}
            };
        }
    } else {
        // Disable variant
        variantItem.addClass('disabled');
        // Uncheck all sizes for this variant
        variantItem.find('.size-checkbox').prop('checked', false);
        variantItem.find('.size-option').removeClass('selected');
        // Uncheck select all checkbox
        $(`#${variantId}_selectall`).prop('checked', false);
        delete selectedVariants[variantName];
    }
    
    updateVariantsSummary();
}

function selectAllSizesForVariant(variantName, variantId) {
    const isChecked = $(`#${variantId}_selectall`).is(':checked');
    const variantItem = $(`.variant-size-item[data-variant-id="${variantId}"]`);
    
    // Ensure variant is enabled first
    if (!$(`#${variantId}_toggle`).is(':checked')) {
        $(`#${variantId}_toggle`).prop('checked', true);
        variantItem.removeClass('disabled');
        if (!selectedVariants[variantName]) {
            selectedVariants[variantName] = {
                variantId: variantId,
                sizes: {}
            };
        }
    }
    
    if (isChecked) {
        // Select all sizes for this variant
        variantItem.find('.size-checkbox').each(function() {
            const sizeCheckbox = $(this);
            const sizeOption = sizeCheckbox.closest('.size-option');
            const size = sizeOption.data('size');
            const sizeId = sizeOption.data('size-id');
            
            if (!sizeCheckbox.is(':checked')) {
                sizeCheckbox.prop('checked', true);
                sizeOption.addClass('selected');
                
                const quantity = parseInt($(`#${sizeId}_quantity`).val()) || 1;
                selectedVariants[variantName].sizes[size] = {
                    sizeId: sizeId,
                    quantity: quantity
                };
            }
        });
    } else {
        // Deselect all sizes for this variant
        variantItem.find('.size-checkbox').each(function() {
            const sizeCheckbox = $(this);
            const sizeOption = sizeCheckbox.closest('.size-option');
            const size = sizeOption.data('size');
            
            sizeCheckbox.prop('checked', false);
            sizeOption.removeClass('selected');
            
            if (selectedVariants[variantName] && selectedVariants[variantName].sizes[size]) {
                delete selectedVariants[variantName].sizes[size];
            }
        });
        
        // If no sizes selected, remove variant
        if (selectedVariants[variantName] && Object.keys(selectedVariants[variantName].sizes).length === 0) {
            delete selectedVariants[variantName];
            $(`#${variantId}_toggle`).prop('checked', false);
            variantItem.addClass('disabled');
        }
    }
    
    updateVariantsSummary();
}

function toggleSize(variantName, variantId, size, sizeId) {
    const isChecked = $(`#${sizeId}_checkbox`).is(':checked');
    const sizeOption = $(`.size-option[data-size-id="${sizeId}"]`);
    
    // Ensure variant is selected
    if (!selectedVariants[variantName]) {
        selectedVariants[variantName] = {
            variantId: variantId,
            sizes: {}
        };
        $(`#${variantId}_toggle`).prop('checked', true);
        $(`.variant-size-item[data-variant-id="${variantId}"]`).removeClass('disabled');
    }
    
    if (isChecked) {
        // Select size
        sizeOption.addClass('selected');
        const quantity = parseInt($(`#${sizeId}_quantity`).val()) || 1;
        selectedVariants[variantName].sizes[size] = {
            sizeId: sizeId,
            quantity: quantity
        };
    } else {
        // Deselect size
        sizeOption.removeClass('selected');
        delete selectedVariants[variantName].sizes[size];
        
        // If no sizes selected for this variant, deselect variant
        if (Object.keys(selectedVariants[variantName].sizes).length === 0) {
            delete selectedVariants[variantName];
            $(`#${variantId}_toggle`).prop('checked', false);
            $(`.variant-size-item[data-variant-id="${variantId}"]`).addClass('disabled');
        }
    }
    
    // Update "Select All" checkbox state for this variant
    updateSelectAllCheckboxState(variantId);
    updateVariantsSummary();
}

function updateSelectAllCheckboxState(variantId) {
    const variantItem = $(`.variant-size-item[data-variant-id="${variantId}"]`);
    const totalSizes = variantItem.find('.size-checkbox').length;
    const checkedSizes = variantItem.find('.size-checkbox:checked').length;
    const selectAllCheckbox = $(`#${variantId}_selectall`);
    
    if (checkedSizes === 0) {
        // No sizes selected
        selectAllCheckbox.prop('checked', false);
        selectAllCheckbox.prop('indeterminate', false);
    } else if (checkedSizes === totalSizes) {
        // All sizes selected
        selectAllCheckbox.prop('checked', true);
        selectAllCheckbox.prop('indeterminate', false);
    } else {
        // Some sizes selected (indeterminate state)
        selectAllCheckbox.prop('checked', false);
        selectAllCheckbox.prop('indeterminate', true);
    }
}

function updateQuantity(variantName, variantId, size, sizeId) {
    const quantity = parseInt($(`#${sizeId}_quantity`).val()) || 1;
    
    if (selectedVariants[variantName] && selectedVariants[variantName].sizes[size]) {
        selectedVariants[variantName].sizes[size].quantity = quantity;
        updateVariantsSummary();
    }
}

function updateVariantsSummary() {
    const summaryDiv = $('#variantsSummary');
    const summaryContent = $('#summaryContent');
    
    const selectedCount = Object.keys(selectedVariants).length;
    let totalItems = 0;
    let summaryHtml = '';
    
    if (selectedCount === 0) {
        summaryDiv.hide();
        return;
    }
    
    Object.keys(selectedVariants).forEach(variantName => {
        const variant = selectedVariants[variantName];
        const sizesCount = Object.keys(variant.sizes).length;
        
        if (sizesCount > 0) {
            summaryHtml += `<div class="summary-item"><strong>${variantName}:</strong></div>`;
            
            Object.keys(variant.sizes).forEach(size => {
                const sizeData = variant.sizes[size];
                totalItems += sizeData.quantity;
                summaryHtml += `
                    <div class="summary-item">
                        <span>  ${size}</span>
                        <span>Qty: ${sizeData.quantity}</span>
                    </div>
                `;
            });
        }
    });
    
    summaryHtml += `
        <div class="summary-total">
            <span>Total Items:</span>
            <span>${totalItems}</span>
        </div>
    `;
    
    summaryContent.html(summaryHtml);
    summaryDiv.show();
}

function selectAllVariants() {
    // Select all variants and their first size
    $('.variant-toggle-checkbox').each(function() {
        if (!$(this).is(':checked')) {
            $(this).prop('checked', true).trigger('change');
        }
    });
    
    // Select all sizes for each variant using the "Select All" checkboxes
    $('.select-all-checkbox').each(function() {
        if (!$(this).is(':checked')) {
            $(this).prop('checked', true).trigger('change');
        }
    });
}

function clearAllVariants() {
    // Uncheck all variants, sizes, and select-all checkboxes
    $('.variant-toggle-checkbox, .size-checkbox, .select-all-checkbox').prop('checked', false);
    $('.variant-size-item').addClass('disabled');
    $('.size-option').removeClass('selected');
    // Clear indeterminate states
    $('.select-all-checkbox').prop('indeterminate', false);
    selectedVariants = {};
    updateVariantsSummary();
}

function getTotalQuantity() {
    let total = 0;
    Object.keys(selectedVariants).forEach(variantName => {
        const variant = selectedVariants[variantName];
        Object.keys(variant.sizes).forEach(size => {
            total += variant.sizes[size].quantity;
        });
    });
    return total;
}

// Debug function to check selectedVariants
function debugSelectedVariants() {
    console.log('=== DEBUG SELECTED VARIANTS ===');
    console.log('selectedVariants object:', selectedVariants);
    console.log('Number of variants:', Object.keys(selectedVariants).length);
    console.log('Total quantity:', getTotalQuantity());
    
    Object.keys(selectedVariants).forEach(variantName => {
        const variant = selectedVariants[variantName];
        console.log(`Variant: ${variantName}`, variant);
        Object.keys(variant.sizes).forEach(size => {
            const sizeData = variant.sizes[size];
            console.log(`  Size: ${size}, Quantity: ${sizeData.quantity}`);
        });
    });
    console.log('=== END DEBUG ===');
}

function toggleVariantCategory(variantName) {
    const categoryElement = $(`.variant-category[data-variant="${variantName}"]`);
    const isCollapsed = categoryElement.hasClass('collapsed');
    
    if (isCollapsed) {
        categoryElement.removeClass('collapsed');
        categoryElement.find('.variant-toggle i').removeClass('fa-chevron-right').addClass('fa-chevron-down');
    } else {
        categoryElement.addClass('collapsed');
        categoryElement.find('.variant-toggle i').removeClass('fa-chevron-down').addClass('fa-chevron-right');
    }
    
    console.log(`Toggled variant category: ${variantName}, now ${isCollapsed ? 'expanded' : 'collapsed'}`);
}

function selectImage(selectedIndex) {
    console.log('Selected image index:', selectedIndex);

    if (CONFIG.ALL_IMAGES && CONFIG.ALL_IMAGES[selectedIndex]) {
        const selectedImage = CONFIG.ALL_IMAGES[selectedIndex];
        console.log('Switching to image:', selectedImage);

        // Update active thumbnail
        $('.image-thumbnail').removeClass('active');
        $(`.image-thumbnail[data-index="${selectedIndex}"]`).addClass('active');

        // Save current design before switching
        saveCurrentDesign();

        // Update current image index
        currentImageIndex = selectedIndex;

        // Update CONFIG with new image data
        CONFIG.BASE_IMAGE_URL = selectedImage.image_url;
        CONFIG.MASK = selectedImage.maskData;

        // Reload the base image and mask
        loadBaseImage();
        setupMask();

        // Load saved design for this image if it exists
        if (designStorage[selectedIndex]) {
            const savedDesign = designStorage[selectedIndex];
            // Load the saved canvas data
            try {
                const json = JSON.parse(savedDesign.objects);
                canvas.loadFromJSON(json, () => {
                    canvas.renderAll();
                    console.log('Loaded saved design for image:', selectedIndex);
                });
            } catch (e) {
                console.log('No previous design for this image');
            }
        } else {
            // Clear canvas for new image
            canvas.clear();
            canvas.renderAll();
        }
    }
}

function saveCurrentDesign() {
    if (currentImageIndex === undefined) return;

    // Save canvas as image data URL
    const canvasData = canvas.toDataURL({ format: 'png', quality: 1 });
    const imageIndex = currentImageIndex;

    designStorage[imageIndex] = {
        canvasData: canvasData,
        objects: JSON.stringify(canvas.toJSON()),
        timestamp: new Date().getTime()
    };

    console.log(`Design saved for image ${imageIndex}`);
}

function switchImage(imageData, imageIndex) {
    console.log('Switching to image:', imageIndex, imageData);

    // Save current design
    currentImageIndex = imageIndex;

    // Clear canvas objects except base image and mask overlay
    const objectsToRemove = canvas.getObjects().filter(o => o !== baseImage && o !== maskOverlay);
    objectsToRemove.forEach(o => canvas.remove(o));

    // Update CONFIG with new image data
    CONFIG.BASE_IMAGE_URL = imageData.image_url || imageData.image;
    CONFIG.MASK = imageData.maskData || CONFIG.MASK;

    console.log('Updated BASE_IMAGE_URL:', CONFIG.BASE_IMAGE_URL);
    console.log('Updated MASK:', CONFIG.MASK);

    // Remove old base image and mask
    if (baseImage) canvas.remove(baseImage);
    if (maskOverlay) canvas.remove(maskOverlay);

    // Reset variables
    baseImage = null;
    maskOverlay = null;
    maskShape = null;
    selectedObject = null;

    // Load new image and setup mask
    loadBaseImage();
    setupMask();

    // Restore previous design if it exists
    if (designStorage[imageIndex] && designStorage[imageIndex].objects) {
        setTimeout(() => {
            const savedDesign = designStorage[imageIndex];
            try {
                const parsedObjects = JSON.parse(savedDesign.objects);
                fabric.util.enlivenObjects(parsedObjects, (objects) => {
                    objects.forEach(obj => {
                        if (obj.type !== 'image') {
                            canvas.add(obj);
                        }
                    });
                    canvas.renderAll();
                    console.log(`Design restored for image ${imageIndex}`);
                });
            } catch (error) {
                console.error('Error restoring design:', error);
            }
        }, 500);
    }

    // Reset UI
    updateUIForSelection();
    canvas.renderAll();
}

// ==================== TAB SYSTEM ====================
function setupTabs() {
    $('.tab-btn').on('click', function() {
        const tab = $(this).data('tab');

        $('.tab-btn').removeClass('active');
        $(this).addClass('active');

        $('.tab-content').removeClass('active');
        $(`.tab-content[data-tab-content="${tab}"]`).addClass('active');
    });
}

// ==================== CANVAS SETUP ====================
function initCanvas() {
    canvas = new fabric.Canvas('canvas', {
        width: CANVAS_SIZE.width,
        height: CANVAS_SIZE.height,
        selection: true,
        preserveObjectStacking: true,
        backgroundColor: '#ffffff'
    });

    canvas.on('selection:created', onObjectSelected);
    canvas.on('selection:updated', onObjectSelected);
    canvas.on('selection:cleared', onObjectDeselected);
    canvas.on('object:modified', updateProperties);
}

// ==================== LOAD BASE IMAGE ====================
function loadBaseImage() {
    if (!CONFIG.BASE_IMAGE_URL) return;

    fabric.Image.fromURL(CONFIG.BASE_IMAGE_URL, (img) => {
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
            selectable: false,
            evented: false,
            hasControls: false,
            hasBorders: false
        });

        baseImage = img;
        canvas.add(img);
        canvas.sendToBack(img);
        canvas.renderAll();
    }, { crossOrigin: 'anonymous' });
}

// ==================== MASK SETUP ====================
function setupMask() {
    if (!CONFIG.MASK || !CONFIG.MASK.type) {
        console.warn('No mask configured');
        return;
    }

    const mask = CONFIG.MASK;
    isTransparent = mask.transparent === true || mask.transparent === 'true' || mask.transparent === 1 || mask.transparent === '1';
    const sourceWidth = mask.canvas?.width || 300;
    const sourceHeight = mask.canvas?.height || 400;

    const scaleX = CANVAS_SIZE.width / sourceWidth;
    const scaleY = CANVAS_SIZE.height / sourceHeight;

    if (mask.type === 'rect') {
        const x = (mask.x || 0) * scaleX;
        const y = (mask.y || 0) * scaleY;
        const w = (mask.width || 0) * scaleX;
        const h = (mask.height || 0) * scaleY;
        const r = (mask.radius || 0) * Math.min(scaleX, scaleY);

        maskShape = new fabric.Rect({
            left: x,
            top: y,
            width: w,
            height: h,
            rx: r,
            ry: r,
            fill: 'transparent',
            absolutePositioned: true
        });

        maskOverlay = new fabric.Rect({
            left: x,
            top: y,
            width: w,
            height: h,
            rx: r,
            ry: r,
            fill: 'transparent',
            stroke: 'transparent',
            strokeWidth: 0,
            selectable: false,
            evented: false
        });
    } else if (mask.type === 'polygon' && mask.points) {
        const scaledPoints = mask.points.map(p => ({
            x: (p.x || 0) * scaleX,
            y: (p.y || 0) * scaleY
        }));

        maskShape = new fabric.Polygon(scaledPoints, {
            fill: 'transparent',
            absolutePositioned: true
        });

        maskOverlay = new fabric.Polygon(scaledPoints, {
            fill: 'transparent',
            stroke: 'transparent',
            strokeWidth: 0,
            selectable: false,
            evented: false
        });
    }

    if (maskOverlay) {
        canvas.add(maskOverlay);
        canvas.bringToFront(maskOverlay);
    }

    canvas.renderAll();
}

function createClipMask() {
    if (!maskShape) return null;

    if (maskShape.type === 'rect') {
        return new fabric.Rect({
            left: maskShape.left,
            top: maskShape.top,
            width: maskShape.width,
            height: maskShape.height,
            rx: maskShape.rx,
            ry: maskShape.ry,
            absolutePositioned: true
        });
    } else if (maskShape.type === 'polygon') {
        const pts = maskShape.points.map(p => ({ x: p.x, y: p.y }));
        return new fabric.Polygon(pts, {
            left: maskShape.left || 0,
            top: maskShape.top || 0,
            absolutePositioned: true
        });
    }

    return null;
}

// ==================== OBJECT SELECTION ====================
function onObjectSelected(e) {
    selectedObject = e.selected[0];
    if (selectedObject === baseImage || selectedObject === maskOverlay) {
        selectedObject = null;
        return;
    }

    updateUIForSelection();
}

function onObjectDeselected() {
    selectedObject = null;
    updateUIForSelection();
}

function updateUIForSelection() {
    const hasSelection = !!selectedObject;
    const isText = selectedObject && (selectedObject.type === 'i-text' || selectedObject.type === 'text');

    // Update empty states
    $('#noTextSelection').toggle(!isText);
    $('#noAdjustSelection').toggle(!hasSelection);
    $('#noLayerSelection').toggle(!hasSelection);

    // Update control panels
    $('#textControls').toggle(isText);
    $('#adjustControls').toggle(hasSelection);
    $('#properties').toggle(hasSelection);

    // Update canvas toolbar
    $('.canvas-tool-btn').prop('disabled', !hasSelection);

    if (!selectedObject) return;

    updateProperties();
}

function updateProperties() {
    if (!selectedObject) return;

    const isText = selectedObject.type === 'i-text' || selectedObject.type === 'text';

    // Update text controls
    if (isText) {
        $('#fontFamily').val(selectedObject.fontFamily || 'Arial');
        $('#fontSize').val(selectedObject.fontSize);
        $('#fontSizeDisplay').text(selectedObject.fontSize);
        $('#textColor').val(selectedObject.fill);

        $('#boldBtn').toggleClass('active', selectedObject.fontWeight === 'bold');
        $('#italicBtn').toggleClass('active', selectedObject.fontStyle === 'italic');
    }

    // Update adjust controls
    $('#opacity').val(selectedObject.opacity);
    $('#opacityDisplay').text(Math.round(selectedObject.opacity * 100));

    const scale = Math.round((selectedObject.scaleX + selectedObject.scaleY) / 2 * 100);
    $('#scale').val(scale);
    $('#scaleDisplay').text(scale);

    $('#rotate').val(selectedObject.angle || 0);
    $('#rotateDisplay').text(Math.round(selectedObject.angle || 0));

    // Update properties display
    let props = `
        <div class="property-row">
            <span class="property-label">Type</span>
            <span class="property-value">${selectedObject.type.toUpperCase()}</span>
        </div>
    `;

    if (selectedObject.width && selectedObject.height) {
        props += `
            <div class="property-row">
                <span class="property-label">Size</span>
                <span class="property-value">${Math.round(selectedObject.width * selectedObject.scaleX)} × ${Math.round(selectedObject.height * selectedObject.scaleY)}px</span>
            </div>
        `;
    }

    props += `
        <div class="property-row">
            <span class="property-label">Position</span>
            <span class="property-value">${Math.round(selectedObject.left)}, ${Math.round(selectedObject.top)}</span>
        </div>
        <div class="property-row">
            <span class="property-label">Opacity</span>
            <span class="property-value">${Math.round(selectedObject.opacity * 100)}%</span>
        </div>
        <div class="property-row">
            <span class="property-label">Rotation</span>
            <span class="property-value">${Math.round(selectedObject.angle || 0)}°</span>
        </div>
    `;

    $('#propertiesContent').html(props);
}

// ==================== EVENT LISTENERS ====================
function attachEventListeners() {
    // Alert modal handlers
    $('#alertModalOkBtn').on('click', () => hideAlertModal());
    $('#alertModal').on('click', (e) => {
        if ($(e.target).is('#alertModal')) {
            hideAlertModal();
        }
    });
    $(document).on('keydown', (e) => {
        if (e.key === 'Escape') {
            hideAlertModal();
        }
    });

    // Upload image button click
    $('#uploadImageBtn').on('click', () => {
        $('#uploadImage').click();
    });

    // Upload image
    $('#uploadImage').on('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (ev) => {
            // Store the uploaded design image for current image
            uploadedDesignImage[currentImageIndex] = ev.target.result;

            fabric.Image.fromURL(ev.target.result, (img) => {
                img.scaleToWidth(maskShape?.width * 0.8 || 200);
                img.clipPath = createClipMask();
                img.set({
                    left: maskShape?.left + (maskShape?.width || 0) / 2 || CANVAS_SIZE.width / 2,
                    top: maskShape?.top + (maskShape?.height || 0) / 2 || CANVAS_SIZE.height / 2,
                    originX: 'center',
                    originY: 'center'
                });

                canvas.add(img);

                if (isTransparent && baseImage) {
                    canvas.sendToBack(img);
                }

                canvas.setActiveObject(img);
                canvas.renderAll();
                $('#uploadImage').val('');
            });
        };
        reader.readAsDataURL(file);
    });

    // Add text
    $('#addTextBtn').on('click', () => {
        const text = new fabric.IText('Your Text', {
            left: maskShape?.left + (maskShape?.width || 0) / 2 || CANVAS_SIZE.width / 2,
            top: maskShape?.top + (maskShape?.height || 0) / 2 || CANVAS_SIZE.height / 2,
            fontSize: 32,
            fill: '#000000',
            fontFamily: 'Arial',
            originX: 'center',
            originY: 'center',
            clipPath: createClipMask()
        });

        canvas.add(text);
        canvas.setActiveObject(text);
        canvas.renderAll();
    });

    // Text controls
    $('#fontFamily').on('change', (e) => {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        selectedObject.set('fontFamily', e.target.value);
        canvas.renderAll();
    });

    $('#fontSize').on('input', (e) => {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        selectedObject.set('fontSize', parseInt(e.target.value));
        $('#fontSizeDisplay').text(e.target.value);
        canvas.renderAll();
    });

    $('#textColor').on('input', (e) => {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        selectedObject.set('fill', e.target.value);
        canvas.renderAll();
    });

    $('.color-preset, .compact-color-preset').on('click', function() {
        const color = $(this).data('color');
        $('#textColor').val(color);
        if (selectedObject && (selectedObject.type === 'i-text' || selectedObject.type === 'text')) {
            selectedObject.set('fill', color);
            canvas.renderAll();
        }
        $('.color-preset, .compact-color-preset').removeClass('active');
        $(this).addClass('active');
    });

    $('#boldBtn').on('click', function() {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        selectedObject.set('fontWeight', selectedObject.fontWeight === 'bold' ? 'normal' : 'bold');
        $(this).toggleClass('active');
        canvas.renderAll();
    });

    $('#italicBtn').on('click', function() {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        selectedObject.set('fontStyle', selectedObject.fontStyle === 'italic' ? 'normal' : 'italic');
        $(this).toggleClass('active');
        canvas.renderAll();
    });

    $('#alignLeftBtn, #alignCenterBtn, #alignRightBtn').on('click', function() {
        if (!selectedObject || (selectedObject.type !== 'i-text' && selectedObject.type !== 'text')) return;
        const align = $(this).attr('id').replace('align', '').replace('Btn', '').toLowerCase();
        selectedObject.set('textAlign', align);
        canvas.renderAll();
    });

    // Adjust controls
    $('#opacity').on('input', (e) => {
        if (!selectedObject) return;
        selectedObject.set('opacity', parseFloat(e.target.value));
        $('#opacityDisplay').text(Math.round(parseFloat(e.target.value) * 100));
        canvas.renderAll();
    });

    $('#scale').on('input', (e) => {
        if (!selectedObject) return;
        const scale = parseInt(e.target.value) / 100;
        selectedObject.scale(scale);
        $('#scaleDisplay').text(e.target.value);
        canvas.renderAll();
    });

    $('#rotate').on('input', (e) => {
        if (!selectedObject) return;
        selectedObject.set('angle', parseInt(e.target.value));
        $('#rotateDisplay').text(e.target.value);
        canvas.renderAll();
    });

    // Layer controls
    $('#bringFrontBtn').on('click', () => {
        if (!selectedObject) return;
        canvas.bringToFront(selectedObject);
        canvas.renderAll();
    });

    $('#sendBackBtn').on('click', () => {
        if (!selectedObject) return;
        canvas.sendToBack(selectedObject);
        if (baseImage) canvas.sendToBack(baseImage);
        canvas.renderAll();
    });

    // Canvas toolbar
    $('#fitBtn').on('click', () => {
        canvas.viewportCenterObject(selectedObject);
        canvas.renderAll();
    });

    $('#centerObjBtn').on('click', () => {
        if (!selectedObject) return;
        selectedObject.viewportCenter();
        canvas.renderAll();
    });

    $('#duplicateBtn').on('click', () => {
        if (!selectedObject) return;
        selectedObject.clone((cloned) => {
            cloned.set({
                left: cloned.left + 10,
                top: cloned.top + 10
            });
            canvas.add(cloned);
            canvas.setActiveObject(cloned);
            canvas.renderAll();
        });
    });

    $('#deleteObjBtn, #deleteBtn').on('click', () => {
        if (!selectedObject) return;
        canvas.remove(selectedObject);
        selectedObject = null;
        updateUIForSelection();
        canvas.renderAll();
    });

    // Footer actions
    $('#saveDesignBtn').on('click', () => {
        const totalQty = getTotalQuantity();
        if (totalQty <= 0) {
            showAlertModal('Selection required', 'Please select at least one size and quantity before saving.');
            return;
        }
        debugSelectedVariants(); // Add debug call
        saveCurrentDesign();
        saveAllMockups();
    });

    // Variant management buttons
    $('#selectAllVariantsBtn').on('click', selectAllVariants);
    $('#clearVariantsBtn').on('click', clearAllVariants);

    // Easy toggle: click variant header or color chip to enable/disable
    $('#variantSizeManager').on('click', '.variant-size-header, .variant-color-dot', function(e) {
        if ($(e.target).is('input, label')) return;
        const variantItem = $(this).closest('.variant-size-item');
        const variantId = variantItem.data('variant-id');
        const variantName = variantItem.data('variant');
        if (!variantId || !variantName) return;

        const toggle = $(`#${variantId}_toggle`);
        toggle.prop('checked', !toggle.is(':checked')).trigger('change');
    });

    // Quantity stepper buttons (mobile friendly)
    $('#variantSizeManager').on('click', '.qty-btn', function() {
        const action = $(this).data('action');
        const sizeOption = $(this).closest('.size-option');
        const variantItem = $(this).closest('.variant-size-item');
        const variantName = variantItem.data('variant');
        const variantId = variantItem.data('variant-id');
        const size = sizeOption.data('size');
        const sizeId = sizeOption.data('size-id');
        const sizeCheckbox = sizeOption.find('.size-checkbox');
        const qtyInput = sizeOption.find('.quantity-input');

        if (!variantName || !variantId || !size || !sizeId || !qtyInput.length) return;

        if (!sizeCheckbox.is(':checked')) {
            sizeCheckbox.prop('checked', true);
            toggleSize(variantName, variantId, size, sizeId);
        }

        const current = parseInt(qtyInput.val(), 10) || 1;
        const next = action === 'decrease' ? Math.max(1, current - 1) : Math.min(999, current + 1);
        qtyInput.val(next);
        updateQuantity(variantName, variantId, size, sizeId);
    });

    $('#resetBtn').on('click', () => {
        if (!confirm('Clear all objects? Base image will remain.')) return;
        const objects = canvas.getObjects().filter(o => o !== baseImage && o !== maskOverlay);
        objects.forEach(o => canvas.remove(o));
        selectedObject = null;
        updateUIForSelection();
        canvas.renderAll();
    });

    $('#undoBtn').on('click', () => {
        const objects = canvas.getObjects().filter(o => o !== baseImage && o !== maskOverlay);
        if (objects.length > 0) {
            canvas.remove(objects[objects.length - 1]);
            canvas.renderAll();
        }
    });
}

// ==================== LOADER FUNCTIONS ====================
function showLoader() {
    $('#loaderOverlay').addClass('show');
}

function hideLoader() {
    $('#loaderOverlay').removeClass('show');
}

// ==================== ALERT MODAL ====================
function showAlertModal(title, message) {
    $('#alertModalTitle').text(title || 'Attention');
    $('#alertModalMessage').text(message || '');
    $('#alertModal').addClass('show').attr('aria-hidden', 'false');
}

function hideAlertModal() {
    $('#alertModal').removeClass('show').attr('aria-hidden', 'true');
}

// ==================== SAVE ALL MOCKUPS ====================
function saveAllMockups() {
    // Show loader
    showLoader();
    // Check if we have images to save
    if (!CONFIG.ALL_IMAGES || CONFIG.ALL_IMAGES.length === 0) {
        console.warn('No images configured, saving current design only');
        saveSingleMockup();
        return;
    }

    // Prepare mockup data
    const mockupData = [];

    CONFIG.ALL_IMAGES.forEach((image, index) => {
        const mockupImage = designStorage[index]?.canvasData || null;
        const designImage = uploadedDesignImage[index] || null;

        const mockupItem = {
            product_id: CONFIG.PRODUCT_ID,
            image_id: image.image_id || image.id,
            variation_id: image.variation_id,
            original_image: image.image_url || image.image,
            design_image: designImage,
            mockup_image: mockupImage,
            image_type: mockupImage ? 'mockup' : 'original',
            color: image.color, // Add color info
            color_hex: image.color_hex, // Add color hex info
            selected_variants: selectedVariants, // Include selected variants
            total_quantity: getTotalQuantity() // Include total quantity
        };

        console.log(`Mockup item ${index}:`, mockupItem); // Debug log
        mockupData.push(mockupItem);
    });

    console.log('Saving mockups with user_id:', CONFIG.USER_ID);
    console.log('Saving mockups:', mockupData);
    console.log('Selected variants:', selectedVariants);
    console.log('Total quantity:', getTotalQuantity());

    // Send to server
    $.ajax({
        url: CONFIG.SAVE_URL,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': CONFIG.CSRF_TOKEN,
            'Content-Type': 'application/json'
        },
        data: JSON.stringify({
            product_id: CONFIG.PRODUCT_ID,
            user_id: CONFIG.USER_ID,
            mockups: mockupData,
            selected_variants: selectedVariants,
            total_quantity: getTotalQuantity()
        }),
        dataType: 'json',
        success: function(response) {
            console.log('Save response:', response);
            hideLoader();
            if (response && response.success) {
                console.log('✅ Designs saved successfully');
                console.log('Mockup ID:', response.mockup_id);
                showNotification('Design saved successfully! ID: ' + response.mockup_id, 'success');
                if (window.ReactNativeWebView) {
                    window.ReactNativeWebView.postMessage(
                        JSON.stringify({
                            type: "DESIGN_SAVED",
                            payload: {
                                mockupId: response.mockup_id,
                                productId: response.product_id,
                                designCount: mockupData.length,
                                timestamp: new Date().toISOString()
                            }
                        })
                    );
                }
            } else {
                console.warn('Server returned non-success response:', response);
                showNotification('Error: ' + (response?.message || 'Failed to save mockups'), 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error, xhr.responseText);
            hideLoader();
            // Check if response has JSON data even in error
            try {
                const jsonResponse = JSON.parse(xhr.responseText);
                if (jsonResponse && jsonResponse.success) {
                    console.log('✅ Save successful (error callback triggered)');
                    console.log('Mockup ID:', jsonResponse.mockup_id);
                    showNotification('Design saved successfully! ID: ' + jsonResponse.mockup_id, 'success');
                    if (window.ReactNativeWebView) {
                        window.ReactNativeWebView.postMessage(
                            JSON.stringify({
                                type: "DESIGN_SAVED",
                                payload: {
                                    mockupId: jsonResponse.mockup_id,
                                    productId: jsonResponse.product_id,
                                    designCount: mockupData.length
                                }
                            })
                        );
                    }
                    return;
                }
            } catch(e) {
                // Continue to error message
            }
            showNotification('Error saving designs. Please try again.', 'error');
        }
    });
}

function saveSingleMockup() {
    const mockupImage = canvas.toDataURL({ format: 'png', quality: 1 });

    const data = {
        product_id: CONFIG.PRODUCT_ID,
        user_id: CONFIG.USER_ID,
        mockup_image: mockupImage,
        selected_variants: selectedVariants, // Include selected variants
        total_quantity: getTotalQuantity(), // Include total quantity
        timestamp: new Date().toISOString()
    };

    console.log('Saving single mockup with user_id:', CONFIG.USER_ID);
    console.log('Single mockup data:', data);
    console.log('Selected variants:', selectedVariants);
    console.log('Total quantity:', getTotalQuantity());

    $.ajax({
        url: CONFIG.SAVE_URL,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': CONFIG.CSRF_TOKEN,
            'Content-Type': 'application/json'
        },
        data: JSON.stringify(data),
        dataType: 'json',
        success: function(response) {
            console.log('Single save response:', response);
            hideLoader();
            if (response && response.success) {
                console.log('✅ Design saved successfully');
                console.log('Mockup ID:', response.mockup_id);
                showNotification('Design saved successfully! ID: ' + response.mockup_id, 'success');
                if (window.ReactNativeWebView) {
                    window.ReactNativeWebView.postMessage(
                        JSON.stringify({
                            type: "DESIGN_SAVED",
                            payload: {
                                mockupId: response.mockup_id,
                                productId: response.product_id,
                                timestamp: new Date().toISOString()
                            }
                        })
                    );
                }
            } else {
                showNotification('Error: ' + (response?.message || 'Failed to save design'), 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error, xhr.responseText);
            hideLoader();
            // Check if response has JSON data even in error
            try {
                const jsonResponse = JSON.parse(xhr.responseText);
                if (jsonResponse && jsonResponse.success) {
                    console.log('✅ Design saved successfully (error callback triggered)');
                    console.log('Mockup ID:', jsonResponse.mockup_id);
                    showNotification('Design saved successfully! ID: ' + jsonResponse.mockup_id, 'success');
                    if (window.ReactNativeWebView) {
                        window.ReactNativeWebView.postMessage(
                            JSON.stringify({
                                type: "DESIGN_SAVED",
                                payload: {
                                    mockupId: jsonResponse.mockup_id,
                                    productId: jsonResponse.product_id
                                }
                            })
                        );
                    }
                    return;
                }
            } catch(e) {
                // Continue to error message
            }
            showNotification('Error saving design. Please try again.', 'error');
        }
    });
}

function showNotification(message, type = 'info') {
    // Create a simple notification element
    const notification = $(`
        <div style="
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            border-radius: 8px;
            font-size: 14px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        ">
            ${message}
        </div>
    `);

    $('body').append(notification);

    setTimeout(() => {
        notification.fadeOut(300, function() { $(this).remove(); });
    }, 3000);
}
</script>
</body>
</html>
