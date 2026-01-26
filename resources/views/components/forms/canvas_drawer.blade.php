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
  ];
@endphp

<div id="{{ $containerId }}" class="canvas-drawer-component">
  <div class="form-group form-inline">
    @if(!empty($label) || $label != '')
      <label class="col-md-4 col-form-label text-left">{{ $label }}</label>
      <div class="col-md-8">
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
    @else
      <div class="col-12">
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
    @endif
  </div>

  <div
    class="canvas-drawer-modal"
    data-role="modal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.95); padding: 20px; border: 1px solid #000; z-index: 9999; overflow: auto;"
  >
    <div class="row" style="margin-bottom: 20px; justify-content: center;">
      <canvas
        data-role="canvas"
        width="{{ $componentConfig['width'] }}"
        height="{{ $componentConfig['height'] }}"
        style="border: 2px solid #000; max-width: 100%; touch-action: none;"
      ></canvas>
    </div>

    <div class="d-flex justify-content-between flex-wrap">
      <div class="mb-3">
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
          }, config || {});

          this.canvas = root.querySelector('[data-role="canvas"]');
          this.ctx = this.canvas ? this.canvas.getContext('2d') : null;
          this.preview = root.querySelector('[data-role="preview"]');
          this.input = root.querySelector('[data-role="input"]');
          this.modal = root.querySelector('[data-role="modal"]');
          this.openBtn = root.querySelector('[data-role="open"]');
          this.saveBtn = root.querySelector('[data-role="save"]');
          this.clearBtn = root.querySelector('[data-role="clear"]');
          this.cancelBtn = root.querySelector('[data-role="cancel"]');
          this.palette = root.querySelector('[data-role="palette"]');

          this.currentColor = this.config.colors[0] || 'black';
          this.lineWidth = this.config.brushSize;
          this.isDrawing = false;
          this.lastPosition = null;
          this.backgroundImage = null;

          this.boundPointerDown = this.pointerDown.bind(this);
          this.boundPointerMove = this.pointerMove.bind(this);
          this.boundPointerUp = this.pointerUp.bind(this);

          this.collectTargets();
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
          if (this.openBtn && !this.config.readonly) {
            this.openBtn.addEventListener('click', () => this.open());
          }

          if (this.config.readonly && this.openBtn) {
            this.openBtn.setAttribute('disabled', 'disabled');
            return;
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

          const source = (this.input && this.input.value) ? this.input.value : null;
          if (source) {
            this.drawFromSource(source);
          } else {
            this.resetToBackground();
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
          event.preventDefault();
          const position = this.getRelativePosition(event);
          this.isDrawing = true;
          this.lastPosition = position;
          this.drawPoint(position);
        }

        pointerMove(event) {
          if (!this.isDrawing || !this.ctx) {
            return;
          }
          event.preventDefault();
          const position = this.getRelativePosition(event);
          this.drawLine(this.lastPosition, position);
          this.lastPosition = position;
        }

        pointerUp(event) {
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
        }

        save() {
          if (!this.canvas) {
            return;
          }

          const dataUrl = this.canvas.toDataURL('image/png');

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

          dispatchEvent(DEFAULT_EVENT_NAME, {
            name: this.config.name,
            dataUrl: dataUrl,
            containerId: this.config.containerId,
          });

          if (this.config.saveEvent) {
            dispatchEvent(this.config.saveEvent, {
              name: this.config.name,
              dataUrl: dataUrl,
              containerId: this.config.containerId,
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
