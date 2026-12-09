<dialog data-profile-image-editor class="m-auto w-[min(36rem,calc(100%-2rem))] max-w-none rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-slate-950/55 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
    <div class="grid gap-5 p-5 sm:p-6">
        <header class="grid gap-1">
            <h2 class="m-0 text-lg font-semibold">Adjust profile picture</h2>
            <p class="m-0 text-sm text-gray-500 dark:text-gray-400">Drag to position, zoom, or rotate your image before saving.</p>
        </header>

        <canvas data-profile-image-canvas width="512" height="512" aria-label="Profile picture crop area" class="mx-auto block size-80 max-w-full touch-none cursor-move rounded-xl bg-gray-100 dark:bg-gray-800"></canvas>

        <div class="grid gap-4">
            <div class="flex flex-wrap justify-center gap-2">
                <button class="inline-flex min-h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700" type="button" data-profile-image-rotate="-90">Rotate left</button>
                <button class="inline-flex min-h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700" type="button" data-profile-image-rotate="90">Rotate right</button>
            </div>
            <label class="grid gap-2 text-sm font-medium" for="profile-image-zoom">Zoom
                <input id="profile-image-zoom" data-profile-image-zoom type="range" min="1" max="3" step="0.01" value="1" class="w-full accent-blue-600">
            </label>
        </div>

        <p data-profile-image-error role="alert" class="m-0 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-200"></p>

        <footer class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
            <button class="inline-flex min-h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700" type="button" data-profile-image-cancel>Cancel</button>
            <button class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-wait disabled:opacity-60" type="button" data-profile-image-apply>Use this picture</button>
        </footer>
    </div>
</dialog>

<script>
    (() => {
        const editor = document.querySelector('[data-profile-image-editor]');
        const canvas = editor?.querySelector('[data-profile-image-canvas]');
        const context = canvas?.getContext('2d');
        const zoomInput = editor?.querySelector('[data-profile-image-zoom]');
        const errorMessage = editor?.querySelector('[data-profile-image-error]');
        const applyButton = editor?.querySelector('[data-profile-image-apply]');
        let activeInput = null;
        let activePreview = null;
        let activeFallback = null;
        let activeImage = null;
        let activeObjectUrl = null;
        let previewObjectUrl = null;
        let committedFile = null;
        let rotation = 0;
        let zoom = 1;
        let panX = 0;
        let panY = 0;
        let dragState = null;

        if (!editor || !canvas || !context || !zoomInput || !applyButton) {
            return;
        }

        const setImageFile = (input, file) => {
            const transfer = new DataTransfer();

            if (file) {
                transfer.items.add(file);
            }

            input.files = transfer.files;
        };

        const getRotatedBounds = () => {
            const radians = rotation * Math.PI / 180;
            const cosine = Math.abs(Math.cos(radians));
            const sine = Math.abs(Math.sin(radians));

            return {
                width: (activeImage.naturalWidth * cosine) + (activeImage.naturalHeight * sine),
                height: (activeImage.naturalWidth * sine) + (activeImage.naturalHeight * cosine),
            };
        };

        const clampPan = () => {
            if (!activeImage) {
                return;
            }

            const bounds = getRotatedBounds();
            const scale = Math.max(canvas.width / bounds.width, canvas.height / bounds.height) * zoom;
            const maxPanX = Math.max(0, ((bounds.width * scale) - canvas.width) / 2);
            const maxPanY = Math.max(0, ((bounds.height * scale) - canvas.height) / 2);

            panX = Math.max(-maxPanX, Math.min(maxPanX, panX));
            panY = Math.max(-maxPanY, Math.min(maxPanY, panY));
        };

        const drawImage = () => {
            if (!activeImage) {
                return;
            }

            clampPan();

            const bounds = getRotatedBounds();
            const scale = Math.max(canvas.width / bounds.width, canvas.height / bounds.height) * zoom;

            context.clearRect(0, 0, canvas.width, canvas.height);
            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.save();
            context.beginPath();
            context.rect(0, 0, canvas.width, canvas.height);
            context.clip();
            context.translate((canvas.width / 2) + panX, (canvas.height / 2) + panY);
            context.rotate(rotation * Math.PI / 180);
            context.scale(scale, scale);
            context.drawImage(activeImage, -activeImage.naturalWidth / 2, -activeImage.naturalHeight / 2);
            context.restore();
        };

        const showError = (message) => {
            errorMessage.textContent = message;
            errorMessage.classList.remove('hidden');
        };

        const clearError = () => {
            errorMessage.textContent = '';
            errorMessage.classList.add('hidden');
        };

        const restoreCommittedFile = () => {
            if (activeInput) {
                setImageFile(activeInput, committedFile);
            }
        };

        const closeEditor = () => {
            if (editor.open) {
                editor.close();
            }
        };

        document.querySelectorAll('[data-profile-picture-input]').forEach((input) => {
            input.closest('form')?.addEventListener('reset', () => {
                window.setTimeout(() => {
                    if (previewObjectUrl) {
                        URL.revokeObjectURL(previewObjectUrl);
                        previewObjectUrl = null;
                    }

                    committedFile = input.files?.[0] ?? null;
                }, 0);
            });

            input.addEventListener('change', (event) => {
                const selectedFile = event.currentTarget.files?.[0];

                if (!selectedFile) {
                    return;
                }

                activeInput = event.currentTarget;
                const form = activeInput.closest('form');
                activePreview = form?.querySelector('[data-profile-picture-preview]') ?? null;
                activeFallback = form?.querySelector('[data-profile-picture-fallback]') ?? null;
                activeImage = new Image();
                rotation = 0;
                zoom = 1;
                panX = 0;
                panY = 0;
                zoomInput.value = '1';
                clearError();

                if (activeObjectUrl) {
                    URL.revokeObjectURL(activeObjectUrl);
                }

                activeObjectUrl = URL.createObjectURL(selectedFile);
                activeImage.onload = () => {
                    drawImage();
                    editor.showModal();
                };
                activeImage.onerror = () => {
                    activeImage = null;
                    showError('This image could not be opened. Please choose another image.');
                    editor.showModal();
                };
                activeImage.src = activeObjectUrl;
            });
        });

        editor.querySelectorAll('[data-profile-image-rotate]').forEach((button) => {
            button.addEventListener('click', () => {
                rotation = (rotation + Number(button.dataset.profileImageRotate) + 360) % 360;
                drawImage();
            });
        });

        zoomInput.addEventListener('input', () => {
            zoom = Number(zoomInput.value);
            drawImage();
        });

        canvas.addEventListener('pointerdown', (event) => {
            if (!activeImage) {
                return;
            }

            canvas.setPointerCapture(event.pointerId);
            dragState = { x: event.clientX, y: event.clientY, panX, panY };
        });

        canvas.addEventListener('pointermove', (event) => {
            if (!dragState) {
                return;
            }

            const scaleX = canvas.width / canvas.getBoundingClientRect().width;
            const scaleY = canvas.height / canvas.getBoundingClientRect().height;
            panX = dragState.panX + ((event.clientX - dragState.x) * scaleX);
            panY = dragState.panY + ((event.clientY - dragState.y) * scaleY);
            drawImage();
        });

        canvas.addEventListener('pointerup', () => { dragState = null; });
        canvas.addEventListener('pointercancel', () => { dragState = null; });

        editor.querySelector('[data-profile-image-cancel]')?.addEventListener('click', closeEditor);
        editor.addEventListener('close', () => {
            dragState = null;
            activeImage = null;
            clearError();

            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }

            restoreCommittedFile();
        });

        applyButton.addEventListener('click', () => {
            if (!activeInput || !activeImage) {
                showError('Choose an image before applying the crop.');
                return;
            }

            applyButton.disabled = true;
            clearError();

            canvas.toBlob((blob) => {
                applyButton.disabled = false;

                if (!blob || blob.size > 2 * 1024 * 1024) {
                    showError('The edited image is too large. Zoom in or choose a smaller image and try again.');
                    return;
                }

                const originalName = activeInput.files?.[0]?.name ?? 'profile-picture';
                const baseName = originalName.replace(/\.[^.]+$/, '');
                committedFile = new File([blob], `${baseName}-edited.jpg`, { type: 'image/jpeg' });
                setImageFile(activeInput, committedFile);

                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                }

                previewObjectUrl = URL.createObjectURL(blob);
                if (activePreview) {
                    activePreview.src = previewObjectUrl;
                    activePreview.hidden = false;
                    activePreview.classList.remove('hidden');
                }
                if (activeFallback) {
                    activeFallback.hidden = true;
                    activeFallback.classList.add('hidden');
                    activeFallback.classList.remove('grid');
                }

                closeEditor();
            }, 'image/jpeg', 0.9);
        });
    })();
</script>
