<?php
/**
 * Template Name: Pixel Stamp Maker
 * Description: Advanced interactive stamp design tool with payment simulation and download.
 */

get_header(); // Optional – remove if you want a completely standalone page
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Stamp Design Genareted</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&family=Roboto:wght@400;700&family=Helvetica+Neue&family=Courier+New&family=Georgia&family=Verdana&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<style>
/* Basic Reset & Font */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
}

body {
  background: #f4f4f4;
}

/* Modal Background */
.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.modal.active {
  display: flex;
}

/* Modal Box */
.modal-content {
  background: white;
  width: 90%;
  max-width: 500px;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  overflow: hidden;
}

/* Header */
.modal-header {
  padding: 16px 20px;
  border-bottom: 1px solid #eee;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-header h2 {
  font-size: 1.4rem;
  color: #333;
}

.modal-close {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #aaa;
}

.modal-close:hover {
  color: #000;
}

/* Content Padding */
.modal-content > div {
  padding: 0 20px;
}

/* Upload Section */
.upload-group {
  margin: 15px 0;
}

.upload-group label {
  display: block;
  margin-bottom: 6px;
  font-weight: bold;
  color: #333;
}

.file-input-wrapper {
  border: 2px dashed #ccc;
  border-radius: 8px;
  padding: 30px;
  text-align: center;
  background: #fafafa;
  cursor: pointer;
}

.file-input-label {
  color: #666;
  font-size: 0.95rem;
}

.file-info {
  margin-top: 8px;
  font-size: 0.9rem;
  color: green;
}

.file-info.error {
  color: red;
}

/* Checkbox */
.checkbox-group {
  margin: 15px 0;
}

.checkbox-group label {
  font-size: 0.9rem;
  color: #333;
  display: flex;
  align-items: center;
}

.checkbox-group input {
  margin-right: 8px;
}

/* Form Labels & Inputs */
label {
  display: block;
  margin: 12px 0 5px;
  font-weight: bold;
  color: #333;
}

select, input[type="text"], input[type="email"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
}

/* Total Amount */
#totalAmount {
  background: #28a745;
  color: white;
  padding: 10px;
  text-align: center;
  border-radius: 6px;
  font-weight: bold;
  margin: 15px 0;
}

/* Payment Forms */
.payment-form {
  display: none;
  background: #f9f9f9;
  padding: 15px;
  border-radius: 8px;
  margin-top: 10px;
  border: 1px solid #eee;
}

.payment-form.active {
  display: block;
}

.error-message {
  color: red;
  font-size: 0.85rem;
  margin-top: 5px;
  display: none;
}

.error-message.show {
  display: block;
}

/* Buttons */
button {
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;
  margin-top: 10px;
}

#payNow {
  background: #007bff;
  color: white;
}

#payNow:disabled {
  background: #aaa;
  cursor: not-allowed;
}

#cancelPayment {
  background: #f0f0f0;
  color: #333;
}

/* Responsive */
@media (max-width: 480px) {
  .modal-content {
    width: 95%;
  }
  .modal-header h2 {
    font-size: 1.2rem;
  }
}

/* App Styles */
:root {
  --panel: #fdfdff;
  --accent: #1f6feb;
  --muted: #6b7280;
}

html, body {
  height: 100%;
  margin: 0;
  font-family: Inter, system-ui, Arial, sans-serif;
}

.app {
  display: flex;
  flex-direction: column;
  height: 100vh;
  background: linear-gradient(180deg, #eef2ff, white);
}

.main-container {
  flex: 1;
  display: flex;
  flex-direction: row;
  gap: 12px;
  padding: 12px;
  min-height: 0;
}

.sidebar {
  width: 320px;
  background: var(--panel);
  border-radius: 12px;
  padding: 12px;
  box-shadow: 0 6px 18px rgba(20,25,40,0.06);
  overflow: auto;
}

.toolbar {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 12px;
}

button {
  background: white;
  border: 1px solid #e6e9ef;
  padding: 9px 9px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 13px;
}

button.primary {
  background: var(--accent);
  color: white;
  border: none;
  font-weight: 600;
}

button:hover {
  background: #f0f0f0;
}

button.primary:hover {
  background: #1657d0;
}

.editor {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.stage-wrap {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  overflow: auto;
}

.layers {
  margin-top: 10px;
  background: white;
  border-radius: 8px;
  padding: 8px;
  max-height: 200px;
  overflow-y: auto;
}

.layers .item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 6px 8px;
  border-radius: 6px;
  background: #f5f5f5;
  margin-bottom: 4px;
  cursor: pointer;
  font-size: 12px;
}

.layers .item.active {
  background: var(--accent);
  color: white;
}

.layers .item button {
  padding: 4px 6px;
  font-size: 11px;
}

.controls {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 8px;
  margin-top: 12px;
}

label {
  font-size: 13px;
  color: var(--muted);
  display: block;
  margin-bottom: 4px;
  font-weight: 500;
}

input[type="number"] {
  width: 100%;
  padding: 6px;
  border-radius: 6px;
  border: 1px solid #e6e9ef;
  box-sizing: border-box;
  font-size: 13px;
}

input[type='text'], select, input[type='color'] {
  width: 100%;
  padding: 6px;
  border-radius: 6px;
  border: 1px solid #e6e9ef;
  box-sizing: border-box;
  font-size: 13px;
}

textarea {
  width: 100%;
  padding: 6px;
  border-radius: 6px;
  border: 1px solid #e6e9ef;
  box-sizing: border-box;
  font-size: 13px;
  min-height: 60px;
  resize: vertical;
}

.footer {
  display: flex;
  gap: 8px;
  margin-top: 12px;
  flex-wrap: wrap;
}

.format-btns {
  display: flex;
  gap: 4px;
  margin-top: 4px;
}

.format-btns button {
  flex: 1;
  font-weight: bold;
}

.control-row {
  display: flex;
  gap: 8px;
  align-items: center;
}

.control-row input {
  flex: 1;
}

.color-group {
  display: flex;
  gap: 8px;
  align-items: center;
}

.color-group label {
  margin: 0;
  min-width: 100px;
}

.color-group input {
  width: 50px;
  height: 35px;
  padding: 2px;
}

.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  z-index: 1000;
  justify-content: center;
  align-items: center;
}

.modal.show {
  display: flex;
}

.modal-content {
  background: white;
  border-radius: 12px;
  padding: 24px;
  max-width: 800px;
  width: 90%;
  max-height: 80vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.modal-header h2 {
  margin: 0;
  font-size: 24px;
}

.modal-close {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  padding: 0;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-close:hover {
  color: var(--accent);
}

.templates-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 16px;
}

.template-card {
  border: 2px solid #e6e9ef;
  border-radius: 8px;
  padding: 12px;
  cursor: pointer;
  transition: all 0.2s;
  text-align: center;
}

.template-card:hover {
  border-color: var(--accent);
  box-shadow: 0 4px 12px rgba(31,111,235,0.1);
}
.template-preview {
width: 100%;
height: 120px;
display: flex;
align-items: center;
justify-content: center;
overflow: hidden;
}

.template-preview img {
max-width: 100%;
max-height: 100%;
object-fit: contain;
}
.template-preview {
  width: 100%;
  aspect-ratio: 1;
  background: #f5f5f5;
  border-radius: 6px;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 48px;
}

.template-card h3 {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
}

.template-card p {
  margin: 4px 0 0 0;
  font-size: 12px;
  color: var(--muted);
}

.category-tabs {
  display: flex;
  gap: 4px;
  margin-bottom: 12px;
  flex-wrap: wrap;
}

.category-tabs button {
  flex: 1;
  min-width: 80px;
}

@media (max-width: 800px) {
  .main-container {
    flex-direction: column;
  }
  .sidebar {
    width: 100%;
  }
  .stage-wrap {
    margin-top: 12px;
  }
  .templates-grid {
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  }
}

/* New styles for payment forms */
.payment-form { 
  display: none; 
  margin-top: 16px; 
}

.payment-form.active { 
  display: block; 
}

.payment-form input { 
  margin-bottom: 8px; 
}

.success-modal { 
  display: none; 
  position: fixed; 
  top: 50%; 
  left: 50%; 
  transform: translate(-50%, -50%); 
  background: white; 
  padding: 32px; 
  border-radius: 12px; 
  box-shadow: 0 20px 60px rgba(0,0,0,0.3); 
  z-index: 2000; 
  text-align: center; 
}

.download-animation { 
  animation: pulse 1s infinite; 
}

@keyframes fadeIn { 
  from { opacity: 0; } 
  to { opacity: 1; } 
}

@keyframes pulse { 
  0% { transform: scale(1); } 
  50% { transform: scale(1.05); } 
  100% { transform: scale(1); } 
}

/* Tick animation */
.tick { 
  width: 100px; 
  height: 100px; 
  border-radius: 50%; 
  background: #22c55e; 
  position: relative; 
  margin: 0 auto 16px; 
}

.tick::before { 
  content: ''; 
  position: absolute; 
  top: 50%; 
  left: 50%; 
  width: 20px; 
  height: 40px; 
  border: solid white; 
  border-width: 0 8px 8px 0; 
  transform: translate(-50%, -50%) rotate(45deg); 
  animation: tickAnim 0.5s ease-in-out; 
}

@keyframes tickAnim { 
  0% { opacity: 0; transform: translate(-50%, -50%) rotate(45deg) scale(0); } 
  100% { opacity: 1; transform: translate(-50%, -50%) rotate(45deg) scale(1); } 
}

/* Error message styles */
.error-message { 
  display: none; 
  color: red; 
  font-size: 12px; 
  margin-top: -6px; 
  margin-bottom: 8px; 
}

/* Zoom controls */
.zoom {
  position: absolute;
  display: flex;
  justify-content: flex-start;
  left: 1rem;
  bottom: 1rem;
  gap: 10px;
  z-index: 10;
}

.zoom button {
  background: white;
  border: 1px solid #e6e9ef;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.zoom button:hover {
  color: white;
  background-color: #1657d0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .toolbar {
    justify-content: center;
  }
  
  .toolbar button {
    flex: 1 1 30%;
    min-width: 80px;
  }
  
  .controls {
    grid-template-columns: 1fr 1fr;
  }
  
  .footer {
    flex-direction: column;
  }
  
  .footer button {
    width: 100%;
  }
  
  .zoom {
    position: relative;
    justify-content: center;
    left: auto;
    bottom: auto;
    margin-top: 10px;
  }
}

@media (max-width: 480px) {
  .sidebar {
    padding: 8px;
  }
  
  .toolbar button {
    font-size: 12px;
    padding: 6px;
  }
  
  .controls {
    grid-template-columns: 1fr;
  }
  
  .modal-content {
    padding: 16px;
  }
}
.template-preview {
  width: 100%;
  height: 120px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  background: #f5f5f5;
  border-radius: 6px;
  margin-bottom: 8px;
}

.template-preview img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

/* New styles for document upload modal */
#documentsModal .modal-content {
  max-width: 600px;
}

#documentsModal .modal-body {
  padding: 20px;
}

#documentsModal .upload-group {
  margin-bottom: 20px;
}

#documentsModal .file-input-wrapper {
  position: relative;
  overflow: hidden;
}

#documentsModal .file-input-wrapper input[type="file"] {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
}

#documentsModal .file-info {
  margin-top: 5px;
  font-size: 0.9rem;
}

#documentsModal .email-group {
  margin-top: 20px;
}

#documentsModal .email-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

#documentsModal .email-group input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
}

#documentsModal .email-error {
  color: red;
  font-size: 0.9rem;
  margin-top: 5px;
  display: none;
}

#documentsModal .continue-btn {
  background: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 1rem;
  margin-top: 20px;
  width: 100%;
}

#documentsModal .continue-btn:disabled {
  background: #ccc;
  cursor: not-allowed;
}

/* Line controls specific styling */
#lineControls {
  display: none;
}

#lineControls.active {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
  margin-top: 12px;
}

/* Invoice PDF styles */
.invoice-pdf {
  font-family: Arial, sans-serif;
  padding: 20px;
  max-width: 800px;
  margin: 0 auto;
}

.invoice-header {
  text-align: center;
  margin-bottom: 30px;
  border-bottom: 2px solid #333;
  padding-bottom: 20px;
}

.invoice-header h1 {
  color: #333;
  margin-bottom: 10px;
}

.invoice-details {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
}

.invoice-details .from, .invoice-details .to {
  width: 45%;
}

.invoice-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 30px;
}

.invoice-table th, .invoice-table td {
  border: 1px solid #ddd;
  padding: 12px;
  text-align: left;
}

.invoice-table th {
  background-color: #f5f5f5;
}

.invoice-totals {
  width: 100%;
  margin-left: auto;
  margin-bottom: 30px;
}

.invoice-totals table {
  width: 300px;
  margin-left: auto;
  border-collapse: collapse;
}

.invoice-totals td {
  padding: 8px;
  border-bottom: 1px solid #ddd;
}

.invoice-totals .total-row {
  font-weight: bold;
  border-top: 2px solid #333;
}

.invoice-footer {
  text-align: center;
  margin-top: 50px;
  color: #666;
  font-size: 14px;
}

/* Email Status Modal Styles */
#emailStatusModal .modal-content {
  max-width: 500px;
}

.email-status-content {
  text-align: center;
  padding: 20px;
}

.email-status-icon {
  font-size: 64px;
  margin-bottom: 20px;
}

.email-status-icon.success {
  color: #22c55e;
}

.email-status-icon.error {
  color: #ef4444;
}

.email-status-icon.loading {
  color: #3b82f6;
  animation: spin 1.5s linear infinite;
}

.email-status-title {
  font-size: 24px;
  margin-bottom: 10px;
  color: #333;
}

.email-status-message {
  font-size: 16px;
  color: #666;
  margin-bottom: 20px;
}

.email-status-actions {
  margin-top: 20px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

</style>
</head>

<body>
<a href=""></a>
  <a href=""></a>
<div class="app">
  <div class="main-container">
     <aside class="sidebar">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h3 style="margin:0;font-size:18px">Stamp Design Genareted</h3>
      </div>
      <br>
      <div class="toolbar">
        <button id="templatesBtn"><i class="ri-palette-fill"></i> Templates</button>
        <button id="newStamp"><i class="ri-file-add-line"></i> New</button>
        <button id="addRing"><i class="ri-add-circle-line"></i> Add Round</button>
        <button id="addRectangle"><i class="ri-rectangle-line"></i> Add Rectangle</button>
        <button id="addSquare"><i class="ri-square-line"></i> Add Square</button>
        <button id="addOctagon"><i class="ri-octagon-line"></i> Add Octagon</button>
        <button id="addLine"><i class="ri-separator"></i> Add Line</button>
        <button id="addTextPath"><i class="ri-text-wrap"></i> Type on Path</button>
        <button id="addTextLine"><i class="ri-text"></i> Text</button>
        <button id="addIcon"><i class="ri-icons-line"></i> + Add Icon</button>
        <button id="btnUpload"><i class="ri-upload-line"></i> Upload Image</button>
        <button id="undoBtn"><i class="ri-arrow-go-back-line"></i> Undo</button>
        <button id="redoBtn"><i class="ri-arrow-go-forward-line"></i> Redo</button>
        <button id="toggleGrid"><i class="ri-grid-line"></i> Grid</button>
        <div class="format-btns">
          <button id="boldBtn">B</button>
          <button id="italicBtn">I</button>
        </div>
      </div>
      <div class="editor">

      
      <!-- ... (all the original control markup) ... -->
                <!-- For brevity, the full markup is kept exactly as you provided -->
                <?php echo '<!-- EDITOR CONTROLS -->'; ?>


        <div style="margin-top:10px">
          <label>Text / Content</label>
          <textarea id="content" placeholder="Enter your text here"></textarea>
        </div>
        <div class="controls">
          <div>
            <label>Font Family</label>
            <select id="fontFamily">
              <option value="Arial">Arial</option>
              <option value="Times New Roman">Times New Roman</option>
              <option value="Poppins">Poppins</option>
              <option value="Roboto">Roboto</option>
              <option value="Helvetica Neue">Helvetica Neue</option>
              <option value="Courier New">Courier New</option>
              <option value="Georgia">Georgia</option>
              <option value="Verdana">Verdana</option>
              <option value="AH Manal">AH Manal</option>
            </select>
          </div>
          <div id="alignDiv" style="display:none">
            <label>Alignment</label>
            <select id="textAlign">
              <option value="left">Left</option>
              <option value="center">Center</option>
              <option value="right">Right</option>
              <option value="full">Full 360°</option>
            </select>
          </div>
          <div id="transformDiv" style="display:none">
            <label>Text Transform</label>
            <select id="textTransform">
              <option value="none">None</option>
              <option value="uppercase">Uppercase</option>
              <option value="lowercase">Lowercase</option>
              <option value="capitalize">Capitalize</option>
            </select>
          </div>
          <div id="decorationDiv" style="display:none">
            <label>Decoration</label>
            <select id="textDecoration">
              <option value="none">None</option>
              <option value="underline">Underline</option>
              <option value="overline">Overline</option>
              <option value="line-through">Line-through</option>
            </select>
          </div>
          <div>
            <label>Font size (px)</label>
            <input id="fontSize" type="number" min="8" max="120" value="24" step="1" />
          </div>
          <div>
            <label>Letter spacing (px)</label>
            <input id="letterSpacing" type="number" min="0" max="10" value="0" step="0.1" />
          </div>
          <div>
            <label>Stroke width (px)</label>
            <input id="strokeWidth" type="number" min="1" max="40" value="2" step="1" />
          </div>
          <div id="primarySize">
            <label id="primaryLabel">Radius / Size (px)</label>
            <input id="radius" type="number" min="40" max="240" value="200" step="1" />
          </div>
          <div id="secondarySize" style="display:none">
            <label id="secondaryLabel">Height / Ry (px)</label>
            <input id="secondarySizeInput" type="number" min="40" max="240" value="200" step="1" />
          </div>
          <div id="lineHeightDiv" style="display:none">
            <label>Line Height</label>
            <input id="lineHeight" type="number" min="0.5" max="3" value="1.2" step="0.1" />
          </div>
          <div id="rotationDiv">
            <label>Rotation (360°)</label>
            <input id="textRotation" type="number" min="0" max="360" value="0" step="1" />
          </div>
          <div id="textSideDiv" style="display:none">
            <label>Text position</label>
            <select id="textSide">
              <option value="top">Outside</option>
              <option value="bottom">Inside</option>
            </select>
          </div>
          <div id="offsetDiv" style="display:none">
            <label id="offsetLabel">Offset (%)</label>
            <input id="textOffset" type="number" min="-100" max="100" value="0" step="1" />
          </div>
          <div id="positionControls">
            <div>
              <label id="posXLabel">Position X</label>
              <input id="posX" type="number" step="0.1" />
            </div>
            <div>
              <label id="posYLabel">Position Y</label>
              <input id="posY" type="number" step="0.1" />
            </div>
          </div>
        </div>
        
        <!-- Line Controls -->
        <div id="lineControls" class="controls">
          <div>
            <label>Line Length (cm)</label>
            <input id="lineLength" type="number" min="1" max="10" value="4" step="0.1" />
          </div>
          <div>
            <label>Line Angle (°)</label>
            <input id="lineAngle" type="number" min="0" max="360" value="0" step="1" />
          </div>
        </div>
        
        <div id="attachDiv" style="display:none; margin-top:5px">
          <button id="attachBtn" style="margin-right:8px">Attach to Shape</button>
          <button id="detachBtn">Detach from Shape</button>
        </div>
        <div style="margin-top:12px">
          <label>Colors</label>
          <div class="color-group">
            <label style="margin:0;min-width:80px">Text Color</label>
            <input id="textColor" type="color" value="#000000" />
          </div>
          <div class="color-group" style="margin-top:8px">
            <label style="margin:0;min-width:80px">Stroke Color</label>
            <input id="strokeColor" type="color" value="#000000" />
          </div>
          <div class="color-group" id="fillGroup" style="margin-top:8px; display:none">
            <label style="margin:0;min-width:80px">Fill</label>
            <input type="checkbox" id="enableFill" style="margin-right:8px;" />
            <input id="fillColor" type="color" value="#ffffff" />
          </div>
        </div>
        <div style="margin-top:12px">
          <label>Unit</label>
          <select id="unitSelect">
            <option value="cm">cm</option>
            <option value="mm">mm</option>
          </select>
        </div>
        <div class="layers" id="layers">
          <label style="margin-bottom:6px">Layers</label>
        </div>
        <div class="footer">
          <button id="downloadPNG" class="primary" style="flex:1"><i class="ri-arrow-down-fill"></i> PNG</button>
          <button id="downloadJPEG" class="primary" style="flex:1"><i class="ri-arrow-down-fill"></i> JPEG</button>
          <button id="downloadSVG" class="primary" style="flex:1"><i class="ri-arrow-down-fill"></i> SVG</button>
          <button id="print" class="primary" style="flex: 1;"><i class="ri-printer-fill"></i> Print</button>
        </div>
      </div>
    </aside>
    <div class="stage-wrap">
      <svg id="svgRoot" width="100%" height="100%" viewBox="0 0 1320 1320" preserveAspectRatio="xMidYMid meet" style="background:white;">
        <defs id="defs"></defs>
        <g id="gridGroup"></g>
        <g id="contentGroup"></g>
      </svg>
      <div class="zoom">
        <button id="zoomIn"><i class="ri-zoom-in-line"></i></button>
        <button id="zoomOut"><i class="ri-zoom-out-line"></i></button>
        <button id="resetView"><i class="ri-home-2-line"></i></button>
      </div>
    </div>
  </div>
  
  <!-- Templates Modal -->
  <div class="modal" id="templatesModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Choose a Template</h2>
        <button class="modal-close" id="closeModal">&times;</button>
      </div>
      <div class="templates-grid" id="templatesGrid"></div>
    </div>
  </div>
  
  <!-- Icons Modal -->
  <div class="modal" id="iconsModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Choose Icon</h2>
        <button class="modal-close" id="closeIconsModal">&times;</button>
      </div>
      <div class="category-tabs" id="categoryTabs"></div>
      <div class="templates-grid" id="iconsGrid"></div>
    </div>
  </div>
  
  <!-- Size Modal -->
  <div class="modal" id="sizeModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="sizeModalTitle">Enter Size</h2>
        <button class="modal-close" id="closeSizeModal">&times;</button>
      </div>
      <div id="sizeInputs" style="display:grid; gap:8px;"></div>
      <div style="margin-top:8px">
        <label>Unit</label>
        <select id="unitInput">
          <option value="mm">mm</option>
          <option value="cm">cm</option>
        </select>
      </div>
      <div style="margin-top:12px; display:flex; gap:8px; justify-content:flex-end">
        <button id="confirmSize">OK</button>
        <button id="cancelSize">Cancel</button>
      </div>
    </div>
  </div>

    <!-- MODALS (templates, icons, size, payment, success) -->
    <?php echo '<!-- MODALS -->'; ?>
<!-- MODALS -->
  
  <!-- Documents Upload Modal -->
  <div class="modal" id="documentsModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Upload Documents</h2>
        <button class="modal-close" id="closeDocumentsModal">&times;</button>
      </div>
      <div class="modal-body">
        <p>Please upload the required documents to proceed with your order.</p>
        <br>
        <!-- Company License Upload -->
        <div class="upload-group">
          <label for="companyLicense">1. Company License (PDF Only)</label>
          <div class="file-input-wrapper">
            <input type="file" id="companyLicense" class="file-input" accept=".pdf" />
            <label for="companyLicense" class="file-input-label">
              Click or drag PDF file here
            </label>
          </div>
          <div id="companyStatus" class="file-info"></div>
        </div>

        <!-- Emirates ID Upload -->
        <div class="upload-group">
          <label for="emiratesId">2. Emirates ID (PDF Only)</label>
          <div class="file-input-wrapper">
            <input type="file" id="emiratesId" class="file-input" accept=".pdf" />
            <label for="emiratesId" class="file-input-label">
              Click or drag PDF file here
            </label>
          </div>
          <div id="emiratesStatus" class="file-info"></div>
        </div>

        <!-- Email Input -->
        <div class="email-group">
          <label for="userEmail">Email Address</label>
          <input type="email" id="userEmail" placeholder="Enter your email address" />
          <div id="emailError" class="email-error">Please enter a valid email address.</div>
        </div>

        <!-- Continue Button -->
        <button id="continueToPayment" class="continue-btn" disabled>Continue to Payment</button>
      </div>
    </div>
  </div>
  
  <!-- Payment Modal -->
  <div class="modal" id="paymentModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Complete Payment</h2>
        <button class="modal-close" id="closePaymentModal">&times;</button>
      </div>
      <div style="margin-bottom:20px">
        <p>Please complete the payment to download your stamp design.</p>
        <br>
        <h4>Uploaded Documents</h4>
        <br>
        <div id="uploadedDocuments">
          <!-- Will be filled with uploaded document info -->
        </div>
        <br>
        <label>Product</label>
        <select id="productType" style="margin-top:8px">
          <option value="design">Only Stamp Design - 50 AED + VAT (2.50%) - 52.05 AED</option>
          <option value="design_stamp">Design and Stamp - 100 AED + VAT (5%) - 105 AED</option>
        </select>
        <div id="totalAmount" style="margin-top:15px; margin-bottom: 15px; padding-left: 10px; height: 28px; color: white; background-color: green; font-weight:bold;">Total: 50 AED</div>
        <label>Payment Method</label>
        <select id="paymentMethod" style="margin-top:8px">
          <option value="credit-card">Credit Card</option>
          <option value="upi">UPI</option>
          <option value="paypal">PayPal</option>
        </select>
      </div>
      <div id="paymentForms">
        <div id="credit-cardForm" class="payment-form">
          <label>Card Number</label>
          <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" oninput="formatCardNumber(this); validateForm()">
          <span id="cardNumberError" class="error-message">Please enter a valid 16-digit card number.</span>
          <label>Card Holder Name</label>
          <input type="text" id="cardName" placeholder="John Doe" oninput="validateForm()">
          <span id="cardNameError" class="error-message">Please enter the card holder's name.</span>
          <label>Expiry Date</label>
          <input type="text" id="expiry" placeholder="MM/YY" oninput="formatExpiry(this); validateForm()">
          <span id="expiryError" class="error-message">Please enter a valid future expiry date (MM/YY).</span>
          <label>CVV</label>
          <input type="text" id="cvv" placeholder="123" oninput="this.value = this.value.replace(/\D/g, '').substring(0,4); validateForm()">
          <span id="cvvError" class="error-message">Please enter a valid CVV (3-4 digits).</span>
        </div>
        <div id="upiForm" class="payment-form">
          <label>UPI ID</label>
          <input type="text" id="upiId" placeholder="example@upi" oninput="validateForm()">
          <span id="upiIdError" class="error-message">Please enter a valid UPI ID (e.g., name@bank).</span>
        </div>
        <div id="paypalForm" class="payment-form">
          <label>PayPal Email</label>
          <input type="email" id="paypalEmail" placeholder="email@example.com" oninput="validateForm()">
          <span id="paypalEmailError" class="error-message">Please enter a valid email address.</span>
        </div>
      </div>
      <div style="display:flex; gap:8px; justify-content:flex-end">
        <button id="payNow" disabled>Pay Now</button>
        <button id="cancelPayment">Cancel</button>
      </div>
    </div>
  </div>
  
  <!-- Success Modal -->
  <div class="success-modal" id="successModal">
    <div class="tick"></div>
    <h2>Payment Successful!</h2>
    <p>Your file is downloading...</p>
  </div>
  
  <!-- Email Status Modal -->
  <div class="modal" id="emailStatusModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Email Status</h2>
        <button class="modal-close" id="closeEmailStatusModal">&times;</button>
      </div>
      <div class="email-status-content">
        <div id="emailStatusIcon" class="email-status-icon loading">
          <i class="ri-loader-4-line"></i>
        </div>
        <h3 id="emailStatusTitle">Sending Email</h3>
        <p id="emailStatusMessage">Please wait while we send your documents...</p>
        <div class="email-status-actions">
          <button id="emailStatusClose" class="primary" style="display:none;">Close</button>
          <button id="emailStatusRetry" class="primary" style="display:none;">Try Again</button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Invoice Modal -->
  <div class="modal" id="invoiceModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Invoice</h2>
        <button class="modal-close" id="closeInvoiceModal">&times;</button>
      </div>
      <div id="invoiceContent" style="padding:20px;">
        <!-- Invoice content will be inserted here -->
      </div>
      <div style="padding:20px; text-align:center;">
        <button id="downloadInvoicePDF" class="primary">Download PDF Invoice</button>
        <button id="printInvoice">Print Invoice</button>
      </div>
    </div>
  </div>
  
  <input id="upload" type="file" accept="image/*,.svg" style="display:none" />

<script>
    
// Initialize EmailJS with your public key
emailjs.init("YOUR_PUBLIC_KEY_HERE"); // Replace with your actual EmailJS public key

// Initialize jsPDF
const { jsPDF } = window.jspdf;

// Updated TEMPLATES array with image paths instead of emojis
const TEMPLATES = [
  {
    name: 'Round Stamp',
    icon: 'image/Round-Stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');
      
      // Outer ring
      const outerRingId = uid('ring');
      state.elements.push({
        type: 'ring',
        id: outerRingId,
        groupId,
        radius: unitToPx(4, 'cm'),
        strokeWidth: 3,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });
      // Inner ring
      const innerRingId = uid('ring');
      state.elements.push({
        type: 'ring',
        id: innerRingId,
        groupId,
        radius: unitToPx(3.8, 'cm'),
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Middle ring
      const middleRingId = uid('ring');
      state.elements.push({
        type: 'ring',
        id: middleRingId,
        groupId,
        radius: unitToPx(2.8, 'cm'),
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Top curved text (Arabic)
      const pathId1 = uid('path');
      const tcId1 = uid('tc');
      state.elements.push({
        type: 'textonpath',
        id: tcId1,
        groupId,
        text: 'ختم البكسل - دبي',
        fontFamily: 'Arial',
        fontSize: 20,
        radius: unitToPx(3.4, 'cm'),
        pathId: pathId1,
        side: 'top',
        letterSpacing: 0,
        color: '#2e3192',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        cx: 260,
        cy: 260,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        offset: 0,
        visible: true
      });

      // Bottom curved text (English)
      const pathId2 = uid('path');
      const tcId2 = uid('tc');
      state.elements.push({
        type: 'textonpath',
        id: tcId2,
        groupId,
        text: 'PIXEL STAMP - DUBAI',
        fontFamily: 'Arial',
        fontSize: 20,
        radius: unitToPx(3.4, 'cm'),
        pathId: pathId2,
        side: 'bottom',
        letterSpacing: 0,
        color: '#2e3192',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        cx: 260,
        cy: 260,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        offset: 0,
        visible: true
      });

      // Center text - License number
      const textId1 = uid('text');
      state.elements.push({
        type: 'text',
        id: textId1,
        groupId,
        text: 'Lic. No. 010101010',
        fontFamily: 'Arial',
        fontSize: 18,
        color: '#2e3192',
        bold: true,
        italic: false,
        x: 260,
        y: 245,
        align: 'center',
        visible: true
      });

      // Center text - Location
      const textId2 = uid('text');
      state.elements.push({
        type: 'text',
        id: textId2,
        groupId,
        text: 'Abu Dhabi - UAE',
        fontFamily: 'Arial',
        fontSize: 18,
        color: '#2e3192',
        bold: true,
        italic: false,
        x: 260,
        y: 275,
        align: 'center',
        visible: true
      });

      // Left star
      const starId1 = uid('star');
      state.elements.push({
        type: 'text',
        id: starId1,
        groupId,
        text: '★',
        fontFamily: 'Arial',
        fontSize: 20,
        color: '#2e3192',
        bold: false,
        italic: false,
        x: 150,
        y: 265,
        align: 'center',
        visible: true
      });

      // Right star
      const starId2 = uid('star');
      state.elements.push({
        type: 'text',
        id: starId2,
        groupId,
        text: '★',
        fontFamily: 'Arial',
        fontSize: 20,
        color: '#2e3192',
        bold: false,
        italic: false,
        x: 370,
        y: 265,
        align: 'center',
        visible: true
      });
      // Select group for editing
      selectGroup(groupId);
      render();
    }
    
    },

  {
    name: 'Square Stamp',
    icon: 'image/squre-stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');
      const rectId = uid('rect');
      const size = unitToPx(4, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: size,
        height: size,
        rx: 20,
        ry: 20,
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });
      const groupId1 = uid('group');
      const rectId1 = uid('rect');
      const size1 = unitToPx(3.8, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId1,
        groupId,
        width: size1,
        height: size1,
        rx: 20,
        ry: 20,
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const tlId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: tlId,
        groupId,
        text: 'Pixel Stamp',
        fontFamily: 'Arial',
        cx: 260,
        cy: 260,
        fontSize: 24,
        letterSpacing: 0,
        color: '#2e3192',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
},
  {
    name: 'Rectangle Stamp',
    icon: 'image/Rectangle-Stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');
      const rectId = uid('rect');
      const w = unitToPx(5, 'cm');
      const h = unitToPx(3, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: w,
        height: h,
        rx: 0,
        ry: 0,
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const groupId2 = uid('group');
      const rectId2 = uid('rect');
      const w2 = unitToPx(4.5, 'cm');
      const h2 = unitToPx(2.5, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId2,
        groupId2,
        width: w2,
        height: h2,
        rx: 0,
        ry: 0,
        strokeWidth: 2,
        stroke: '#2e3192',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const tlId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: tlId,
        groupId,
        text: 'RECTANGLE',
        fontFamily: 'Arial',
        cx: 260,
        cy: 250,
        fontSize: 18,
        letterSpacing: 0,
        color: '#2e3192',
        stroke: 'none',
        strokeWidth: 0,
        bold: false,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      const tl2Id = uid('tl2');
      state.elements.push({
        type: 'textline',
        id: tl2Id,
        groupId,
        text: 'CERTIFIED',
        fontFamily: 'Arial',
        cx: 260,
        cy: 270,
        fontSize: 16,
        letterSpacing: 0,
        color: '#2e3192',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },
  {
    name: 'PAID Stamp',
    icon: 'image/paid-stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');

      // Outer rectangle border
      const rectId = uid('rect');
      const w = unitToPx(5, 'cm');
      const h = unitToPx(2.5, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: w,
        height: h,
        rx: 8,
        ry: 8,
        strokeWidth: 3,
        stroke: '#FF0000',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Main "PAID" text
      const textId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: textId,
        groupId,
        text: 'PAID',
        fontFamily: 'Arial Black, Arial, sans-serif',
        cx: 260,
        cy: 260,
        fontSize: 72,
        letterSpacing: 2,
        color: '#FF0000',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      // Select group and render
      selectGroup(groupId);
      render();
    }
  },
  {
    name: 'Received Date Stamp',
    icon: 'image/recevied-date-stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');

      // Outer rectangle border (full stamp)
      const outerRectId = uid('rect');
      const w = unitToPx(7.5, 'cm');
      const h = unitToPx(5.5, 'cm');
      state.elements.push({
        type: 'rect',
        id: outerRectId,
        groupId,
        width: w,
        height: h,
        rx: 0,
        ry: 0,
        strokeWidth: 3,
        stroke: '#0000FF',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Top text: RECEIVED
      const receivedId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: receivedId,
        groupId,
        text: 'RECEIVED',
        fontFamily: 'Arial Black, Arial, sans-serif',
        cx: 260,
        cy: 200,
        fontSize: 48,
        letterSpacing: 3,
        color: '#0000FF',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      // Bottom text: COMPLETE RELIABLE
      const bottomTextId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: bottomTextId,
        groupId,
        text: 'COMPLETE RELIABLE',
        fontFamily: 'Arial Black, Arial, sans-serif',
        cx: 260,
        cy: 320,
        fontSize: 32,
        letterSpacing: 2,
        color: '#0000FF',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      // Date box (inner rectangle)
      const dateBoxId = uid('rect');
      const boxW = unitToPx(4.8, 'cm');
      const boxH = unitToPx(1.2, 'cm');
      state.elements.push({
        type: 'rect',
        id: dateBoxId,
        groupId,
        width: boxW,
        height: boxH,
        rx: 0,
        ry: 0,
        strokeWidth: 2,
        stroke: '#CCCCCC',
        strokeDasharray: '5,5',  // Dashed line
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Date text: 09 MAY 2023
      const dateTextId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: dateTextId,
        groupId,
        text: '09 MAY 2023',
        fontFamily: 'Arial Black, Arial, sans-serif',
        cx: 260,
        cy: 260,
        fontSize: 28,
        letterSpacing: 1.5,
        color: '#FF0000',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      // Select group and render
      selectGroup(groupId);
      render();
    }
  },
  {
    name: 'Signature Stamp',
    icon: 'image/signature-stamp.png', // Path to your PNG image
    setup: () => {
      const groupId = uid('group');

      // Outer dashed rectangle (red)
      const rectId = uid('rect');
      const w = unitToPx(4.5, 'cm');
      const h = unitToPx(2.2, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: w,
        height: h,
        rx: 0,
        ry: 0,
        strokeWidth: 2,
        stroke: '#FF0000',
        strokeDasharray: '6,4',  // Dashed line: 6px dash, 4px gap
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      // Handwritten-style signature text
      const sigId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: sigId,
        groupId,
        text: 'J. Smith',
        fontFamily: '"Brush Script MT", "Lucida Handwriting", cursive',
        cx: 260,
        cy: 260,
        fontSize: 48,
        letterSpacing: -0.5,
        color: '#000080',  // Navy blue
        stroke: 'none',
        strokeWidth: 0,
        bold: false,
        italic: true,
        rotation: 0,
        lineHeight: 1,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      // Optional: Add a thin underline (simulating pen stroke)
      const lineId = uid('line');
      state.elements.push({
        type: 'line',
        id: lineId,
        groupId,
        x1: 180,
        y1: 275,
        x2: 340,
        y2: 275,
        strokeWidth: 1.5,
        stroke: '#000080',
        visible: true
      });

      // Select group and render
      selectGroup(groupId);
      render();
    }
  }
];

// Updated showTemplates function to use images
function showTemplates(){
  const grid = document.getElementById('templatesGrid');
  grid.innerHTML = '';
  
  TEMPLATES.forEach(tmpl => {
    const card = document.createElement('div');
    card.className = 'template-card';
    
    // Create image element for the template preview
    const img = document.createElement('img');
    img.src = tmpl.icon;
    img.alt = tmpl.name;
    
    const previewDiv = document.createElement('div');
    previewDiv.className = 'template-preview';
    previewDiv.appendChild(img);
    
    card.innerHTML = `
      <div class="template-preview">
        <img src="${tmpl.icon}" alt="${tmpl.name}">
      </div>
      <h4>${tmpl.name}</h4>
      <p>Custom editable</p>
    `;
    
    card.onclick = () => {
      newStamp();
      tmpl.setup();
      templatesModal.classList.remove('show');
    };
    
    grid.appendChild(card);
  });
  
  templatesModal.classList.add('show');
}

// All your existing JavaScript code remains the same
// ...

// Global variables
 document.addEventListener('DOMContentLoaded', () => { }

const svgRoot = document.getElementById('svgRoot')
const contentGroup = document.getElementById('contentGroup')
const defs = document.getElementById('defs')
const layersEl = document.getElementById('layers')
const templatesModal = document.getElementById('templatesModal')
const iconsModal = document.getElementById('iconsModal')
const documentsModal = document.getElementById('documentsModal')
const paymentModal = document.getElementById('paymentModal')
const successModal = document.getElementById('successModal')
const invoiceModal = document.getElementById('invoiceModal')
const emailStatusModal = document.getElementById('emailStatusModal')
const gridGroup = document.getElementById('gridGroup')
let state = { elements: [], selected: null }
let undoStack = [], redoStack = []
let showGrid = false
let gridSize = 10
const currentUnit = 'cm'
const DPI = 132
let zoomLevel = 1
const padding = 10
let fullSize = 520
let fullMinX = 0
let fullMinY = 0
let viewOffsetX = 0
let viewOffsetY = 0
let dragging = false
let attaching = false
let startX, startY, startMouseX, startMouseY
let pendingDownload = null
let uploadedDocuments = {
  companyLicense: null,
  emiratesId: null,
  userEmail: null
}
 )
// Icon categories
const ICON_CATEGORIES = {
  Social: ['facebook-fill','whatsapp-fill', 'twitter-fill', 'instagram-fill', 'linkedin-fill', 'youtube-fill', 'github-fill'],
  Shapes: ['star-fill','circle-fill'],
  // Animals: ['bear-smile-fill', 'evernote-fill', 'dog-fill', 'cat-fill', 'bug-fill', 'fish-fill', 'rabbit-fill', 'ant-fill', 'bee-fill', 'butterfly-fill', 'horse-fill', 'shark-fill', 'spider-fill'],
  // Birds: ['dove-fill','yuque-fill','bluesky-fill', 'penguin-fill', 'bird-fill', 'bird-line']
}

// Icon SVG paths mapping
const ICON_PATHS = {
  'ri-facebook-fill': 'M12.001 2.002c-5.522 0-9.999 4.477-9.999 9.999 0 4.99 3.656 9.126 8.437 9.879v-6.988h-2.54v-2.891h2.54V9.798c0-2.508 1.493-3.891 3.776-3.891 1.094 0 2.24.195 2.24.195v2.459h-1.264c-1.24 0-1.628.772-1.628 1.563v1.875h2.771l-.443 2.891h-2.328v6.988C18.344 21.129 22 16.992 22 12.001c0-5.522-4.477-9.999-9.999-9.999z',
  'ri-whatsapp-fill': 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.262-6.187-3.55-8.444',
  'ri-twitter-fill': 'M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723 10.055 10.055 0 01-3.127 1.184 4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.937 4.937 0 004.604 3.417 9.868 9.868 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63a9.936 9.936 0 002.46-2.548l-.047-.02z',
  'ri-instagram-fill': 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z',
  'ri-linkedin-fill': 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
  'ri-youtube-fill': 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
  'ri-github-fill': 'M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z',
  'ri-star-fill': 'M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z',
  'ri-heart-fill': 'M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402m5.726-20.583c-2.203 0-4.446 1.042-5.726 3.238-1.285-2.206-3.522-3.248-5.719-3.248-3.183 0-6.281 2.187-6.281 6.191 0 4.661 5.571 9.429 12 15.809 6.43-6.38 12-11.148 12-15.809 0-4.011-3.095-6.181-6.274-6.181',
  'ri-circle-fill': 'M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2z'
};

// Utility functions
function unitToPx(value, unit) {
  switch (unit.toLowerCase()) {
    case 'mm': return value * DPI / 25.4
    case 'cm': return value * DPI / 2.54
    default: return value
  }
}

function pxToUnit(px, unit) {
  switch (unit.toLowerCase()) {
    case 'mm': return px * 25.4 / DPI
    case 'cm': return px * 2.54 / DPI
    default: return px
  }
}

function updateViewBox() {
  const viewSize = fullSize / zoomLevel
  const viewX = (fullSize / 2) - viewSize / 2 + fullMinX + viewOffsetX
  const viewY = (fullSize / 2) - viewSize / 2 + fullMinY + viewOffsetY
  svgRoot.setAttribute('viewBox', `${viewX} ${viewY} ${viewSize} ${viewSize}`)
  renderRulers()
}

function renderRulers() {
  const viewSize = fullSize / zoomLevel
  const viewX = (fullSize / 2) - viewSize / 2 + fullMinX + viewOffsetX
  const viewY = (fullSize / 2) - viewSize / 2 + fullMinY + viewOffsetY
  // Horizontal Ruler
  const hRuler = document.getElementById('hRuler')
  if (hRuler) {
    hRuler.setAttribute('viewBox', `${viewX} 0 ${viewSize} 20`)
    hRuler.innerHTML = ''
    const g = document.createElementNS('http://www.w3.org/2000/svg', 'g')
    hRuler.appendChild(g)
    const bottomLine = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    bottomLine.setAttribute('x1', viewX)
    bottomLine.setAttribute('y1', 20)
    bottomLine.setAttribute('x2', viewX + viewSize)
    bottomLine.setAttribute('y2', 20)
    bottomLine.setAttribute('stroke', '#000')
    bottomLine.setAttribute('stroke-width', 0.5)
    g.appendChild(bottomLine)
    const desiredScreenDist = 50
    const tickPx = desiredScreenDist / zoomLevel
    const idealCm = pxToUnit(tickPx, 'cm')
    const magnitude = Math.pow(10, Math.floor(Math.log10(idealCm)))
    const normalized = idealCm / magnitude
    let niceNormalized
    if (normalized < 1.5) niceNormalized = 1
    else if (normalized < 2.5) niceNormalized = 2
    else if (normalized < 7) niceNormalized = 5
    else niceNormalized = 10
    const niceCm = niceNormalized * magnitude
    const nicePx = unitToPx(niceCm, 'cm')
    let startPos = Math.ceil(viewX / nicePx) * nicePx
    for (let pos = startPos; pos < viewX + viewSize; pos += nicePx) {
      const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
      line.setAttribute('x1', pos)
      line.setAttribute('y1', 10)
      line.setAttribute('x2', pos)
      line.setAttribute('y2', 20)
      line.setAttribute('stroke', '#000')
      line.setAttribute('stroke-width', 0.5)
      g.appendChild(line)
      const text = document.createElementNS('http://www.w3.org/2000/svg', 'text')
      text.setAttribute('x', pos)
      text.setAttribute('y', 9)
      text.setAttribute('text-anchor', 'middle')
      text.setAttribute('font-size', 8)
      text.textContent = pxToUnit(pos, 'cm').toFixed(1)
      g.appendChild(text)
    }
  }
  // Vertical Ruler
  const vRuler = document.getElementById('vRuler')
  if (vRuler) {
    vRuler.setAttribute('viewBox', `0 ${viewY} 20 ${viewSize}`)
    vRuler.innerHTML = ''
    const vg = document.createElementNS('http://www.w3.org/2000/svg', 'g')
    vRuler.appendChild(vg)
    const rightLine = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    rightLine.setAttribute('x1', 20)
    rightLine.setAttribute('y1', viewY)
    rightLine.setAttribute('x2', 20)
    rightLine.setAttribute('y2', viewY + viewSize)
    rightLine.setAttribute('stroke', '#000')
    rightLine.setAttribute('stroke-width', 0.5)
    vg.appendChild(rightLine)
    const desiredScreenDist = 50
    const tickPx = desiredScreenDist / zoomLevel
    const idealCm = pxToUnit(tickPx, 'cm')
    const magnitude = Math.pow(10, Math.floor(Math.log10(idealCm)))
    const normalized = idealCm / magnitude
    let niceNormalized
    if (normalized < 1.5) niceNormalized = 1
    else if (normalized < 2.5) niceNormalized = 2
    else if (normalized < 7) niceNormalized = 5
    else niceNormalized = 10
    const niceCm = niceNormalized * magnitude
    const nicePx = unitToPx(niceCm, 'cm')
    let startPos = Math.ceil(viewY / nicePx) * nicePx
    for (let pos = startPos; pos < viewY + viewSize; pos += nicePx) {
      const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
      line.setAttribute('x1', 10)
      line.setAttribute('y1', pos)
      line.setAttribute('x2', 20)
      line.setAttribute('y2', pos)
      line.setAttribute('stroke', '#000')
      line.setAttribute('stroke-width', 0.5)
      vg.appendChild(line)
      const text = document.createElementNS('http://www.w3.org/2000/svg', 'text')
      text.setAttribute('x', 10)
      text.setAttribute('y', pos)
      text.setAttribute('text-anchor', 'middle')
      text.setAttribute('dominant-baseline', 'central')
      text.setAttribute('font-size', 8)
      text.setAttribute('transform', `rotate(-90 ${10} ${pos})`)
      text.textContent = pxToUnit(pos, 'cm').toFixed(1)
      vg.appendChild(text)
    }
  }
}

function renderGrid() {
  gridGroup.innerHTML = ''
  if (!showGrid) return
  const minX = fullMinX
  const minY = fullMinY
  const maxX = minX + fullSize
  const maxY = minY + fullSize
  let startX = Math.ceil(minX / gridSize) * gridSize
  let startY = Math.ceil(minY / gridSize) * gridSize
  for (let x = startX; x <= maxX; x += gridSize) {
    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    line.setAttribute('x1', x)
    line.setAttribute('y1', minY)
    line.setAttribute('x2', x)
    line.setAttribute('y2', maxY)
    line.setAttribute('stroke', '#ddd')
    line.setAttribute('stroke-width', 0.5)
    gridGroup.appendChild(line)
  }
  for (let y = startY; y <= maxY; y += gridSize) {
    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    line.setAttribute('x1', minX)
    line.setAttribute('y1', y)
    line.setAttribute('x2', maxX)
    line.setAttribute('y2', y)
    line.setAttribute('stroke', '#ddd')
    line.setAttribute('stroke-width', 0.5)
    gridGroup.appendChild(line)
  }
}

function calculateOctagonPoints(cx, cy, radius) {
  const sides = 8
  const angle = 2 * Math.PI / sides
  let points = []
  for (let i = 0; i < sides; i++) {
    const x = cx + radius * Math.cos(i * angle - Math.PI / 8)
    const y = cy + radius * Math.sin(i * angle - Math.PI / 8)
    points.push(x + ',' + y)
  }
  return points.join(' ')
}

function generatePathD(shape, side) {
  let d = '';
  const {cx, cy} = shape;
  if (shape.type === 'ring') {
    const r = shape.radius;
    if (side === 'top') {
      d = `M ${cx - r} ${cy} a ${r} ${r} 0 0 0 ${2 * r} 0`;
    } else {
      d = `M ${cx - r} ${cy} a ${r} ${r} 0 0 1 ${2 * r} 0`;
    }
  } else if (shape.type === 'rect' || shape.type === 'square') {
    const width = shape.width || shape.side;
    const height = shape.height || shape.side;
    const x = cx - width / 2;
    const y = cy - height / 2;
    if (side === 'top') {
      d = `M ${x} ${y} H ${x + width}`;
    } else {
      d = `M ${x} ${y + height} H ${x + width}`;
    }
  } else if (shape.type === 'octagon') {
    const pointsStr = calculateOctagonPoints(cx, cy, shape.radius);
    const points = pointsStr.split(' ').map(p => p.split(',').map(Number));
    let pathPoints = points;
    if (side === 'bottom') {
      pathPoints = [points[0], ...points.slice(1).reverse()];
    }
    d = `M ${pathPoints[0][0]} ${pathPoints[0][1]}` + pathPoints.slice(1).map(p => ` L ${p[0]} ${p[1]}`).join('') + ` Z`;
  }
  return d;
}

function uid(prefix = 'el') {
  return `${prefix}-${Math.random().toString(36).substr(2, 9)}`;
}

function selectGroup(groupId) {
  state.selectedGroup = groupId;
}

function saveState(){
  if (state.elements.length > 0 || state.selected !== null) {
    undoStack.push(JSON.stringify(state))
    redoStack=[]
  }
}

function undo(){
  if(undoStack.length){
    redoStack.push(JSON.stringify(state))
    state=JSON.parse(undoStack.pop())
    if (!state.elements) state.elements = []
    render()
  }
}

function redo(){
  if(redoStack.length){
    undoStack.push(JSON.stringify(state))
    state=JSON.parse(redoStack.pop())
    if (!state.elements) state.elements = []
    render()
  }
}

function newStamp(){
  saveState()
  state.elements=[]
  state.selected=null
  contentGroup.innerHTML=''
  defs.innerHTML=''
  render()
}

function addRing(){
  saveState()
  const id=uid('ring')
  const ring={type:'ring',id,radius:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(ring)
  render()
  selectById(id)
}

function addRectangle(){
  saveState()
  const id=uid('rect')
  const rect={type:'rect',id,width:unitToPx(4, 'cm'),height:unitToPx(2, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(rect)
  render()
  selectById(id)
}

function addSquare(){
  saveState()
  const id=uid('square')
  const square={type:'square',id,side:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(square)
  render()
  selectById(id)
}

function addOctagon(){
  saveState()
  const id=uid('octagon')
  const octagon={type:'octagon',id,radius:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(octagon)
  render()
  selectById(id)
}

// NEW: Add Line function
function addLine(){
  saveState()
  const id=uid('line')
  const length = unitToPx(4, 'cm')
  const line={type:'line',id,length,strokeWidth:2,stroke:'#000',cx:260,cy:260,angle:0,visible:true}
  state.elements.push(line)
  render()
  selectById(id)
}

function addTextOnPath(){
  saveState()
  const id=uid('tp')
  const pathId=uid('path')
  let shapeId = null
  let radius = unitToPx(3.8, 'cm')
  let cx = 260, cy = 260
  let rotation = 0
  if (state.selected) {
    const selEl = state.elements.find(x => x.id === state.selected)
    if (['ring', 'rect', 'square', 'octagon'].includes(selEl.type)) {
      shapeId = state.selected
      cx = selEl.cx
      cy = selEl.cy
      rotation = selEl.rotation || 0
      if (selEl.type === 'textonpath') {
        radius = selEl.radius
      }
    }
  }
  const el={type:'textonpath',id,text:'Circular Text',fontFamily:'Arial',fontSize:20,radius,pathId,side:'top',letterSpacing:0,color:'#000',stroke:'none',strokeWidth:0,bold:false,italic:false,rotation,cx,cy,align:'center',transform:'none',decoration:'none',shapeId,offset:0,visible:true}
  state.elements.push(el)
  render()
  selectById(id)
}

function addTextLine(){
  saveState()
  const id=uid('tl')
  const el={type:'textline',id,text:'Sample Text',fontFamily:'Arial',cx:260,cy:260,fontSize:28,letterSpacing:0,color:'#000',stroke:'none',strokeWidth:0,bold:false,italic:false,rotation:0,lineHeight:1.2,align:'center',transform:'none',decoration:'none',visible:true}
  state.elements.push(el)
  render()
  selectById(id)
}

function addIcon(iconClass) {
  saveState()
  const id = uid('icon')
  const el = {type: 'icon', id, iconClass, cx: 260, cy: 260, fontSize: 20, color: '#000000', rotation: 0, visible: true}
  state.elements.push(el)
  render()
  selectById(id)
}

function uploadFile(file){
  saveState()
  const reader=new FileReader()
  if (file.type === 'image/svg+xml') {
    reader.readAsText(file)
  } else {
    reader.readAsDataURL(file)
  }
  reader.onload=e=>{
    const data=e.target.result
    if(file.type==='image/svg+xml'){
      const parser = new DOMParser()
      const svgDoc = parser.parseFromString(data, 'image/svg+xml')
      const svgEl = svgDoc.documentElement
      let width = parseFloat(svgEl.getAttribute('width'))
      let height = parseFloat(svgEl.getAttribute('height'))
      if (isNaN(width) || isNaN(height)) {
        const viewBox = svgEl.getAttribute('viewBox')
        if (viewBox) {
          const [, , vbW, vbH] = viewBox.split(/\s+/).map(Number)
          width = vbW
          height = vbH
        } else {
          width = 240
          height = 240
        }
      }
      const maxSize = 400
      if (width > maxSize || height > maxSize) {
        const scale = maxSize / Math.max(width, height)
        width *= scale
        height *= scale
      }
      const wrapperId=uid('svgwrap')
      const node={type:'embedsvg',id:wrapperId,svgString:data,cx:260,cy:260,width,height,scale:1,visible:true}
      state.elements.push(node)
      render()
      selectById(wrapperId)
    } else {
      const img = new Image()
      img.src = data
      img.onload = () => {
        let width = img.naturalWidth
        let height = img.naturalHeight
        const maxSize = 400
        if (width > maxSize || height > maxSize) {
          const scale = maxSize / Math.max(width, height)
          width *= scale
          height *= scale
        }
        const id=uid('img')
        const node={type:'image',id,href:data,cx:260,cy:260,width,height,visible:true}
        state.elements.push(node)
        render()
        selectById(id)
      }
    }
  }
}

function render(){
  defs.innerHTML=''
  contentGroup.innerHTML=''
  renderGrid()
  if (!document.getElementById('artboardClip')) {
    const clip = document.createElementNS('http://www.w3.org/2000/svg', 'clipPath')
    clip.id = 'artboardClip'
    const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect')
    rect.setAttribute('x', fullMinX)
    rect.setAttribute('y', fullMinY)
    rect.setAttribute('width', fullSize)
    rect.setAttribute('height', fullSize)
    clip.appendChild(rect)
    defs.appendChild(clip)
  }
  contentGroup.setAttribute('clip-path', 'url(#artboardClip)')
  state.elements.forEach(el=>{
    if (!el.visible) return;
    if(el.type==='ring'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const circle=document.createElementNS('http://www.w3.org/2000/svg','circle')
      circle.setAttribute('cx',el.cx)
      circle.setAttribute('cy',el.cy)
      circle.setAttribute('r',el.radius)
      circle.setAttribute('fill',el.fill)
      circle.setAttribute('stroke',el.stroke)
      circle.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(circle)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='rect'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const rect=document.createElementNS('http://www.w3.org/2000/svg','rect')
      rect.setAttribute('x',el.cx - el.width / 2)
      rect.setAttribute('y',el.cy - el.height / 2)
      rect.setAttribute('width',el.width)
      rect.setAttribute('height',el.height)
      rect.setAttribute('fill',el.fill)
      rect.setAttribute('stroke',el.stroke)
      rect.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(rect)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='square'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const rect=document.createElementNS('http://www.w3.org/2000/svg','rect')
      rect.setAttribute('x',el.cx - el.side / 2)
      rect.setAttribute('y',el.cy - el.side / 2)
      rect.setAttribute('width',el.side)
      rect.setAttribute('height',el.side)
      rect.setAttribute('fill',el.fill)
      rect.setAttribute('stroke',el.stroke)
      rect.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(rect)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='octagon'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const polygon=document.createElementNS('http://www.w3.org/2000/svg','polygon')
      const points = calculateOctagonPoints(el.cx, el.cy, el.radius)
      polygon.setAttribute('points',points)
      polygon.setAttribute('fill',el.fill)
      polygon.setAttribute('stroke',el.stroke)
      polygon.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(polygon)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    // NEW: Render line element
    if(el.type==='line'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.angle || 0} ${el.cx} ${el.cy})`)
      const line=document.createElementNS('http://www.w3.org/2000/svg','line')
      line.setAttribute('x1', el.cx - el.length/2)
      line.setAttribute('y1', el.cy)
      line.setAttribute('x2', el.cx + el.length/2)
      line.setAttribute('y2', el.cy)
      line.setAttribute('stroke', el.stroke)
      line.setAttribute('stroke-width', el.strokeWidth)
      g.appendChild(line)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='textonpath'){
      let d = ''
      let effCx = el.cx, effCy = el.cy, effRotation = el.rotation || 0
      let effRadius = el.radius
      let side = el.side
      let shape = null
      if (el.shapeId) {
        shape = state.elements.find(x=>x.id===el.shapeId)
        if (shape) {
          effCx = shape.cx
          effCy = shape.cy
          effRotation = shape.rotation || 0
          if (shape.type === 'ring') {
            effRadius = shape.radius
          }
        }
      }
      const r = effRadius
      const isFull = el.align === 'full'
      const isCircle = shape ? shape.type === 'ring' : true
      const isRectOrSquare = shape ? (shape.type === 'rect' || shape.type === 'square') : false
      if (isCircle) {
        const sweep = side === 'top' ? 0 : 1
        if (isFull) {
          const epsilon = side === 'top' ? -0.0001 : 0.0001
          d = `M ${effCx + r} ${effCy} a ${r} ${r} 0 1 ${sweep} ${epsilon} 0`
        } else {
          d = `M ${effCx - r} ${effCy} a ${r} ${r} 0 0 ${sweep} ${2*r} 0`
        }
      } else if (isRectOrSquare) {
        const width = shape.width || shape.side
        const height = shape.height || shape.side
        const x = effCx - width / 2
        const y = effCy - height / 2
        if (isFull) {
          d = generatePathD(shape, side) // full closed
        } else {
          if (side === 'top') {
            d = `M ${x} ${y} H ${x + width}`
          } else {
            d = `M ${x} ${y + height} H ${x + width}`
          }
        }
      } else {
        d = generatePathD(shape, side)
      }
      if (!d) return;
      const path=document.createElementNS('http://www.w3.org/2000/svg','path')
      path.setAttribute('id',el.pathId)
      path.setAttribute('d',d)
      defs.appendChild(path)
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${effRotation} ${effCx} ${effCy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      const text=document.createElementNS('http://www.w3.org/2000/svg','text')
      text.setAttribute('text-anchor','middle')
      text.setAttribute('dominant-baseline','middle')
      text.style.fontSize=el.fontSize+'px'
      text.style.fontFamily=el.fontFamily || 'Arial'
      text.style.letterSpacing=el.letterSpacing+'px'
      text.style.fill=el.color
      text.style.stroke=el.stroke
      text.style.strokeWidth=el.strokeWidth+'px'
      text.style.fontWeight=el.bold?'bold':'normal'
      text.style.fontStyle=el.italic?'italic':'normal'
      text.style.textTransform=el.transform || 'none'
      text.style.textDecoration=el.decoration || 'none'
      const textPath=document.createElementNS('http://www.w3.org/2000/svg','textPath')
      textPath.setAttributeNS('http://www.w3.org/1999/xlink','href','#'+el.pathId)
      const baseOffset = el.align === 'center' ? 50 : el.align === 'left' ? 0 : el.align === 'right' ? 100 : 0;
      const offset = isFull ? el.offset : baseOffset + (el.offset || 0)
      textPath.setAttribute('startOffset', offset + '%')
      const anchor = el.align === 'center' ? 'middle' : el.align === 'right' ? 'end' : el.align === 'left' ? 'start' : 'start'
      textPath.setAttribute('text-anchor', anchor)
      textPath.textContent=el.text
      text.appendChild(textPath)
      g.appendChild(text)
      contentGroup.appendChild(g)
      if (isFull) {
        text.style.letterSpacing = '0px'
        const pathLength = path.getTotalLength()
        const textLength = textPath.getComputedTextLength()
        if (el.text.length > 1 && textLength > 0) {
          const newSpacing = (pathLength - textLength) / (el.text.length - 1)
          text.style.letterSpacing = newSpacing + 'px'
          el.letterSpacing = newSpacing
        }
      }
    }
    if(el.type==='textline'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation||0} ${el.cx} ${el.cy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      const text=document.createElementNS('http://www.w3.org/2000/svg','text')
      text.setAttribute('x',el.cx)
      text.setAttribute('y',el.cy)
      text.setAttribute('text-anchor', el.align === 'left' ? 'start' : el.align === 'right' ? 'end' : 'middle')
      text.setAttribute('dominant-baseline','middle')
      text.style.fontSize=el.fontSize+'px'
      text.style.fontFamily=el.fontFamily || 'Arial'
      text.style.letterSpacing=el.letterSpacing+'px'
      text.style.fill=el.color
      text.style.stroke=el.stroke
      text.style.strokeWidth=el.strokeWidth+'px'
      text.style.fontWeight=el.bold?'bold':'normal'
      text.style.fontStyle=el.italic?'italic':'normal'
      text.style.textTransform=el.transform || 'none'
      text.style.textDecoration=el.decoration || 'none'
      const lines = el.text.split('\n')
      lines.forEach((line, index) => {
        const tspan = document.createElementNS('http://www.w3.org/2000/svg', 'tspan')
        tspan.setAttribute('x', el.cx)
        tspan.setAttribute('dy', index > 0 ? `${el.lineHeight * el.fontSize}px` : '0')
        tspan.textContent = line
        text.appendChild(tspan)
      })
      g.appendChild(text)
      contentGroup.appendChild(g)
    }
    if(el.type==='icon'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation||0} ${el.cx} ${el.cy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      
      // Create SVG path for the icon instead of foreignObject
      const size = el.fontSize;
      const pathData = ICON_PATHS[el.iconClass];
      
      if (pathData) {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', pathData);
        path.setAttribute('fill', el.color);
        path.setAttribute('transform', `translate(${el.cx - size/2}, ${el.cy - size/2}) scale(${size / 24})`);
        g.appendChild(path);
      } else {
        // Fallback: use text element for unsupported icons
        const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
        text.setAttribute('x', el.cx);
        text.setAttribute('y', el.cy);
        text.setAttribute('text-anchor', 'middle');
        text.setAttribute('dominant-baseline', 'middle');
        text.setAttribute('font-size', size + 'px');
        text.setAttribute('fill', el.color);
        text.textContent = '?';
        g.appendChild(text);
      }
      
      contentGroup.appendChild(g);
    }
    if(el.type==='image'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const img=document.createElementNS('http://www.w3.org/2000/svg','image')
      img.setAttribute('href',el.href)
      img.setAttribute('x',el.cx - el.width / 2)
      img.setAttribute('y',el.cy - el.height / 2)
      img.setAttribute('width',el.width)
      img.setAttribute('height',el.height)
      g.appendChild(img)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='embedsvg'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy}) scale(${el.scale}) translate(${-el.width/2 + el.cx/el.scale} ${-el.height/2 + el.cy/el.scale})`)
      const foreign=document.createElementNS('http://www.w3.org/2000/svg','foreignObject')
      foreign.setAttribute('x',0)
      foreign.setAttribute('y',0)
      foreign.setAttribute('width',el.width)
      foreign.setAttribute('height',el.height)
      const div=document.createElement('div')
      div.setAttribute('xmlns','http://www.w3.org/1999/xhtml')
      div.innerHTML=el.svgString
      foreign.appendChild(div)
      g.appendChild(foreign)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
  })

  attachInteractivity()
  fullSize = unitToPx(10, 'cm') // Ensure 10x10cm artboard
  fullMinX = 0
  fullMinY = 0
  svgRoot.setAttribute('width', fullSize)
  svgRoot.setAttribute('height', fullSize)
  let watermarkGroup = document.getElementById('watermarkGroup');
  if (!watermarkGroup) {
    watermarkGroup = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    watermarkGroup.id = 'watermarkGroup';
    svgRoot.insertBefore(watermarkGroup, contentGroup);
  }
  watermarkGroup.innerHTML = '';
  let pattern = defs.querySelector('#watermarkPattern');
  if (!pattern) {
    pattern = document.createElementNS('http://www.w3.org/2000/svg', 'pattern');
    pattern.id = 'watermarkPattern';
    defs.appendChild(pattern);
  }
  pattern.innerHTML = '';
  pattern.setAttribute('patternUnits', 'userSpaceOnUse');
  pattern.setAttribute('width', '500');
  pattern.setAttribute('height', '500');
  pattern.setAttribute('patternTransform', 'rotate(-45)');
  const patText = document.createElementNS('http://www.w3.org/2000/svg', 'text');
  patText.setAttribute('x', '150');
  patText.setAttribute('y', '150');
  patText.setAttribute('x', '80');
  patText.setAttribute('font-size', '25');
  patText.setAttribute('fill', 'rgba(0,0,0,0.1)');
  patText.setAttribute('text-anchor', 'middle');
  patText.setAttribute('dominant-baseline', 'middle');
  patText.textContent = 'PIXEL STAMP';
  pattern.appendChild(patText);
  const wmRect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
  wmRect.setAttribute('x', fullMinX);
  wmRect.setAttribute('y', fullMinY);
  wmRect.setAttribute('width', fullSize);
  wmRect.setAttribute('height', fullSize);
  wmRect.setAttribute('fill', 'url(#watermarkPattern)');
  watermarkGroup.appendChild(wmRect);
  updateViewBox()
  renderLayers()
}

function attachInteractivity(){
  const items = contentGroup.querySelectorAll('[data-id]')
  items.forEach(node => {
    const newNode = node.cloneNode(true)
    node.parentNode.replaceChild(newNode, node)
    newNode.onclick = e => {
      e.stopPropagation()
      const id = newNode.getAttribute('data-id')
      const clickedEl = state.elements.find(x => x.id === id)
      if (attaching && clickedEl && ['ring', 'rect', 'square', 'octagon','line'].includes(clickedEl.type)) {
        const selectedEl = state.elements.find(x => x.id === state.selected)
        if (selectedEl && selectedEl.type === 'ring') {
          selectedEl.shapeId = id
          delete selectedEl.cx
          delete selectedEl.cy
          delete selectedEl.rotation
          if (clickedEl.type !== 'ring') {
            delete selectedEl.radius
          }
          attaching = false
          document.body.style.cursor = 'default'
          render()
        }
      } else {
        selectById(id)
      }
    }
    const el = state.elements.find(x => x.id === newNode.getAttribute('data-id'))
    if (!(el.type === 'textonpath' && el.shapeId)) {
      newNode.addEventListener('mousedown', e => {
        selectById(newNode.getAttribute('data-id'))
        saveState()
        dragging = true
        document.body.style.cursor = 'move'
        const pt = svgRoot.createSVGPoint()
        pt.x = e.clientX
        pt.y = e.clientY
        const svgP = pt.matrixTransform(svgRoot.getScreenCTM().inverse())
        startMouseX = svgP.x
        startMouseY = svgP.y
        const el = state.elements.find(x => x.id === state.selected)
        startX = el.cx
        startY = el.cy
        e.stopPropagation()
      })
    }
  })
}

document.addEventListener('mousemove', e => {
  if (dragging) {
    const pt = svgRoot.createSVGPoint()
    pt.x = e.clientX
    pt.y = e.clientY
    const svgP = pt.matrixTransform(svgRoot.getScreenCTM().inverse())
    const dx = svgP.x - startMouseX
    const dy = svgP.y - startMouseY
    const el = state.elements.find(x => x.id === state.selected)
    el.cx = startX + dx
    el.cy = startY + dy
    render()
  }
})

document.addEventListener('mouseup', () => {
  if (dragging) {
    dragging = false
    document.body.style.cursor = 'default'
  }
})

function renderLayers(){
  layersEl.querySelectorAll('.item')?.forEach(n=>n.remove())
  for(let i=state.elements.length-1;i>=0;i--){
    const el=state.elements[i]
    const div=document.createElement('div')
    div.className='item'+(state.selected===el.id?' active':'')
    div.innerHTML=`<div>${el.type} <small>${el.id.slice(-4)}</small></div>
      <div style='display:flex;gap:4px'>
        <button data-action='toggle' data-id='${el.id}'><i class="ri-eye${el.visible ? '' : '-off'}-line"></i></button>
        <button data-action='up' data-id='${el.id}'>↑</button>
        <button data-action='down' data-id='${el.id}'>↓</button>
        <button data-action='dup' data-id='${el.id}'><i class="ri-file-copy-line"></i></button>
        <button data-action='del' data-id='${el.id}'>×</button>
      </div>`
    layersEl.appendChild(div)
    div.onclick=()=>selectById(el.id)
  }
  layersEl.querySelectorAll('button').forEach(b=>{
    b.onclick=e=>{
      e.stopPropagation()
      saveState()
      const id=b.getAttribute('data-id')
      const action=b.getAttribute('data-action')
      const idx=state.elements.findIndex(x=>x.id===id)
      if(idx===-1)return
      if(action==='up'&&idx<state.elements.length-1){
        const [item]=state.elements.splice(idx,1)
        state.elements.splice(idx+1,0,item)
      }
      if(action==='down'&&idx>0){
        const [item]=state.elements.splice(idx,1)
        state.elements.splice(idx-1,0,item)
      }
      if(action ==='dup'){
        const originalElement = state.elements[idx]
        if (!originalElement) {
          console.warn('No element found set at index:', idx);
          return;
        }
        const duplicatedElement = {
          ...originalElement,
          id: uid(originalElement.type)
        };
        state.elements.splice(idx + 1, 0, duplicatedElement);
      }
      if(action==='del'){
        state.elements.splice(idx,1)
        if(state.selected===id)state.selected=null
      }
      if(action==='toggle'){
        const el = state.elements.find(x=>x.id===id)
        el.visible = !el.visible
      }
      render()
    }
  })
}

function selectById(id){
  state.selected=id
  const el=state.elements.find(x=>x.id===id)
  const contentDiv = document.getElementById('content').parentNode
  const fontFamilyDiv = document.getElementById('fontFamily').parentNode
  const alignDiv = document.getElementById('alignDiv')
  const transformDiv = document.getElementById('transformDiv')
  const decorationDiv = document.getElementById('decorationDiv')
  const fontSizeDiv = document.getElementById('fontSize').parentNode
  const letterSpacingDiv = document.getElementById('letterSpacing').parentNode
  const strokeWidthDiv = document.getElementById('strokeWidth').parentNode
  const primarySizeDiv = document.getElementById('primarySize')
  const secondarySizeDiv = document.getElementById('secondarySize')
  const lineHeightDiv = document.getElementById('lineHeightDiv')
  const rotationDiv = document.getElementById('rotationDiv')
  const textSideDiv = document.getElementById('textSideDiv')
  const offsetDiv = document.getElementById('offsetDiv')
  const attachDiv = document.getElementById('attachDiv')
  const fillGroup = document.getElementById('fillGroup')
  const formatBtns = document.querySelector('.format-btns')
  const textColorGroup = document.getElementById('textColor').parentNode.parentNode
  const strokeColorGroup = document.getElementById('strokeColor').parentNode.parentNode
  const lineControls = document.getElementById('lineControls')
  
  // Reset all controls visibility
  contentDiv.style.display = 'block'
  fontFamilyDiv.style.display = 'block'
  alignDiv.style.display = 'none'
  transformDiv.style.display = 'none'
  decorationDiv.style.display = 'none'
  fontSizeDiv.style.display = 'block'
  letterSpacingDiv.style.display = 'block'
  strokeWidthDiv.style.display = 'block'
  primarySizeDiv.style.display = 'block'
  secondarySizeDiv.style.display = 'none'
  lineHeightDiv.style.display = 'none'
  rotationDiv.style.display = 'block'
  textSideDiv.style.display = 'none'
  offsetDiv.style.display = 'none'
  attachDiv.style.display = 'none'
  fillGroup.style.display = 'none'
  formatBtns.style.display = 'flex'
  textColorGroup.style.display = 'block'
  strokeColorGroup.style.display = 'block'
  lineControls.classList.remove('active')
  
  fontSizeDiv.querySelector('label').textContent = 'Font size (px)'
  textColorGroup.querySelector('label').textContent = 'Text Color'
  document.getElementById('content').value=el.text||''
  document.getElementById('fontSize').value=el.fontSize||24
  document.getElementById('fontFamily').value=el.fontFamily||'Arial'
  document.getElementById('strokeWidth').value=el.strokeWidth||0
  document.getElementById('letterSpacing').value=el.letterSpacing||0
  document.getElementById('textRotation').value=el.rotation||0
  document.getElementById('textColor').value=el.color||'#000000'
  document.getElementById('strokeColor').value=el.stroke||'#000000'
  document.getElementById('boldBtn').style.fontWeight=el.bold?'bold':'normal'
  document.getElementById('italicBtn').style.fontStyle=el.italic?'italic':'normal'
  const unit = currentUnit
  const primaryLabel = document.getElementById('primaryLabel')
  const secondaryLabel = document.getElementById('secondaryLabel')
  const offsetLabel = document.getElementById('offsetLabel')
  let primaryVal, secondaryVal, primaryMin, primaryMax, primaryStep
  if (el.type === 'embedsvg') {
    primaryLabel.textContent = 'Scale'
    primaryVal = el.scale
    primaryMin = 0.1
    primaryMax = 3
    primaryStep = 0.1
    contentDiv.style.display = 'none'
    fontFamilyDiv.style.display = 'none'
    fontSizeDiv.style.display = 'none'
    letterSpacingDiv.style.display = 'none'
    strokeWidthDiv.style.display = 'none'
    textColorGroup.style.display = 'none'
    strokeColorGroup.style.display = 'none'
    formatBtns.style.display = 'none'
  } else {
    primaryMin = 1
    primaryStep = 0.1
    let physicalMaxCm = 10
    if (['ring', 'octagon', ].includes(el.type) || (el.type === 'textonpath' && primaryLabel.textContent.includes('Radius'))) {
      physicalMaxCm = 5
    }
    primaryMax = physicalMaxCm
    switch(el.type){
      case 'ring':
      case 'octagon':
        primaryLabel.textContent = `Radius (cm)`
        primaryVal = pxToUnit(el.radius, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'rect':
        primaryLabel.textContent = `Width (cm)`
        secondaryLabel.textContent = `Height (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.width, unit)
        secondaryVal = pxToUnit(el.height, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'square':
        primaryLabel.textContent = `Side (cm)`
        primaryVal = pxToUnit(el.side, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'image':
        primaryLabel.textContent = `Width (cm)`
        secondaryLabel.textContent = `Height (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.width, unit)
        secondaryVal = pxToUnit(el.height, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        strokeWidthDiv.style.display = 'none'
        textColorGroup.style.display = 'none'
        strokeColorGroup.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'textonpath':
        alignDiv.style.display = 'block'
        transformDiv.style.display = 'block'
        decorationDiv.style.display = 'block'
        offsetDiv.style.display = 'block'
        attachDiv.style.display = 'block'
        document.getElementById('textAlign').value = el.align || 'center'
        document.getElementById('textTransform').value = el.transform || 'none'
        document.getElementById('textDecoration').value = el.decoration || 'none'
        document.getElementById('textOffset').value = el.offset || 0
        offsetLabel.textContent = el.align === 'full' ? 'Start Position (%)' : 'Offset (%)'
        if (el.shapeId) {
          document.getElementById('attachBtn').style.display = 'none'
          document.getElementById('detachBtn').style.display = 'block'
          const shape = state.elements.find(x=>x.id===el.shapeId)
          textSideDiv.style.display = 'block'
          document.getElementById('textSide').value = el.side || 'top'
          if (shape.type === 'ring') {
            primarySizeDiv.style.display = 'block'
            primaryLabel.textContent = `Text Radius (cm)`
            primaryVal = pxToUnit(el.radius, unit)
            secondarySizeDiv.style.display = 'none'
            rotationDiv.style.display = 'none'
          } else {
            primarySizeDiv.style.display = 'none'
            secondarySizeDiv.style.display = 'none'
            rotationDiv.style.display = 'none'
          }
        } else {
          document.getElementById('attachBtn').style.display = 'block'
          document.getElementById('detachBtn').style.display = 'none'
          primarySizeDiv.style.display = 'block'
          primaryLabel.textContent = `Radius (cm)`
          primaryVal = pxToUnit(el.radius, unit)
          rotationDiv.style.display = 'block'
          textSideDiv.style.display = 'block'
          document.getElementById('textSide').value = el.side || 'top'
        }
        break
      case 'textline':
        lineHeightDiv.style.display = 'block'
        document.getElementById('lineHeight').value = el.lineHeight || 1.2
        alignDiv.style.display = 'block'
        transformDiv.style.display = 'block'
        decorationDiv.style.display = 'block'
        document.getElementById('textAlign').value = el.align || 'center'
        document.getElementById('textTransform').value = el.transform || 'none'
        document.getElementById('textDecoration').value = el.decoration || 'none'
        primarySizeDiv.style.display = 'none'
        break
      case 'icon':
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        strokeWidthDiv.style.display = 'none'
        primarySizeDiv.style.display = 'none'
        secondarySizeDiv.style.display = 'none'
        lineHeightDiv.style.display = 'none'
        textSideDiv.style.display = 'none'
        offsetDiv.style.display = 'none'
        attachDiv.style.display = 'none'
        fillGroup.style.display = 'none'
        formatBtns.style.display = 'none'
        strokeColorGroup.style.display = 'none'
        fontSizeDiv.querySelector('label').textContent = 'Icon Size (px)'
        textColorGroup.querySelector('label').textContent = 'Icon Color'
        document.getElementById('fontSize').value = el.fontSize
        document.getElementById('textColor').value = el.color
        break
      // NEW: Line controls
      case 'line':
        lineControls.classList.add('active')
        primarySizeDiv.style.display = 'none'
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        textColorGroup.style.display = 'none'
        strokeColorGroup.style.display = 'block'
        strokeColorGroup.querySelector('label').textContent = 'Line Color'
        
        document.getElementById('lineLength').value = pxToUnit(el.length, unit).toFixed(2)
        document.getElementById('lineAngle').value = el.angle || 0
        break
    }
  }
  document.getElementById('radius').min = primaryMin
  document.getElementById('radius').max = primaryMax
  document.getElementById('radius').step = primaryStep
  document.getElementById('radius').value = primaryVal ? primaryVal.toFixed(2) : ''
  if (secondarySizeDiv.style.display !== 'none') {
    let secondaryPhysicalMaxCm = physicalMaxCm
    if (['rect', 'image'].includes(el.type)) {
      secondaryPhysicalMaxCm = 10
    }
    let secondaryMax = secondaryPhysicalMaxCm
    document.getElementById('secondarySizeInput').min = primaryMin
    document.getElementById('secondarySizeInput').max = secondaryMax
    document.getElementById('secondarySizeInput').step = primaryStep
    document.getElementById('secondarySizeInput').value = secondaryVal ? secondaryVal.toFixed(2) : ''
  }
  const shapeTypes = ['ring', 'rect', 'square', 'octagon']
  if (shapeTypes.includes(el.type)) {
    fillGroup.style.display = 'flex'
    document.getElementById('enableFill').checked = el.fill !== 'none'
    document.getElementById('fillColor').value = el.fill !== 'none' ? el.fill : '#ffffff'
    document.getElementById('fillColor').disabled = el.fill === 'none'
    textColorGroup.style.display = 'none'
    strokeColorGroup.style.display = 'block'
    strokeColorGroup.querySelector('label').textContent = 'Stroke Color'
    contentDiv.style.display = 'none'
    fontFamilyDiv.style.display = 'none'
    fontSizeDiv.style.display = 'none'
    letterSpacingDiv.style.display = 'none'
    formatBtns.style.display = 'none'
  }
  renderLayers()
}

function updateElement(prop,val){
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  if(prop==='primarySize'){
    if(el.type==='embedsvg'){
      el.scale = val
    } else if (el.type === 'textonpath') {
      val = unitToPx(val, currentUnit)
      el.radius = val
    } else {
      val = unitToPx(val, currentUnit)
      switch(el.type){
        case 'ring':
        case 'octagon':
          el.radius = val
          break
        case 'rect':
          el.width = val
          break
        case 'square':
          el.side = val
          break
        case 'image':
          el.width = val
          break
      }
    }
  } else if(prop==='secondarySize'){
    val = unitToPx(val, currentUnit)
    switch(el.type){
      case 'rect':
        el.height = val
        break
      case 'image':
        el.height = val
        break
    }
  } else if(prop==='strokeWidth'){
    el.strokeWidth = val
  } else if(prop==='rotation'){
    el.rotation = val
  } else if(prop==='letterSpacing'){
    el.letterSpacing = val
  } else if(prop==='fontSize'){
    el.fontSize = val
  } else if(prop==='fontFamily'){
    el.fontFamily = val
  } else if(prop==='text'){
    el.text = val
  } else if(prop==='color'){
    el.color = val
  } else if(prop==='stroke'){
    el.stroke = val
  } else if(prop==='fill'){
    el.fill = val
  } else if(prop==='lineHeight'){
    el.lineHeight = val
  } else if(prop==='side'){
    el.side = val
  } else if(prop==='align'){
    el.align = val
  } else if(prop==='transform'){
    el.transform = val
  } else if(prop==='decoration'){
    el.decoration = val
  } else if(prop==='offset'){
    el.offset = val
  } else if(prop==='lineLength'){
    // NEW: Update line length
    val = unitToPx(val, currentUnit)
    el.length = val
  } else if(prop==='lineAngle'){
    // NEW: Update line angle
    el.angle = val
  }
  render()
}

function showIconsModal() {
  const modal = document.getElementById('iconsModal')
  modal.classList.add('show')
  const tabs = document.getElementById('categoryTabs')
  tabs.innerHTML = ''
  const grid = document.getElementById('iconsGrid')
  let activeCat = Object.keys(ICON_CATEGORIES)[0]
  function showCategory(cat) {
    grid.innerHTML = ''
    ICON_CATEGORIES[cat].forEach(icon => {
      const card = document.createElement('div')
      card.className = 'template-card'
      card.innerHTML = `<div class="template-preview"><i class="ri-${icon}"></i></div><h3>${icon.split('-')[0]}</h3>`
      card.onclick = () => {
        addIcon(`ri-${icon}`)
        modal.classList.remove('show')
      }
      grid.appendChild(card)
    })
  }
  Object.keys(ICON_CATEGORIES).forEach(cat => {
    const btn = document.createElement('button')
    btn.textContent = cat
    btn.onclick = () => {
      tabs.querySelectorAll('button').forEach(b => b.classList.remove('primary'))
      btn.classList.add('primary')
      showCategory(cat)
    }
    tabs.appendChild(btn)
  })
  tabs.firstChild.classList.add('primary')
  showCategory(activeCat)
}

// Zoom functionality
document.getElementById('zoomIn').addEventListener('click', () => {
  zoomLevel = Math.min(zoomLevel * 1.2, 5)
  updateViewBox()
})

document.getElementById('zoomOut').addEventListener('click', () => {
  zoomLevel = Math.max(zoomLevel / 1.2, 0.2)
  updateViewBox()
})

document.getElementById('resetView').addEventListener('click', () => {
  zoomLevel = 1
  viewOffsetX = 0
  viewOffsetY = 0
  updateViewBox()
})

// Document Upload Functions
function showDocumentsModal(format) {
  pendingDownload = format
  documentsModal.classList.add('show')
  
  // Reset form
  document.getElementById('companyLicense').value = '';
  document.getElementById('emiratesId').value = '';
  document.getElementById('userEmail').value = '';
  document.getElementById('companyStatus').textContent = '';
  document.getElementById('emiratesStatus').textContent = '';
  document.getElementById('emailError').style.display = 'none';
  document.getElementById('continueToPayment').disabled = true;
  
  uploadedDocuments = {
    companyLicense: null,
    emiratesId: null,
    userEmail: null
  };
}

function validateDocumentUpload() {
  const companyFile = document.getElementById('companyLicense').files[0];
  const emiratesFile = document.getElementById('emiratesId').files[0];
  const userEmail = document.getElementById('userEmail').value;
  const emailError = document.getElementById('emailError');
  
  // Check if both documents are uploaded
  let documentsValid = true;
  
  if (companyFile) {
    if (companyFile.type !== 'application/pdf') {
      document.getElementById('companyStatus').textContent = 'Please upload a PDF file';
      document.getElementById('companyStatus').className = 'file-info error';
      documentsValid = false;
    } else {
      document.getElementById('companyStatus').textContent = '✓ Company License uploaded';
      document.getElementById('companyStatus').className = 'file-info';
      uploadedDocuments.companyLicense = companyFile;
    }
  } else {
    document.getElementById('companyStatus').textContent = '';
    documentsValid = false;
  }
  
  if (emiratesFile) {
    if (emiratesFile.type !== 'application/pdf') {
      document.getElementById('emiratesStatus').textContent = 'Please upload a PDF file';
      document.getElementById('emiratesStatus').className = 'file-info error';
      documentsValid = false;
    } else {
      document.getElementById('emiratesStatus').textContent = '✓ Emirates ID uploaded';
      document.getElementById('emiratesStatus').className = 'file-info';
      uploadedDocuments.emiratesId = emiratesFile;
    }
  } else {
    document.getElementById('emiratesStatus').textContent = '';
    documentsValid = false;
  }
  
  // Check if email is valid
  let emailValid = false;
  if (userEmail) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailRegex.test(userEmail)) {
      emailError.style.display = 'none';
      uploadedDocuments.userEmail = userEmail;
      emailValid = true;
    } else {
      emailError.style.display = 'block';
      emailValid = false;
    }
  } else {
    emailError.style.display = 'block';
    emailValid = false;
  }
  
  // Enable continue button if all validations pass
  document.getElementById('continueToPayment').disabled = !(documentsValid && emailValid);
}

// Updated sendDocumentsToEmail function with improved email status handling
function sendDocumentsToEmail() {
  // Show email status modal
  const emailStatusModal = document.getElementById('emailStatusModal');
  const emailStatusIcon = document.getElementById('emailStatusIcon');
  const emailStatusTitle = document.getElementById('emailStatusTitle');
  const emailStatusMessage = document.getElementById('emailStatusMessage');
  const emailStatusClose = document.getElementById('emailStatusClose');
  const emailStatusRetry = document.getElementById('emailStatusRetry');
  
  emailStatusModal.classList.add('show');
  emailStatusIcon.className = 'email-status-icon loading';
  emailStatusIcon.innerHTML = '<i class="ri-loader-4-line"></i>';
  emailStatusTitle.textContent = 'Sending Email';
  emailStatusMessage.textContent = 'Please wait while we send your documents...';
  emailStatusClose.style.display = 'none';
  emailStatusRetry.style.display = 'none';
  
  // Prepare email data
  const emailData = {
    user_email: uploadedDocuments.userEmail,
    company_license_name: uploadedDocuments.companyLicense ? uploadedDocuments.companyLicense.name : 'Not provided',
    emirates_id_name: uploadedDocuments.emiratesId ? uploadedDocuments.emiratesId.name : 'Not provided',
    timestamp: new Date().toLocaleString(),
    order_id: 'PS-' + Date.now().toString().slice(-6)
  };
  
  // Send email using EmailJS
  emailjs.send('YOUR_SERVICE_ID', 'YOUR_TEMPLATE_ID', emailData)
    .then(function(response) {
      console.log('Email sent successfully:', response);
      
      // Update status modal
      emailStatusIcon.className = 'email-status-icon success';
      emailStatusIcon.innerHTML = '<i class="ri-checkbox-circle-fill"></i>';
      emailStatusTitle.textContent = 'Email Sent Successfully!';
      emailStatusMessage.textContent = `Documents have been sent to thamizhxd@gmail.com from ${uploadedDocuments.userEmail}. You will receive a confirmation email shortly.`;
      emailStatusClose.style.display = 'block';
      emailStatusRetry.style.display = 'none';
      
      // Also send a confirmation email to the user
      const userConfirmationData = {
        user_email: uploadedDocuments.userEmail,
        order_id: emailData.order_id,
        timestamp: emailData.timestamp
      };
      
      return emailjs.send('YOUR_SERVICE_ID', 'YOUR_USER_CONFIRMATION_TEMPLATE_ID', userConfirmationData);
    })
    .then(function(response) {
      console.log('Confirmation email sent successfully:', response);
      
      // Show payment modal after documents are sent
      setTimeout(() => {
        emailStatusModal.classList.remove('show');
        showPaymentModal();
      }, 3000);
    })
    .catch(function(error) {
      console.error('Failed to send email:', error);
      
      // Update status modal with error
      emailStatusIcon.className = 'email-status-icon error';
      emailStatusIcon.innerHTML = '<i class="ri-error-warning-fill"></i>';
      emailStatusTitle.textContent = 'Email Sending Failed';
      emailStatusMessage.textContent = 'There was an error sending your documents. Please try again or contact support.';
      emailStatusClose.style.display = 'block';
      emailStatusRetry.style.display = 'block';
    });
}

// Payment functions
function updateTotal() {
  const type = document.getElementById('productType').value
  let amount = type === 'design' ? 52.05 : 105
  document.getElementById('totalAmount').textContent = `Total: ${amount} AED`
}

function showPaymentModal() {
  paymentModal.classList.add('show')
  const productSelect = document.getElementById('productType')
  if (pendingDownload === 'print') {
    productSelect.value = 'design_stamp'
  } else {
    productSelect.value = 'design'
  }
  updateTotal()
  showPaymentForm(document.getElementById('paymentMethod').value)
  validateForm()
  
  // Update the uploaded documents section
  const uploadedDocumentsEl = document.getElementById('uploadedDocuments');
  uploadedDocumentsEl.innerHTML = `
    <p><strong>Company License:</strong> ${uploadedDocuments.companyLicense ? uploadedDocuments.companyLicense.name : 'Not uploaded'}</p>
    <p><strong>Emirates ID:</strong> ${uploadedDocuments.emiratesId ? uploadedDocuments.emiratesId.name : 'Not uploaded'}</p>
    <p><strong>Email:</strong> ${uploadedDocuments.userEmail || 'Not provided'}</p>
  `;
}

function showPaymentForm(method) {
  document.querySelectorAll('.payment-form').forEach(form => form.classList.remove('active'))
  const form = document.getElementById(method + 'Form')
  if (form) form.classList.add('active')
  validateForm()
}

function formatCardNumber(input) {
  let val = input.value.replace(/\D/g, '')
  val = val.replace(/(\d{4})(?=\d)/g, '$1 ')
  input.value = val.substring(0, 19)
}

function formatExpiry(input) {
  let val = input.value.replace(/\D/g, '')
  if (val.length > 2) val = val.substring(0,2) + '/' + val.substring(2)
  input.value = val.substring(0,5)
}

function validateForm() {
  const method = document.getElementById('paymentMethod').value
  let valid = true
  // Reset all error messages
  document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none')
  if (method === 'credit-card') {
    const cardNum = document.getElementById('cardNumber').value.replace(/\s/g, '')
    const cardName = document.getElementById('cardName').value.trim()
    const expiry = document.getElementById('expiry').value
    const cvv = document.getElementById('cvv').value
    if (!(/^\d{16}$/.test(cardNum))) {
      document.getElementById('cardNumberError').style.display = 'block'
      valid = false
    }
    if (cardName === '') {
      document.getElementById('cardNameError').style.display = 'block'
      valid = false
    }
    const expiryMatch = expiry.match(/^(0[1-9]|1[0-2])\/\d{2}$/)
    let isFuture = false
    if (expiryMatch) {
      const [mm, yy] = expiry.split('/').map(Number)
      const now = new Date()
      const curYear = now.getFullYear() % 100
      const curMonth = now.getMonth() + 1
      isFuture = (yy > curYear) || (yy === curYear && mm >= curMonth)
    }
    if (!expiryMatch || !isFuture) {
      document.getElementById('expiryError').style.display = 'block'
      valid = false
    }
    if (!(/^\d{3,4}$/.test(cvv))) {
      document.getElementById('cvvError').style.display = 'block'
      valid = false
    }
  } else if (method === 'upi') {
    const upi = document.getElementById('upiId').value
    if (!(/^[a-zA-Z0-9.-]{2,256}@[a-zA-Z][a-zA-Z]{2,64}$/.test(upi))) {
      document.getElementById('upiIdError').style.display = 'block'
      valid = false
    }
  } else if (method === 'paypal') {
    const email = document.getElementById('paypalEmail').value
    if (!(/^\S+@\S+\.\S+$/.test(email))) {
      document.getElementById('paypalEmailError').style.display = 'block'
      valid = false
    }
  }
  document.getElementById('payNow').disabled = !valid
  return valid
}

// NEW: Professional PDF Invoice Generation
function generateInvoicePDF() {
  const productType = document.getElementById('productType').value
  const paymentMethod = document.getElementById('paymentMethod').value
  const total = productType === 'design' ? '52.05 AED' : '105 AED'
  const productName = productType === 'design' ? 'Only Stamp Design' : 'Design and Stamp'
  const date = new Date().toLocaleString()
  const invoiceNumber = Math.floor(Math.random() * 1000000).toString().padStart(6, '0')

  let payerDetails = ''
  if (paymentMethod === 'credit-card') {
    payerDetails = `Card Holder: ${document.getElementById('cardName').value || 'N/A'}\nCard Number: **** **** **** ${document.getElementById('cardNumber').value.slice(-4) || 'N/A'}`
  } else if (paymentMethod === 'upi') {
    payerDetails = `UPI ID: ${document.getElementById('upiId').value || 'N/A'}`
  } else if (paymentMethod === 'paypal') {
    payerDetails = `PayPal Email: ${document.getElementById('paypalEmail').value || 'N/A'}`
  }

  // Create PDF document
  const doc = new jsPDF();
  
  // Add header
  doc.setFillColor(41, 128, 185);
  doc.rect(0, 0, 210, 30, 'F');
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(22);
  doc.text('PIXEL STAMP MAKER', 105, 15, { align: 'center' });
  doc.setFontSize(12);
  doc.text('INVOICE', 105, 25, { align: 'center' });
  
  // Reset text color
  doc.setTextColor(0, 0, 0);
  
  // Invoice details
  doc.setFontSize(10);
  doc.text(`Invoice Number: ${invoiceNumber}`, 15, 45);
  doc.text(`Date: ${date}`, 15, 52);
  
  // Customer details
  doc.text('Bill To:', 15, 65);
  doc.text(`Email: ${uploadedDocuments.userEmail || 'N/A'}`, 15, 72);
  
  // Line separator
  doc.setDrawColor(200, 200, 200);
  doc.line(15, 80, 195, 80);
  
  // Table headers
  doc.setFillColor(245, 245, 245);
  doc.rect(15, 85, 180, 10, 'F');
  doc.setFontSize(10);
  doc.text('Description', 20, 91);
  doc.text('Amount', 160, 91);
  
  // Table content
  doc.text(productName, 20, 101);
  doc.text(total, 160, 101);
  
  // Total
  doc.setFontSize(12);
  doc.setFont(undefined, 'bold');
  doc.text('Total:', 140, 116);
  doc.text(total, 160, 116);
  
  // Payment method
  doc.setFont(undefined, 'normal');
  doc.setFontSize(10);
  doc.text('Payment Method:', 15, 130);
  doc.text(paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1), 15, 137);
  
  // Footer
  doc.setFontSize(8);
  doc.setTextColor(100, 100, 100);
  doc.text('Thank you for your business!', 105, 180, { align: 'center' });
  doc.text('Pixel Stamp Maker - Dubai, UAE', 105, 185, { align: 'center' });
  doc.text('Contact: info@pixelstamp.com | Phone: +971 4 123 4567', 105, 190, { align: 'center' });
  
  // Save the PDF
  doc.save(`invoice_${invoiceNumber}.pdf`);
}

function generateInvoice() {
  const productType = document.getElementById('productType').value
  const paymentMethod = document.getElementById('paymentMethod').value
  const total = productType === 'design' ? '52.05 AED' : '105 AED'
  const productName = productType === 'design' ? 'Only Stamp Design' : 'Design and Stamp'
  const date = new Date().toLocaleString()
  const invoiceNumber = Math.floor(Math.random() * 1000000).toString().padStart(6, '0')

  let payerDetails = ''
  if (paymentMethod === 'credit-card') {
    payerDetails = `Card Holder: ${document.getElementById('cardName').value || 'N/A'}<br>Card Number: **** **** **** ${document.getElementById('cardNumber').value.slice(-4) || 'N/A'}`
  } else if (paymentMethod === 'upi') {
    payerDetails = `UPI ID: ${document.getElementById('upiId').value || 'N/A'}`
  } else if (paymentMethod === 'paypal') {
    payerDetails = `PayPal Email: ${document.getElementById('paypalEmail').value || 'N/A'}`
  }
  
  // Show invoice modal
  const invoiceContent = document.getElementById('invoiceContent');
  invoiceContent.innerHTML = `
    <div class="invoice-pdf">
      <div class="invoice-header">
        <h1>PIXEL STAMP MAKER</h1>
        <h2>INVOICE</h2>
      </div>
      <div class="invoice-details">
        <div class="from">
          <p><strong>Invoice Number:</strong> ${invoiceNumber}</p>
          <p><strong>Date:</strong> ${date}</p>
        </div>
      </div>
      <div class="invoice-details">
        <div class="to">
          <p><strong>Bill To:</strong></p>
          <p>Email: ${uploadedDocuments.userEmail || 'N/A'}</p>
        </div>
      </div>
      <table class="invoice-table">
        <thead>
          <tr>
            <th>Description</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>${productName}</td>
            <td>${total}</td>
          </tr>
        </tbody>
      </table>
      <div class="invoice-totals">
        <table>
          <tr>
            <td>Subtotal:</td>
            <td>${total}</td>
          </tr>
          <tr>
            <td>Tax:</td>
            <td>Included</td>
          </tr>
          <tr class="total-row">
            <td><strong>Total:</strong></td>
            <td><strong>${total}</strong></td>
          </tr>
        </table>
      </div>
      <div class="invoice-footer">
        <p>Thank you for your business!</p>
        <p>Pixel Stamp Maker - Dubai, UAE</p>
        <p>Contact: info@pixelstamp.com | Phone: +971 4 123 4567</p>
      </div>
    </div>
  `;
  
  invoiceModal.classList.add('show');
}

function simulatePayment() {
  if (!validateForm()) return; // Double-check validation
  const method = document.getElementById('paymentMethod').value
  if (method === 'paypal') {
    alert('Redirecting to PayPal... (simulated)')
    // Optionally: window.open('https://www.paypal.com/signin', '_blank')
  }
  paymentModal.classList.remove('show')
  successModal.classList.add('show')
  generateInvoice()
  setTimeout(() => {
    successModal.classList.remove('show')
    if (pendingDownload === 'print') {
      window.print()
    } else {
      handleDownload(pendingDownload)
    }
    pendingDownload = null
  }, 2000)
}

function prepareSvgForDownload() {
  let svg = document.getElementById('svgRoot').cloneNode(true)
  svg.querySelector('#gridGroup').remove()
  svg.querySelector('#watermarkGroup')?.remove()
  const bg = document.createElementNS('http://www.w3.org/2000/svg', 'rect')
  bg.setAttribute('x', fullMinX)
  bg.setAttribute('y', fullMinY)
  bg.setAttribute('width', fullSize)
  bg.setAttribute('height', fullSize)
  bg.setAttribute('fill', 'white')
  svg.insertBefore(bg, svg.firstChild)
  svg.setAttribute('viewBox', `${fullMinX} ${fullMinY} ${fullSize} ${fullSize}`)
  
  // Add icon paths to defs for download
  const defs = svg.querySelector('#defs');
  Object.keys(ICON_PATHS).forEach(iconClass => {
    const pathData = ICON_PATHS[iconClass];
    if (pathData) {
      const symbol = document.createElementNS('http://www.w3.org/2000/svg', 'symbol');
      symbol.id = iconClass + '-symbol';
      symbol.setAttribute('viewBox', '0 0 24 24');
      const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      path.setAttribute('d', pathData);
      symbol.appendChild(path);
      defs.appendChild(symbol);
    }
  });
  
  return svg
}

function handleDownload(format) {
  const svg = prepareSvgForDownload()
  const svgString = new XMLSerializer().serializeToString(svg)
  const link = document.createElement('a')
  link.classList.add('download-animation')
  if (format === 'svg') {
    link.href = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgString)))
    link.download = 'stamp.svg'
    link.click()
  } else {
    const canvas = document.createElement('canvas')
    canvas.width = fullSize
    canvas.height = fullSize
    const ctx = canvas.getContext('2d')
    const img = new Image()
    img.onload = () => {
      ctx.drawImage(img, 0, 0, fullSize, fullSize)
      link.href = canvas.toDataURL(`image/${format}`, format === 'jpeg' ? 1.0 : undefined)
      link.download = `stamp.${format}`
      link.click()
    }
    img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgString)))
  }
}

// Event listeners
document.getElementById('templatesBtn').onclick=showTemplates
document.getElementById('closeModal').onclick=()=>templatesModal.classList.remove('show')
templatesModal.onclick=e=>{if(e.target===templatesModal)templatesModal.classList.remove('show')}
document.getElementById('addIcon').onclick=showIconsModal
document.getElementById('closeIconsModal').onclick=()=>iconsModal.classList.remove('show')
iconsModal.onclick=e=>{if(e.target===iconsModal)iconsModal.classList.remove('show')}
document.getElementById('newStamp').onclick=newStamp
document.getElementById('addRing').onclick=addRing
document.getElementById('addRectangle').onclick=addRectangle
document.getElementById('addSquare').onclick=addSquare
document.getElementById('addOctagon').onclick=addOctagon
// NEW: Add line button event listener
document.getElementById('addLine').onclick=addLine
document.getElementById('addTextPath').onclick=addTextOnPath
document.getElementById('addTextLine').onclick=addTextLine
document.getElementById('btnUpload').onclick=()=>document.getElementById('upload').click()
document.getElementById('upload').onchange=e=>{if(e.target.files[0])uploadFile(e.target.files[0])}
document.getElementById('undoBtn').onclick=undo
document.getElementById('redoBtn').onclick=redo
document.getElementById('toggleGrid').onclick=()=>{
  showGrid = !showGrid
  render()
}
document.getElementById('content').addEventListener('input',e=>{updateElement('text',e.target.value)})
document.getElementById('fontSize').addEventListener('input',e=>{
  updateElement('fontSize',Number(e.target.value))
})
document.getElementById('fontFamily').addEventListener('change',e=>{
  updateElement('fontFamily',e.target.value)
})
document.getElementById('radius').addEventListener('input',e=>{
  updateElement('primarySize',Number(e.target.value))
})
document.getElementById('secondarySizeInput').addEventListener('input',e=>{
  updateElement('secondarySize',Number(e.target.value))
})
document.getElementById('strokeWidth').addEventListener('input',e=>{
  updateElement('strokeWidth',Number(e.target.value))
})
document.getElementById('letterSpacing').addEventListener('input',e=>{
  updateElement('letterSpacing',Number(e.target.value))
})
document.getElementById('textRotation').addEventListener('input',e=>{
  updateElement('rotation',Number(e.target.value))
})
document.getElementById('textColor').addEventListener('input',e=>{updateElement('color',e.target.value)})
document.getElementById('strokeColor').addEventListener('input',e=>{
  updateElement('stroke', e.target.value)
})
document.getElementById('fillColor').addEventListener('input',e=>{
  if (document.getElementById('enableFill').checked) {
    updateElement('fill', e.target.value)
  }
})
document.getElementById('enableFill').addEventListener('change',e=>{
  const colorInput = document.getElementById('fillColor')
  colorInput.disabled = !e.target.checked
  updateElement('fill', e.target.checked ? colorInput.value : 'none')
})
document.getElementById('lineHeight').addEventListener('input',e=>{
  updateElement('lineHeight',Number(e.target.value))
})
document.getElementById('textAlign').addEventListener('change',e=>{
  updateElement('align',e.target.value)
  selectById(state.selected)
})
document.getElementById('textTransform').addEventListener('change',e=>{updateElement('transform',e.target.value)})
document.getElementById('textDecoration').addEventListener('change',e=>{updateElement('decoration',e.target.value)})
document.getElementById('textOffset').addEventListener('input',e=>{updateElement('offset',Number(e.target.value))})
document.getElementById('textSide').addEventListener('change',e=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el||el.type!=='textonpath')return
  el.side=e.target.value
  render()
})
// NEW: Line controls event listeners
document.getElementById('lineLength').addEventListener('input',e=>{
  updateElement('lineLength',Number(e.target.value))
})
document.getElementById('lineAngle').addEventListener('input',e=>{
  updateElement('lineAngle',Number(e.target.value))
})
document.getElementById('boldBtn').onclick=()=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  el.bold=!el.bold
  document.getElementById('boldBtn').style.fontWeight=el.bold?'bold':'normal'
  render()
}
document.getElementById('italicBtn').onclick=()=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  el.italic=!el.italic
  document.getElementById('italicBtn').style.fontStyle=el.italic?'italic':'normal'
  render()
}
document.getElementById('svgRoot').addEventListener('click',()=>{
  if (attaching) {
    attaching = false
    document.body.style.cursor = 'default'
  }
  if (state.selected !== null) {
    state.selected = null
    renderLayers()
  }
})
document.getElementById('attachBtn').onclick = () => {
  attaching = true
  document.body.style.cursor = 'crosshair'
}
document.getElementById('detachBtn').onclick = () => {
  if (!state.selected) return
  saveState()
  const el = state.elements.find(x=>x.id===state.selected)
  if (el && el.type==='textonpath' && el.shapeId) {
    el.shapeId = null
    el.cx = 260
    el.cy = 260
    el.rotation = 0
    el.radius = unitToPx(3.8, 'cm')
    render()
    selectById(state.selected)
  }
}

// Document Upload and Payment event listeners
document.getElementById('print').addEventListener('click', () => {
  showDocumentsModal('print')
})
document.getElementById('downloadPNG').onclick = () => showDocumentsModal('png')
document.getElementById('downloadJPEG').onclick = () => showDocumentsModal('jpeg')
document.getElementById('downloadSVG').onclick = () => showDocumentsModal('svg') 

document.getElementById('closeDocumentsModal').onclick = () => {              
  documentsModal.classList.remove('show')
  pendingDownload = null
}
document.getElementById('continueToPayment').onclick = sendDocumentsToEmail

document.getElementById('closePaymentModal').onclick = () => {              
  paymentModal.classList.remove('show')
  pendingDownload = null
}
document.getElementById('cancelPayment').onclick = () => {
  paymentModal.classList.remove('show')
  pendingDownload = null
}
document.getElementById('payNow').onclick = simulatePayment
document.getElementById('paymentMethod').onchange = e => {
  showPaymentForm(e.target.value)
  validateForm()
}
document.getElementById('productType').onchange = updateTotal
paymentModal.onclick = e => {
  if (e.target === paymentModal) {
    paymentModal.classList.remove('show')
    pendingDownload = null
  }
}

// Invoice modal event listeners
document.getElementById('closeInvoiceModal').onclick = () => {
  invoiceModal.classList.remove('show')
}
document.getElementById('downloadInvoicePDF').onclick = generateInvoicePDF
document.getElementById('printInvoice').onclick = () => {
  window.print()
}

// Document upload validation listeners
document.getElementById('companyLicense').addEventListener('change', validateDocumentUpload);
document.getElementById('emiratesId').addEventListener('change', validateDocumentUpload);
document.getElementById('userEmail').addEventListener('input', validateDocumentUpload);

// Email status modal event listeners
document.getElementById('closeEmailStatusModal').onclick = () => {
  document.getElementById('emailStatusModal').classList.remove('show');
};

document.getElementById('emailStatusClose').onclick = () => {
  document.getElementById('emailStatusModal').classList.remove('show');
};

document.getElementById('emailStatusRetry').onclick = () => {
  document.getElementById('emailStatusModal').classList.remove('show');
  sendDocumentsToEmail();
};

// Initialize the app
newStamp()
updateViewBox()

<?php echo '/* END OF ORIGINAL JS */'; ?>
</script>
<?php
get_footer(); // Optional – remove if you don’t want the theme footer
?>

</script>
</body>
</html>