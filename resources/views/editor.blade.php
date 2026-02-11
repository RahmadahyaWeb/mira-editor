<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>RMD Editor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
</head>

<body class="bg-pink-100 min-h-screen flex flex-col">

    <!-- HEADER -->
    <div class="bg-pink-500 text-white px-4 py-3 flex flex-col">
        <div class="flex justify-between items-center">
            <div class="font-semibold">RMD Editor</div>
            <div id="pageIndicator">Page 1</div>
        </div>
    </div>

    <!-- ELEMENT TOOLBAR -->
    <div class="flex justify-center gap-2 mb-2 mt-6" id="elementToolbar" style="display:none;">
        <button id="boldText" class="px-3 py-1 bg-pink-700 text-white rounded">B</button>
        <button id="italicText" class="px-3 py-1 bg-pink-700 text-white rounded italic">I</button>

        <input type="number" id="fontSize" min="8" max="200" value="16"
            class="w-16 px-2 py-1 border rounded text-sm" />

        <select id="fontFamily" class="px-2 py-1 rounded border">
            <option value="Arial">Arial</option>
            <option value="Georgia">Georgia</option>
            <option value="Times New Roman">Times</option>
            <option value="Courier New">Courier</option>
            <option value="Verdana">Verdana</option>
        </select>

        <button id="rotateLeft" class="px-3 py-1 bg-pink-700 text-white rounded">⟲</button>
        <button id="rotateRight" class="px-3 py-1 bg-pink-700 text-white rounded">⟳</button>
        <button id="layerDown" class="px-3 py-1 bg-pink-700 text-white rounded">↓</button>
        <button id="layerUp" class="px-3 py-1 bg-pink-700 text-white rounded">↑</button>
        <button id="deleteElement" class="px-3 py-1 bg-pink-700 text-white rounded">🗑</button>
    </div>

    <!-- CANVAS -->
    <div class="flex flex-col items-center justify-start m-4">
        <div id="page" class="bg-white relative shadow-xl w-[90vw] max-w-[360px] aspect-[2/3] overflow-hidden">
        </div>
        <div class="flex justify-center gap-2 mt-4" id="pageNav"></div>
    </div>

    <!-- BOTTOM TOOLBAR -->
    <div
        class="w-[92%] max-w-[420px] bg-white rounded-2xl shadow-xl flex justify-around items-center py-3 mx-auto my-4">
        <button onclick="resetAllPages()" class="flex flex-col items-center text-sm">
            <span class="font-semibold">Reset</span>
        </button>

        <button onclick="addText()" class="flex flex-col items-center text-sm">
            <span class="font-semibold">Text</span>
        </button>

        <button onclick="addImage()" class="flex flex-col items-center text-sm">
            <span class="font-semibold">Image</span>
        </button>

        <label class="flex flex-col items-center text-sm cursor-pointer">
            <span class="font-semibold">Background</span>
            <input type="file" id="bgUpload" class="hidden" />
        </label>

        <button onclick="addPage()" class="flex flex-col items-center text-sm">
            <span class="font-semibold">+ Page</span>
        </button>

        <button onclick="openPreview()" class="flex flex-col items-center text-sm text-pink-600">
            <span class="font-semibold">Preview</span>
        </button>
    </div>

    <script>
        let pages = {!! $flipbook ? json_encode($flipbook->pages) : '[{html:"",bg:""}]' !!};
        let currentPage = 0;
        let selectedElement = null;

        const pageEl = document.getElementById('page');
        const pageNavEl = document.getElementById('pageNav');
        const toolbar = document.getElementById('elementToolbar');

        function renderPage() {
            pageEl.innerHTML = pages[currentPage].html;
            pageEl.style.backgroundImage = pages[currentPage].bg || '';
            document.getElementById('pageIndicator').innerText = 'Page ' + (currentPage + 1);

            pageEl.querySelectorAll('.element').forEach(el => {
                makeDraggable(el);
                if (el.tagName === "IMG") makeResizable(el);
                el.onclick = e => {
                    e.stopPropagation();
                    selectElement(el);
                };
            });

            renderPageNav();
        }

        function renderPageNav() {
            pageNavEl.innerHTML = "";
            pages.forEach((_, i) => {
                const btn = document.createElement("button");
                btn.innerText = i + 1;
                btn.className =
                    "px-3 py-1 rounded-full text-sm " +
                    (i === currentPage ? "bg-pink-500 text-white" : "bg-white shadow");
                btn.onclick = () => {
                    savePage();
                    currentPage = i;
                    renderPage();
                };
                pageNavEl.appendChild(btn);
            });
        }

        function savePage() {
            pages[currentPage].html = pageEl.innerHTML;
            pages[currentPage].bg = pageEl.style.backgroundImage;
        }

        function makeDraggable(el) {
            interact(el).draggable({
                // modifiers: [interact.modifiers.restrictRect({
                //     restriction: 'parent'
                // })],
                listeners: {
                    move(e) {
                        const x = (parseFloat(el.dataset.x) || 0) + e.dx;
                        const y = (parseFloat(el.dataset.y) || 0) + e.dy;
                        el.style.transform = `translate(${x}px, ${y}px) rotate(${el.dataset.rotation || 0}deg)`;
                        el.dataset.x = x;
                        el.dataset.y = y;
                    }
                }
            });
        }

        function makeResizable(el) {
            interact(el).resizable({
                edges: {
                    left: true,
                    right: true,
                    bottom: true,
                    top: true
                },
                listeners: {
                    move(event) {
                        let x = parseFloat(el.dataset.x) || 0;
                        let y = parseFloat(el.dataset.y) || 0;
                        let width = event.rect.width;
                        let height = event.rect.height;

                        if (event.shiftKey) {
                            const aspectRatio = el.naturalWidth / el.naturalHeight || width / height;
                            if (width / height > aspectRatio) width = height * aspectRatio;
                            else height = width / aspectRatio;
                        }

                        el.style.width = width + 'px';
                        el.style.height = height + 'px';
                        x += event.deltaRect.left;
                        y += event.deltaRect.top;
                        el.style.transform = `translate(${x}px, ${y}px) rotate(${el.dataset.rotation || 0}deg)`;
                        el.dataset.x = x;
                        el.dataset.y = y;
                    }
                },
                modifiers: [
                    // interact.modifiers.restrictEdges({
                    //     outer: 'parent'
                    // }),
                    // interact.modifiers.restrictSize({
                    //     min: {
                    //         width: 40,
                    //         height: 40
                    //     },
                    //     max: {
                    //         width: pageEl.clientWidth,
                    //         height: pageEl.clientHeight
                    //     }
                    // })
                ],
                inertia: true
            });
        }

        function selectElement(el) {
            if (selectedElement) selectedElement.classList.remove('outline-2', 'outline-pink-500');
            selectedElement = el;
            selectedElement.classList.add('outline-2', 'outline-pink-500');
            toolbar.style.display = 'flex';
            if (el.tagName !== "IMG") {
                const computedSize = window.getComputedStyle(el).fontSize;
                fontSizeInput.value = parseInt(computedSize);
            }
        }

        document.body.addEventListener('click', e => {
            const clickedInsidePage = pageEl.contains(e.target);
            const clickedInsideToolbar = toolbar.contains(e.target);

            if (!clickedInsidePage && !clickedInsideToolbar) {
                if (selectedElement) {
                    selectedElement.classList.remove('outline-2', 'outline-pink-500');
                    selectedElement = null;
                    toolbar.style.display = 'none';
                }
            }
        });

        document.getElementById('rotateLeft').onclick = () => {
            if (!selectedElement) return;
            let r = parseFloat(selectedElement.dataset.rotation) || 0;
            r -= 15;
            selectedElement.dataset.rotation = r;
            selectedElement.style.transform =
                `translate(${selectedElement.dataset.x||0}px, ${selectedElement.dataset.y||0}px) rotate(${r}deg)`;
        }

        document.getElementById('rotateRight').onclick = () => {
            if (!selectedElement) return;
            let r = parseFloat(selectedElement.dataset.rotation) || 0;
            r += 15;
            selectedElement.dataset.rotation = r;
            selectedElement.style.transform =
                `translate(${selectedElement.dataset.x||0}px, ${selectedElement.dataset.y||0}px) rotate(${r}deg)`;
        }

        document.getElementById('deleteElement').onclick = () => {
            if (!selectedElement) return;

            if (!confirm('Hapus element ini?')) return;

            selectedElement.remove();
            selectedElement = null;
            toolbar.style.display = 'none';

            savePage();
        };

        document.getElementById('layerUp').onclick = () => {
            if (!selectedElement) return;

            const next = selectedElement.nextElementSibling;
            if (next) {
                pageEl.insertBefore(next, selectedElement);
                savePage();
            }
        };

        document.getElementById('layerDown').onclick = () => {
            if (!selectedElement) return;

            const prev = selectedElement.previousElementSibling;
            if (prev) {
                pageEl.insertBefore(selectedElement, prev);
                savePage();
            }
        };

        document.getElementById('boldText').onclick = () => {
            if (!selectedElement) return;
            if (selectedElement.tagName === "IMG") return;

            const currentWeight = window.getComputedStyle(selectedElement).fontWeight;
            selectedElement.style.fontWeight =
                (currentWeight === "700" || currentWeight === "bold") ? "normal" : "bold";

            savePage();
        };

        document.getElementById('italicText').onclick = () => {
            if (!selectedElement) return;
            if (selectedElement.tagName === "IMG") return;

            const currentStyle = window.getComputedStyle(selectedElement).fontStyle;
            selectedElement.style.fontStyle =
                currentStyle === "italic" ? "normal" : "italic";

            savePage();
        };

        document.getElementById('fontFamily').onchange = function() {
            if (!selectedElement) return;
            if (selectedElement.tagName === "IMG") return;

            selectedElement.style.fontFamily = this.value;
            savePage();
        };

        const fontSizeInput = document.getElementById('fontSize');

        fontSizeInput.addEventListener('input', function() {
            if (!selectedElement) return;
            if (selectedElement.tagName === "IMG") return;

            selectedElement.style.fontSize = this.value + "px";
            savePage();
        });

        function addText() {
            const div = document.createElement('div');
            div.className = 'element absolute p-2 cursor-move';
            div.contentEditable = true;
            div.innerText = 'Pesan Valentine';
            div.style.left = '20px';
            div.style.top = '20px';
            div.dataset.x = 0;
            div.dataset.y = 0;
            div.dataset.rotation = 0;
            div.onclick = e => {
                e.stopPropagation();
                selectElement(div);
            }
            makeDraggable(div);
            pageEl.appendChild(div);
        }

        function addImage() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = () => {
                const fd = new FormData();
                fd.append('image', input.files[0]);
                fetch('/flipbook/upload-image', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: fd
                }).then(r => r.json()).then(r => {
                    const img = document.createElement('img');
                    img.src = r.url;
                    img.className = 'element absolute cursor-move';
                    img.style.left = '30px';
                    img.style.top = '40px';
                    img.style.width = '150px';
                    img.style.height = 'auto';
                    img.dataset.x = 0;
                    img.dataset.y = 0;
                    img.dataset.rotation = 0;
                    img.onclick = e => {
                        e.stopPropagation();
                        selectElement(img);
                    }
                    makeDraggable(img);
                    makeResizable(img);
                    pageEl.appendChild(img);
                });
            }
            input.click();
        }

        document.getElementById('bgUpload').onchange = e => {
            const fd = new FormData();
            fd.append('image', e.target.files[0]);
            fetch('/flipbook/upload-image', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: fd
            }).then(r => r.json()).then(r => {
                pageEl.style.backgroundImage = `url('${r.url}')`;
            });
        }

        function addPage() {
            savePage();
            pages.push({
                html: '',
                bg: ''
            });
            currentPage = pages.length - 1;
            renderPage();
        }

        function openPreview() {
            savePage();
            fetch('/flipbook/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    slug: '{{ $flipbook->slug }}',
                    page_width: 360,
                    page_height: 540,
                    pages: pages
                })
            }).then(r => r.json()).then(r => window.open(r.preview_url, '_blank'));
        }

        function resetAllPages() {
            const pagesSlug = '{{ $flipbook->slug }}';
            if (!confirm('Apakah Anda yakin ingin mereset semua halaman?')) return;
            fetch(`/flipbook/reset-all/${pagesSlug}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(r => r.json()).then(() => {
                pages = [{
                    html: '',
                    bg: ''
                }];
                currentPage = 0;
                renderPage();
            });
        }

        renderPage();
    </script>
</body>

</html>
