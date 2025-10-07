@php
  $sanitizedName = is_string($name ?? null) && $name !== '' ? preg_replace('/[^A-Za-z0-9_\-]/', '_', $name) : 'canvas';
  $containerId = 'canvas_drawer_' . $sanitizedName . '_' . substr(md5($sanitizedName . microtime(true)), 0, 8);
  $inputId = is_string($name ?? null) && $name !== '' ? $name : $containerId . '_value';
  $previewId = $inputId . '_preview';
  $backgroundImage = isset($image) && $image ? asset('/images/' . ltrim($image, '/')) : null;
  $initialValue = isset($value) && $value ? $value : null;
  $initialPreview = $initialValue ?? $backgroundImage;
  $defaultColors = ['green', 'blue', 'red', 'yellow', 'orange', 'black', 'white'];
  $palette = (isset($colors) && is_array($colors) && count($colors) > 0) ? array_values($colors) : $defaultColors;
  $brushSize = isset($brush_size) ? (int) $brush_size : 2;
  $eraserSize = isset($eraser_size) ? (int) $eraser_size : 14;
  $saveTargetsConfig = [];
  $defaultMarkerShapes = [
    ['type' => 'arrow', 'label' => 'Arrow', 'size' => 20],
    ['type' => 'pointer', 'label' => 'Pointer', 'size' => 10],
  ];
  $markerShapes = (isset($marker_shapes) && is_array($marker_shapes) && count($marker_shapes) > 0)
    ? array_values(array_map(function ($shape) {
        return [
          'type'  => $shape['type'] ?? 'pointer',
          'label' => $shape['label'] ?? ucfirst($shape['type'] ?? 'pointer'),
          'size'  => isset($shape['size']) ? (int) $shape['size'] : (($shape['type'] ?? 'pointer') === 'arrow' ? 20 : 10),
        ];
      }, $marker_shapes))
    : $defaultMarkerShapes;
  $markersEnabled = isset($markers_enabled) ? (bool) $markers_enabled : true;
  $markerTargetsConfig = [];

  $baseTargetSelector = '#' . $inputId;
  $saveTargetsConfig[] = ['selector' => $baseTargetSelector, 'property' => 'value'];

  if (isset($save_targets) && is_array($save_targets)) {
    foreach ($save_targets as $target) {
      if (is_string($target) && trim($target) !== '') {
        $saveTargetsConfig[] = ['selector' => $target, 'property' => null];
      } elseif (is_array($target) && isset($target['selector']) && trim($target['selector']) !== '') {
        $saveTargetsConfig[] = [
          'selector' => $target['selector'],
          'property' => $target['property'] ?? null,
        ];
      }
    }
  }

  if (isset($marker_targets) && is_array($marker_targets)) {
    foreach ($marker_targets as $target) {
      if (is_string($target) && trim($target) !== '') {
        $markerTargetsConfig[] = ['selector' => $target, 'property' => null];
      } elseif (is_array($target) && isset($target['selector']) && trim($target['selector']) !== '') {
        $markerTargetsConfig[] = [
          'selector' => $target['selector'],
          'property' => $target['property'] ?? null,
        ];
      }
    }
  }

  $componentConfig = [
    'name'          => $name ?? null,
    'width'         => isset($width) ? (int) $width : 300,
    'height'        => isset($height) ? (int) $height : 300,
    'backgroundImage' => $backgroundImage,
    'initialValue'  => $initialValue,
    'colors'        => array_values(array_unique($palette)),
    'brushSize'     => $brushSize,
    'eraserSize'    => $eraserSize,
    'saveTargets'   => $saveTargetsConfig,
    'saveEvent'     => $save_event ?? null,
    'readonly'      => isset($readonly) ? (bool) $readonly : false,
    'containerId'   => $containerId,
    'markersEnabled'=> $markersEnabled,
    'markerShapes'  => $markerShapes,
    'markerTargets' => $markerTargetsConfig,
  ];
@endphp

<div id="{{ $containerId }}" class="canvas-drawer-component {{ $formClass ?? '' }}">
  <div class="form-group form-inline form-check">
    @if(!empty($label))
      <label class="col-md-4 col-form-label text-left">{{ $label }}</label>
    @endif
    <div class="{{ !empty($label) ? 'col-md-8' : 'col-12' }}">
      <img
        data-role="preview"
        id="{{ $previewId }}"
        src="{{ $initialPreview }}"
        alt="{{ $label ?? ($name ?? 'Canvas preview') }}"
        style="border: 1px solid #000; width: 100%; height: auto;"
      >
      <br>
      <input
        type="hidden"
        data-role="input"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $initialValue }}"
      >
      <button
        type="button"
        class="btn btn-sm"
        data-role="open"
        @if(!empty($readonly)) disabled @endif
        style="border: 1px solid #000; margin-top: 5px; font-weight: bold; background-color: #fff;"
      >
        Edit Gambar
      </button>
    </div>
  </div>

  <div
    class="canvas-drawer-modal"
    data-role="modal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.95); padding: 20px; border: 1px solid #000; z-index: 9999; overflow: auto;"
  >
  <div class="row" style="margin-bottom: 20px; justify-content: center;">
    <div
      data-role="canvas-wrapper"
      style="position: relative; display: inline-block;"
    >
      <canvas
        data-role="canvas"
        width="{{ $componentConfig['width'] }}"
        height="{{ $componentConfig['height'] }}"
        style="border: 2px solid #000; max-width: 100%; touch-action: none;"
      ></canvas>
      <canvas
        data-role="marker-layer"
        width="{{ $componentConfig['width'] }}"
        height="{{ $componentConfig['height'] }}"
        style="position: absolute; top: 0; left: 0; pointer-events: none; max-width: 100%;"
      ></canvas>
    </div>
  </div>

  <div class="d-flex justify-content-between flex-wrap">
    <div class="mb-3">
      <div style="font-weight: bold;">Mode</div>
      <div class="btn-group mb-2" data-role="tool-switch">
        <button type="button" class="btn btn-default active" data-role="tool-button" data-tool="draw">Gambar</button>
        @if($markersEnabled)
          <button type="button" class="btn btn-default" data-role="tool-button" data-tool="marker">Marker</button>
        @endif
      </div>
      @if($markersEnabled)
        <div style="font-weight: bold;">Pilihan Marker</div>
        <div class="btn-group flex-wrap mb-2" data-role="marker-shapes">
          @foreach($markerShapes as $index => $markerShape)
            <button
              type="button"
              class="btn btn-default {{ $index === 0 ? 'active' : '' }}"
              data-role="marker-button"
              data-marker-type="{{ $markerShape['type'] }}"
              data-marker-size="{{ $markerShape['size'] }}"
            >
              {{ $markerShape['label'] }}
            </button>
          @endforeach
        </div>
      @endif

      <div style="font-weight: bold;">Pilih Warna</div>
      <div class="form-inline flex-wrap" data-role="palette">
        @foreach($palette as $color)
          <div
            data-role="color"
            data-color="{{ $color }}"
            title="{{ ucfirst($color) }}"
            style="width: 20px; height: 20px; background: {{ $color }}; cursor: pointer; margin: 2px; border: 1px solid #333;"
          ></div>
        @endforeach
      </div>
      <div class="mb-3">
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-default" data-role="cancel">Batal</button>
          <button type="button" class="btn btn-warning" data-role="clear">Bersihkan</button>
          <button type="button" class="btn btn-success" data-role="save">Simpan</button>
        </div>
      </div>
    </div>
  </div>
</div>


  <script>
    (function () {
      if (window.CanvasDrawer) {
        return;
      }

      const DEFAULT_EVENT_NAME = 'canvas-drawer:saved';

      function loadImage(src) {
        return new Promise(function (resolve, reject) {
          if (!src) {
            resolve(null);
            return;
          }
          const image = new Image();
          image.crossOrigin = 'anonymous';
          image.onload = function () { resolve(image); };
          image.onerror = reject;
          image.src = src;
        });
      }

      function dispatchEvent(name, detail) {
        if (!name) {
          return;
        }
        const event = new CustomEvent(name, { detail: detail });
        document.dispatchEvent(event);
      }

      class CanvasDrawer {
        constructor(root, config) {
          this.root = root;
          this.config = Object.assign({
            width: 300,
            height: 300,
            colors: ['green', 'blue', 'red', 'yellow', 'orange', 'black', 'white'],
            brushSize: 2,
            eraserSize: 14,
            saveTargets: [],
            saveEvent: null,
            backgroundImage: null,
            initialValue: null,
            readonly: false,
            markersEnabled: true,
            markerShapes: [],
            markerTargets: [],
          }, config || {});

          this.canvas = root.querySelector('[data-role="canvas"]');
          this.ctx = this.canvas ? this.canvas.getContext('2d') : null;
          this.markerCanvas = root.querySelector('[data-role="marker-layer"]');
          this.markerCtx = this.markerCanvas ? this.markerCanvas.getContext('2d') : null;
          this.preview = root.querySelector('[data-role="preview"]');
          this.input = root.querySelector('[data-role="input"]');
          this.modal = root.querySelector('[data-role="modal"]');
          this.openBtn = root.querySelector('[data-role="open"]');
          this.saveBtn = root.querySelector('[data-role="save"]');
          this.clearBtn = root.querySelector('[data-role="clear"]');
          this.cancelBtn = root.querySelector('[data-role="cancel"]');
          this.palette = root.querySelector('[data-role="palette"]');
          this.toolButtons = root.querySelectorAll('[data-role="tool-button"]');
          this.markerButtons = root.querySelectorAll('[data-role="marker-button"]');

          this.currentColor = this.config.colors[0] || 'black';
          this.lineWidth = this.config.brushSize;
          this.isDrawing = false;
          this.lastPosition = null;
          this.backgroundImage = null;
          this.markersEnabled = !!this.config.markersEnabled;
          this.markerShapes = Array.isArray(this.config.markerShapes) ? this.config.markerShapes : [];
          this.markerShape = this.markerShapes.length ? Object.assign({}, this.markerShapes[0]) : { type: 'pointer', label: 'Pointer', size: 10 };
          this.mode = 'draw';
          this.markers = [];
          this.markerTargets = [];

          this.boundPointerDown = this.pointerDown.bind(this);
          this.boundPointerMove = this.pointerMove.bind(this);
          this.boundPointerUp = this.pointerUp.bind(this);

          this.collectTargets();
          this.collectMarkerTargets();
          this.preloadBackground();
          this.setInitialPreview();
          this.bindEvents();
        }

        collectTargets() {
          const map = new Map();

          const pushTarget = (element, property) => {
            if (!element || map.has(element)) {
              return;
            }
            map.set(element, { element, property: property || 'auto' });
          };

          if (this.input) {
            pushTarget(this.input, 'value');
          }

          (this.config.saveTargets || []).forEach((targetConfig) => {
            if (!targetConfig || !targetConfig.selector) {
              return;
            }
            try {
              const nodes = document.querySelectorAll(targetConfig.selector);
              nodes.forEach((node) => pushTarget(node, targetConfig.property || 'auto'));
            } catch (err) {
              console.warn('CanvasDrawer: invalid selector', targetConfig.selector, err);
            }
          });

          this.saveTargets = Array.from(map.values());
        }

        collectMarkerTargets() {
          if (!this.markersEnabled) {
            this.markerTargets = [];
            return;
          }
          const map = new Map();

          (this.config.markerTargets || []).forEach((targetConfig) => {
            if (!targetConfig || !targetConfig.selector) {
              return;
            }
            try {
              const nodes = document.querySelectorAll(targetConfig.selector);
              nodes.forEach((node) => {
                if (!map.has(node)) {
                  map.set(node, { element: node, property: targetConfig.property || 'auto' });
                }
              });
            } catch (err) {
              console.warn('CanvasDrawer: invalid marker selector', targetConfig.selector, err);
            }
          });

          this.markerTargets = Array.from(map.values());
        }

        preloadBackground() {
          if (!this.config.backgroundImage) {
            return;
          }
          loadImage(this.config.backgroundImage)
            .then((img) => {
              this.backgroundImage = img;
            })
            .catch(() => {
              this.backgroundImage = null;
            });
        }

        setInitialPreview() {
          if (this.preview && this.config.initialValue) {
            this.preview.src = this.config.initialValue;
          } else if (this.preview && this.config.backgroundImage) {
            this.preview.src = this.config.backgroundImage;
          }
        }

        bindEvents() {
          this.updateToolStateUI();
          if (this.markersEnabled) {
            this.updateMarkerButtonsUI(this.markerShape.type);
          }

          if (this.openBtn && !this.config.readonly) {
            this.openBtn.addEventListener('click', () => this.open());
          }

          if (this.config.readonly && this.openBtn) {
            this.openBtn.setAttribute('disabled', 'disabled');
            return;
          }

          if (this.toolButtons && this.toolButtons.length > 0) {
            this.toolButtons.forEach((button) => {
              button.addEventListener('click', () => {
                const tool = button.getAttribute('data-tool') || 'draw';
                this.setMode(tool);
              });
            });
          }

          if (this.markersEnabled && this.markerButtons && this.markerButtons.length > 0) {
            this.markerButtons.forEach((button) => {
              button.addEventListener('click', () => {
                const type = button.getAttribute('data-marker-type') || 'pointer';
                const size = parseInt(button.getAttribute('data-marker-size'), 10) || 10;
                const label = (button.textContent || '').trim() || type;
                this.setMarkerShape({ type, size, label });
              });
            });
          }

          if (this.saveBtn) {
            this.saveBtn.addEventListener('click', () => this.save());
          }

          if (this.clearBtn) {
            this.clearBtn.addEventListener('click', () => this.clear());
          }

          if (this.cancelBtn) {
            this.cancelBtn.addEventListener('click', () => this.close());
          }

          if (this.palette) {
            this.palette.querySelectorAll('[data-role="color"]').forEach((colorEl) => {
              colorEl.addEventListener('click', () => this.setColor(colorEl.getAttribute('data-color')));
            });
          }

          if (this.canvas) {
            this.canvas.addEventListener('mousedown', this.boundPointerDown);
            this.canvas.addEventListener('mousemove', this.boundPointerMove);
            this.canvas.addEventListener('mouseup', this.boundPointerUp);
            this.canvas.addEventListener('mouseout', this.boundPointerUp);

            this.canvas.addEventListener('touchstart', this.boundPointerDown, { passive: false });
            this.canvas.addEventListener('touchmove', this.boundPointerMove, { passive: false });
            this.canvas.addEventListener('touchend', this.boundPointerUp, { passive: false });
            this.canvas.addEventListener('touchcancel', this.boundPointerUp, { passive: false });
          }
        }

        open() {
          if (!this.modal || !this.canvas || this.config.readonly) {
            return;
          }

          this.modal.style.display = 'block';
          this.canvas.width = this.config.width;
          this.canvas.height = this.config.height;
          if (this.markerCanvas && this.markerCtx) {
            this.markerCanvas.width = this.config.width;
            this.markerCanvas.height = this.config.height;
            this.markerCtx.clearRect(0, 0, this.markerCanvas.width, this.markerCanvas.height);
          }

          const baseImage = this.root.dataset.canvasDrawerBaseImage || null;
          const source = baseImage || ((this.input && this.input.value) ? this.input.value : null);
          if (source) {
            this.drawFromSource(source);
          } else {
            this.resetToBackground();
          }

          if (this.markersEnabled) {
            this.restoreMarkers();
          }
        }

        close() {
          if (!this.modal) {
            return;
          }
          this.modal.style.display = 'none';
          this.isDrawing = false;
          this.lastPosition = null;
        }

        setColor(color) {
          this.currentColor = color;
          this.lineWidth = (color === 'white') ? this.config.eraserSize : this.config.brushSize;
        }

        pointerDown(event) {
          if (!this.ctx) {
            return;
          }
          if (this.mode === 'marker' && this.markersEnabled) {
            event.preventDefault();
            this.handleMarkerPointer(event);
            return;
          }
          event.preventDefault();
          const position = this.getRelativePosition(event);
          this.isDrawing = true;
          this.lastPosition = position;
          this.drawPoint(position);
        }

        pointerMove(event) {
          if (this.mode === 'marker') {
            return;
          }
          if (!this.isDrawing || !this.ctx) {
            return;
          }
          event.preventDefault();
          const position = this.getRelativePosition(event);
          this.drawLine(this.lastPosition, position);
          this.lastPosition = position;
        }

        pointerUp(event) {
          if (this.mode === 'marker') {
            return;
          }
          if (!this.isDrawing) {
            return;
          }
          event.preventDefault();
          this.isDrawing = false;
          this.lastPosition = null;
        }

        getRelativePosition(event) {
          const rect = this.canvas.getBoundingClientRect();
          let clientX;
          let clientY;

          if (event.touches && event.touches.length > 0) {
            clientX = event.touches[0].clientX;
            clientY = event.touches[0].clientY;
          } else {
            clientX = event.clientX;
            clientY = event.clientY;
          }

          return {
            x: clientX - rect.left,
            y: clientY - rect.top,
          };
        }

        drawPoint(position) {
          this.ctx.beginPath();
          this.ctx.fillStyle = this.currentColor;
          this.ctx.arc(position.x, position.y, this.lineWidth / 2, 0, Math.PI * 2, true);
          this.ctx.fill();
          this.ctx.closePath();
        }

        drawLine(start, end) {
          this.ctx.beginPath();
          this.ctx.moveTo(start.x, start.y);
          this.ctx.lineTo(end.x, end.y);
          this.ctx.strokeStyle = this.currentColor;
          this.ctx.lineWidth = this.lineWidth;
          this.ctx.lineCap = 'round';
          this.ctx.lineJoin = 'round';
          this.ctx.stroke();
          this.ctx.closePath();
        }

        handleMarkerPointer(event) {
          if (!this.markersEnabled) {
            return;
          }
          const position = this.getRelativePosition(event);
          const existingIndex = this.findMarkerAt(position);
          if (existingIndex !== -1) {
            this.markers.splice(existingIndex, 1);
          } else {
            const shape = this.markerShape || { type: 'pointer', size: 10 };
            this.markers.push({
              x: position.x,
              y: position.y,
              color: this.currentColor,
              shape: shape.type || 'pointer',
              size: shape.size || 10,
            });
          }
          this.renderMarkers();
        }

        getMarkerRadius(marker) {
          if (!marker) {
            return 0;
          }
          const size = Number(marker.size) || 10;
          if ((marker.shape || '').toLowerCase() === 'arrow') {
            return size * 1.4;
          }
          return size;
        }

        findMarkerAt(position) {
          if (!this.markers || this.markers.length === 0) {
            return -1;
          }
          for (let index = this.markers.length - 1; index >= 0; index -= 1) {
            const marker = this.markers[index];
            const radius = this.getMarkerRadius(marker);
            const dx = position.x - marker.x;
            const dy = position.y - marker.y;
            if (Math.sqrt((dx * dx) + (dy * dy)) <= radius) {
              return index;
            }
          }
          return -1;
        }

        renderMarkers() {
          if (!this.markersEnabled || !this.markerCanvas || !this.markerCtx) {
            return;
          }
          this.markerCtx.clearRect(0, 0, this.markerCanvas.width, this.markerCanvas.height);
          this.markers.forEach((marker) => this.drawMarker(this.markerCtx, marker));
        }

        drawMarker(ctx, marker) {
          if (!marker) {
            return;
          }
          ctx.save();
          const shape = (marker.shape || '').toLowerCase();
          if (shape === 'arrow') {
            this.drawArrowMarker(ctx, marker);
          } else {
            this.drawPointerMarker(ctx, marker);
          }
          ctx.restore();
        }

        drawPointerMarker(ctx, marker) {
          const size = Number(marker.size) || 10;
          ctx.beginPath();
          ctx.fillStyle = marker.color || 'red';
          ctx.arc(marker.x, marker.y, size, 0, Math.PI * 2);
          ctx.fill();
          ctx.lineWidth = Math.max(1.5, size * 0.25);
          ctx.strokeStyle = '#ffffff';
          ctx.stroke();
          ctx.closePath();
        }

        drawArrowMarker(ctx, marker) {
          const size = Number(marker.size) || 20;
          ctx.fillStyle = marker.color || 'red';
          ctx.strokeStyle = '#ffffff';
          ctx.lineWidth = Math.max(1.5, size * 0.2);
          ctx.beginPath();
          ctx.moveTo(marker.x, marker.y - size);
          ctx.lineTo(marker.x + size, marker.y + size);
          ctx.lineTo(marker.x, marker.y + (size * 0.4));
          ctx.lineTo(marker.x - size, marker.y + size);
          ctx.closePath();
          ctx.fill();
          ctx.stroke();
        }

        restoreMarkers() {
          if (!this.markersEnabled) {
            this.markers = [];
            if (this.markerCtx && this.markerCanvas) {
              this.markerCtx.clearRect(0, 0, this.markerCanvas.width, this.markerCanvas.height);
            }
            return;
          }
          const serialized = this.root.dataset.canvasDrawerMarkers || '';
          if (!serialized) {
            this.markers = [];
            this.renderMarkers();
            return;
          }
          try {
            const parsed = JSON.parse(serialized);
            if (Array.isArray(parsed)) {
              const allowed = new Set((this.markerShapes || []).map((shape) => (shape.type || '').toLowerCase()));
              this.markers = parsed.map((marker) => {
                const type = (marker.shape || 'pointer').toLowerCase();
                const resolvedType = allowed.size === 0 || allowed.has(type) ? type : 'pointer';
                return {
                  x: Number(marker.x) || 0,
                  y: Number(marker.y) || 0,
                  color: marker.color || this.currentColor,
                  shape: resolvedType,
                  size: Number(marker.size) || (resolvedType === 'arrow' ? 20 : 10),
                };
              });
            } else {
              this.markers = [];
            }
          } catch (err) {
            this.markers = [];
          }
          this.renderMarkers();
        }

        setMode(mode) {
          const nextMode = (mode === 'marker' && this.markersEnabled) ? 'marker' : 'draw';
          this.mode = nextMode;
          this.updateToolStateUI();
        }

        updateToolStateUI() {
          if (!this.toolButtons || this.toolButtons.length === 0) {
            return;
          }
          this.toolButtons.forEach((button) => {
            const tool = button.getAttribute('data-tool') || 'draw';
            if (tool === 'marker' && !this.markersEnabled) {
              button.setAttribute('disabled', 'disabled');
            }
            button.classList.toggle('active', tool === this.mode);
          });
        }

        setMarkerShape(shape) {
          if (!this.markersEnabled) {
            return;
          }
          const resolved = Object.assign({}, shape || {});
          if (!resolved.type) {
            resolved.type = 'pointer';
          }
          if (!resolved.size) {
            resolved.size = resolved.type === 'arrow' ? 20 : 10;
          }
          this.markerShape = resolved;
          this.updateMarkerButtonsUI(resolved.type);
        }

        updateMarkerButtonsUI(selectedType) {
          if (!this.markerButtons || this.markerButtons.length === 0) {
            return;
          }
          const selected = (selectedType || '').toLowerCase();
          this.markerButtons.forEach((button) => {
            const type = (button.getAttribute('data-marker-type') || 'pointer').toLowerCase();
            button.classList.toggle('active', type === selected);
          });
        }

        updateMarkerTargets(markersJson) {
          if (!this.markersEnabled) {
            return;
          }
          const payload = typeof markersJson === 'string' ? markersJson : JSON.stringify(this.markers);
          (this.markerTargets || []).forEach(({ element, property }) => {
            if (!element) {
              return;
            }
            const resolvedProperty = property && property !== 'auto' ? property : null;
            const value = payload || '';
            if (resolvedProperty) {
              element[resolvedProperty] = value;
              if (resolvedProperty === 'value' && typeof element.dispatchEvent === 'function') {
                const evt = new Event('input', { bubbles: true });
                element.dispatchEvent(evt);
              }
              return;
            }
            if ('value' in element) {
              element.value = value;
              if (typeof element.dispatchEvent === 'function') {
                const evt = new Event('input', { bubbles: true });
                element.dispatchEvent(evt);
              }
              return;
            }
            if (value) {
              element.setAttribute('data-canvas-markers', value);
            } else {
              element.removeAttribute('data-canvas-markers');
            }
          });
        }

        drawFromSource(src) {
          loadImage(src)
            .then((image) => {
              if (!image || !this.ctx) {
                this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
                return;
              }
              this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
              this.ctx.drawImage(image, 0, 0, this.canvas.width, this.canvas.height);
            })
            .catch(() => {
              this.resetToBackground();
            });
        }

        resetToBackground() {
          if (!this.ctx) {
            return;
          }
          this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
          if (this.backgroundImage) {
            this.ctx.drawImage(this.backgroundImage, 0, 0, this.canvas.width, this.canvas.height);
            return;
          }

          if (this.config.backgroundImage) {
            loadImage(this.config.backgroundImage)
              .then((img) => {
                this.backgroundImage = img || null;
                if (img) {
                  this.ctx.drawImage(img, 0, 0, this.canvas.width, this.canvas.height);
                }
              })
              .catch(() => {
                this.backgroundImage = null;
              });
          }
        }

        clear() {
          this.resetToBackground();
          if (this.markersEnabled) {
            this.markers = [];
            this.renderMarkers();
          }
        }

        save() {
          if (!this.canvas) {
            return;
          }

          const baseDataUrl = this.canvas.toDataURL('image/png');
          const compositeCanvas = document.createElement('canvas');
          compositeCanvas.width = this.canvas.width;
          compositeCanvas.height = this.canvas.height;
          const compositeCtx = compositeCanvas.getContext('2d');
          compositeCtx.drawImage(this.canvas, 0, 0);
          if (this.markersEnabled && this.markerCanvas && this.markerCtx) {
            compositeCtx.drawImage(this.markerCanvas, 0, 0);
          }
          const dataUrl = compositeCanvas.toDataURL('image/png');

          if (this.preview) {
            this.preview.src = dataUrl;
          }

          this.saveTargets.forEach(({ element, property }) => {
            if (!element) {
              return;
            }
            const resolvedProperty = property && property !== 'auto' ? property : null;

            if (resolvedProperty) {
              element[resolvedProperty] = dataUrl;
              if (resolvedProperty === 'value') {
                if (typeof element.dispatchEvent === 'function') {
                  const valueEvent = new Event('input', { bubbles: true });
                  element.dispatchEvent(valueEvent);
                }
              }
              return;
            }

            if (element.tagName === 'IMG') {
              element.src = dataUrl;
              return;
            }

            if ('value' in element) {
              element.value = dataUrl;
              if (typeof element.dispatchEvent === 'function') {
                const evt = new Event('input', { bubbles: true });
                element.dispatchEvent(evt);
              }
              return;
            }

            element.setAttribute('data-canvas-value', dataUrl);
          });

          if (this.markersEnabled) {
            const markersJson = JSON.stringify(this.markers);
            this.root.dataset.canvasDrawerMarkers = markersJson;
            this.updateMarkerTargets(markersJson);
          } else {
            this.root.dataset.canvasDrawerMarkers = '';
          }
          this.root.dataset.canvasDrawerBaseImage = baseDataUrl;

          dispatchEvent(DEFAULT_EVENT_NAME, {
            name: this.config.name,
            dataUrl: dataUrl,
            containerId: this.config.containerId,
            markers: this.markers.slice(),
            baseImage: baseDataUrl,
          });

          if (this.config.saveEvent) {
            dispatchEvent(this.config.saveEvent, {
              name: this.config.name,
              dataUrl: dataUrl,
              containerId: this.config.containerId,
              markers: this.markers.slice(),
              baseImage: baseDataUrl,
            });
          }

          this.close();
        }
      }

      window.CanvasDrawer = CanvasDrawer;
    })();
  </script>

<script>
  (function () {
    var config = @json($componentConfig);

    function initCanvasDrawer() {
      if (!window.CanvasDrawer) {
        return;
      }
      var root = document.getElementById(config.containerId);
      if (!root || root.__canvasDrawerInstance) {
        return;
      }
      root.__canvasDrawerInstance = new window.CanvasDrawer(root, config);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initCanvasDrawer);
    } else {
      initCanvasDrawer();
    }
  })();
</script>
